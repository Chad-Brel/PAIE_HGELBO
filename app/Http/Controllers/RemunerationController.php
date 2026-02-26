<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Remuneration;
use App\Models\Agent;
use App\Services\CalculPaieService;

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

        // Supprime l'ancienne rémunération
        $remuneration->delete();

        // Recalcule proprement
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

    public function bulletin($id)
{
        $remuneration = Remuneration::with('agent')->findOrFail($id);

        return view('remunerations.bulletin', compact('remuneration'));
}

}