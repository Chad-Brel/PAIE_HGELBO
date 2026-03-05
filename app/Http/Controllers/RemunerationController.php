<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Remuneration;
use App\Models\Agent;
use App\Services\CalculPaieService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RemunerationController extends Controller
{
    /**
     * Liste des rémunérations
     */
    public function index(Request $request)
    {
        $query = Remuneration::with('agent');

        if ($request->mois) {
            $query->where('mois', $request->mois);
        }

        if ($request->annee) {
            $query->where('annee', $request->annee);
        }

        $remunerations = $query->latest()->paginate(10);

        return view('remunerations.index', compact('remunerations'));
    }

    /**
     * Formulaire création
     */
    public function create()
    {
        $agents = Agent::all();
        return view('remunerations.create', compact('agents'));
    }

    /**
     * Enregistrer rémunération
     */
    public function store(Request $request, CalculPaieService $service)
    {
        $request->validate([
            'agent_id' => 'required|exists:agents,id',
            'mois'     => 'required|string',
            'annee'    => 'required|integer',
        ]);

        $agent = Agent::findOrFail($request->agent_id);

        $service->enregistrerRemuneration(
            $agent,
            $request->mois,
            $request->annee
        );

        return redirect()->route('remunerations.index')
            ->with('success', 'Rémunération générée avec succès.');
    }

    /**
     * 🔥 GENERER POUR TOUS LES AGENTS (NOUVEAU)
     */
    public function genererPourTous(CalculPaieService $service)
    {
        $mois  = Carbon::now()->format('F');
        $annee = Carbon::now()->year;

        DB::transaction(function () use ($service, $mois, $annee) {

            $agents = Agent::all();

            foreach ($agents as $agent) {
                $service->enregistrerRemuneration($agent, $mois, $annee);
            }
        });

        return back()->with('success', 'Paie générée pour tous les agents.');
    }

    /**
     * 🔥 GENERER POUR UN SEUL AGENT (NOUVEAU)
     */
    public function genererPourAgent($agentId, CalculPaieService $service)
    {
        $agent = Agent::findOrFail($agentId);

        $mois  = Carbon::now()->format('F');
        $annee = Carbon::now()->year;

        $service->enregistrerRemuneration($agent, $mois, $annee);

        return back()->with('success', 'Paie générée pour cet agent.');
    }

    /**
     * Afficher
     */
    public function show(Remuneration $remuneration)
    {
        return view('remunerations.show', compact('remuneration'));
    }

    /**
     * Modifier
     */
    public function edit(Remuneration $remuneration)
    {
        $agents = Agent::all();
        return view('remunerations.edit', compact('remuneration', 'agents'));
    }

    /**
     * Mettre à jour (recalcul complet automatique)
     */
    public function update(Request $request, Remuneration $remuneration, CalculPaieService $service)
    {
        $request->validate([
            'agent_id' => 'required|exists:agents,id',
            'mois'     => 'required|string',
            'annee'    => 'required|integer',
        ]);

        $agent = Agent::findOrFail($request->agent_id);

        $remuneration->delete();

        $service->enregistrerRemuneration(
            $agent,
            $request->mois,
            $request->annee
        );

        return redirect()->route('remunerations.index')
            ->with('success', 'Rémunération recalculée avec succès.');
    }

    /**
     * Supprimer
     */
    public function destroy(Remuneration $remuneration)
    {
        $remuneration->delete();

        return redirect()->route('remunerations.index')
            ->with('success', 'Rémunération supprimée avec succès.');
    }

    /**
     * Bulletin
     */
    public function bulletin($id)
    {
        $remuneration = Remuneration::with('agent')->findOrFail($id);
        return view('remunerations.bulletin', compact('remuneration'));
    }

    /**
     * 🔥 TABLEAU DG – SITUATION JOURNALIÈRE
     */
    public function tableauDG()
    {
        $today = Carbon::today();

        $totalAgents = Agent::count();

        $paiesAujourdhui = Remuneration::whereDate('created_at', $today)->count();

        $masseSalarialeMois = Remuneration::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('net');

        $masseBruteMois = Remuneration::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('brut');

        return view('dg.dashboard', compact(
            'totalAgents',
            'paiesAujourdhui',
            'masseSalarialeMois',
            'masseBruteMois'
        ));
    }
}