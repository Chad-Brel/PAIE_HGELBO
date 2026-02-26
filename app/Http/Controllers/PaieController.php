<?php

namespace App\Http\Controllers;

use App\Models\Paie;
use App\Models\Agent;
use App\Models\DetailPaie;
use App\Models\Parametre;
use App\Models\Bareme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaieController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LISTE DES PAIES
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $paies = Paie::with('agent')
            ->latest()
            ->paginate(10);

        return view('paies.index', compact('paies'));
    }

    /*
    |--------------------------------------------------------------------------
    | FORMULAIRE CREATION
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        $agents = Agent::orderBy('nom')->get();
        return view('paies.create', compact('agents'));
    }

    /*
    |--------------------------------------------------------------------------
    | GENERATION DE LA PAIE (SYSTEME PRO COMPLET)
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'agent_id' => 'required|exists:agents,id',
            'mois'     => 'required|integer|min:1|max:12',
            'annee'    => 'required|integer|min:2000',
        ]);

        // 🔒 Empêcher double génération
        $existe = Paie::where('agent_id', $request->agent_id)
            ->where('mois', $request->mois)
            ->where('annee', $request->annee)
            ->exists();

        if ($existe) {
            return back()->with('error', 'Cette paie existe déjà.');
        }

        DB::transaction(function () use ($request) {

            $agent = Agent::with('service')->findOrFail($request->agent_id);

            /*
            |--------------------------------------------------------------------------
            | 1️⃣ POINT D'INDICE
            |--------------------------------------------------------------------------
            */
            $pointIndice = Parametre::where('cle', 'point_indice')->value('valeur');

            if (!$pointIndice) {
                abort(500, "Point d'indice non configuré.");
            }

            /*
            |--------------------------------------------------------------------------
            | 2️⃣ CALCUL SALAIRE DE BASE
            |--------------------------------------------------------------------------
            */
            $salaireBase = $agent->indice * $pointIndice;

            /*
            |--------------------------------------------------------------------------
            | 3️⃣ CREATION PAIE
            |--------------------------------------------------------------------------
            */
            $paie = Paie::create([
                'agent_id'       => $agent->id,
                'mois'           => $request->mois,
                'annee'          => $request->annee,
                'salaire_brut'   => 0,
                'total_gains'    => 0,
                'total_retenues' => 0,
                'net_a_payer'    => 0,
                'net_arrondi'    => 0,
            ]);

            /*
            |--------------------------------------------------------------------------
            | 4️⃣ SALAIRE DE BASE (DETAIL)
            |--------------------------------------------------------------------------
            */
            DetailPaie::create([
                'paie_id' => $paie->id,
                'type'    => 'gain',
                'libelle' => 'Salaire de base',
                'montant' => $salaireBase
            ]);

            /*
            |--------------------------------------------------------------------------
            | 5️⃣ RECUPERATION DES BAREMES APPLICABLES
            |--------------------------------------------------------------------------
            */
            $baremes = Bareme::where(function ($query) use ($agent) {
                    $query->whereNull('service_id')
                          ->orWhere('service_id', $agent->service_id);
                })
                ->where(function ($query) use ($agent) {
                    $query->whereNull('categorie')
                          ->orWhere('categorie', $agent->categorie);
                })
                ->where(function ($query) use ($agent) {
                    $query->whereNull('poste')
                          ->orWhere('poste', $agent->poste);
                })
                ->get();

            /*
            |--------------------------------------------------------------------------
            | 6️⃣ INSERTION DES PRIMES / INDEMNITES / RETENUES
            |--------------------------------------------------------------------------
            */
            foreach ($baremes as $bareme) {

                $type = $bareme->type === 'retenue'
                    ? 'retenue'
                    : 'gain';

                DetailPaie::create([
                    'paie_id' => $paie->id,
                    'type'    => $type,
                    'libelle' => $bareme->libelle,
                    'montant' => $bareme->montant
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | 7️⃣ CALCUL DES TOTAUX
            |--------------------------------------------------------------------------
            */
            $totalGains = DetailPaie::where('paie_id', $paie->id)
                ->where('type', 'gain')
                ->sum('montant');

            $totalRetenues = DetailPaie::where('paie_id', $paie->id)
                ->where('type', 'retenue')
                ->sum('montant');

            $netAPayer = $totalGains - $totalRetenues;

            /*
            |--------------------------------------------------------------------------
            | 8️⃣ UPDATE FINAL
            |--------------------------------------------------------------------------
            */
            $paie->update([
                'salaire_brut'   => $totalGains,
                'total_gains'    => $totalGains,
                'total_retenues' => $totalRetenues,
                'net_a_payer'    => $netAPayer,
                'net_arrondi'    => round($netAPayer),
            ]);
        });

        return redirect()
            ->route('paies.index')
            ->with('success', 'Paie générée automatiquement avec succès.');
    }

    /*
    |--------------------------------------------------------------------------
    | AFFICHAGE BULLETIN
    |--------------------------------------------------------------------------
    */
    public function show(Paie $paie)
    {
        $paie->load('agent', 'details');
        return view('paies.show', compact('paie'));
    }

    /*
    |--------------------------------------------------------------------------
    | SUPPRESSION
    |--------------------------------------------------------------------------
    */
    public function destroy(Paie $paie)
    {
        $paie->details()->delete();
        $paie->delete();

        return back()->with('success', 'Paie supprimée.');
    }
}