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
    public function index()
    {
        $paies = Paie::with('agent')->latest()->paginate(10);
        return view('paies.index', compact('paies'));
    }

    public function create()
    {
        $agents = Agent::orderBy('nom')->get();
        return view('paies.create', compact('agents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'agent_id' => 'required|exists:agents,id',
            'mois'     => 'required|integer|min:1|max:12',
            'annee'    => 'required|integer|min:2000',
            'nb_gardes'=> 'nullable|integer|min:0'
        ]);

        // Vérification doublon
        if (Paie::where('agent_id', $request->agent_id)
            ->where('mois', $request->mois)
            ->where('annee', $request->annee)
            ->exists()) {

            return back()->with('error', 'Cette paie existe déjà.');
        }

        DB::transaction(function () use ($request) {

            $agent = Agent::with('service')->findOrFail($request->agent_id);

            $pointIndice = Parametre::where('cle', 'point_indice')->value('valeur');

            if (!$pointIndice) {
                abort(500, "Point d'indice non configuré.");
            }

            // Calcul salaire de base
            $salaireBase = $agent->indice * $pointIndice;

            // Création du bulletin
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

            // Salaire de base
            DetailPaie::create([
                'paie_id' => $paie->id,
                'type'    => 'gain',
                'libelle' => 'Salaire de base',
                'montant' => $salaireBase
            ]);

            /*
            =====================================================
                APPLICATION DES BAREMES AUTOMATIQUES
            =====================================================
            */

            $baremes = Bareme::where(function ($q) use ($agent) {
                    $q->whereNull('service_id')
                      ->orWhere('service_id', $agent->service_id);
                })
                ->where(function ($q) use ($agent) {
                    $q->whereNull('categorie')
                      ->orWhere('categorie', $agent->categorie);
                })
                ->where(function ($q) use ($agent) {
                    $q->whereNull('poste')
                      ->orWhere('poste', $agent->poste);
                })
                ->get();

            foreach ($baremes as $bareme) {
                DetailPaie::create([
                    'paie_id' => $paie->id,
                    'type'    => $bareme->type === 'retenue' ? 'retenue' : 'gain',
                    'libelle' => $bareme->libelle,
                    'montant' => $bareme->montant
                ]);
            }

            /*
            =====================================================
                PRIME DE GARDE (MANUELLE)
            =====================================================
            */

            $tarifGarde = Parametre::where('cle', 'prime_garde')->value('valeur') ?? 0;

            $nbGardes = $request->nb_gardes ?? 0;

            $primeGarde = $nbGardes * $tarifGarde;

            if ($primeGarde > 0) {
                DetailPaie::create([
                    'paie_id' => $paie->id,
                    'type'    => 'gain',
                    'libelle' => 'Prime de garde (' . $nbGardes . ' gardes)',
                    'montant' => $primeGarde
                ]);
            }

            /*
            =====================================================
                CALCUL DES TOTAUX
            =====================================================
            */

            $totalGains = $paie->details()->where('type', 'gain')->sum('montant');
            $totalRetenues = $paie->details()->where('type', 'retenue')->sum('montant');

            $net = $totalGains - $totalRetenues;

            $paie->update([
                'salaire_brut'   => $totalGains,
                'total_gains'    => $totalGains,
                'total_retenues' => $totalRetenues,
                'net_a_payer'    => $net,
                'net_arrondi'    => round($net),
            ]);
        });

        return redirect()->route('bulletins.index')
            ->with('success', 'Bulletin généré avec succès.');
    }

    public function show(Paie $paie)
    {
        $paie->load('agent', 'details');
        return view('paies.show', compact('paie'));
    }

    public function destroy(Paie $paie)
    {
        $paie->details()->delete();
        $paie->delete();

        return back()->with('success', 'Bulletin supprimé.');
    }
}