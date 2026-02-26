<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Direction;
use App\Models\Service;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AgentController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LISTE
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $agents = Agent::with(['service.direction'])
                        ->latest()
                        ->paginate(10);

        return view('agents.index', compact('agents'));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        // On récupère toutes les directions
        $directions = Direction::all();

        return view('agents.create', compact('directions'));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'matricule' => 'required|unique:agents',
            'nom' => 'required',
            'prenom' => 'required',
            'sexe' => 'required',
            'salaire_base' => 'required|numeric',
            'service_id' => 'required',
        ]);

        Agent::create($request->all());

        return redirect()->route('agents.index')
            ->with('success', 'Agent créé avec succès.');
    }

    /*
    |--------------------------------------------------------------------------
    | SERVICES PAR DIRECTION (AJAX)
    |--------------------------------------------------------------------------
    */
    public function servicesByDirection($id)
    {
        return Service::where('direction_id', $id)->get();
    }

    /*
    |--------------------------------------------------------------------------
    | BULLETIN PDF
    |--------------------------------------------------------------------------
    */
    public function bulletin(Agent $agent)
    {
        $pdf = Pdf::loadView('agents.bulletin', compact('agent'));

        return $pdf->stream('bulletin_'.$agent->matricule.'.pdf');
    }
}