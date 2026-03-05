<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Direction;
use App\Models\Service;
use App\Models\Grade;
use App\Models\Specialite;
use App\Models\Diplome;
use App\Models\Statut;
use App\Models\Grille;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AgentController extends Controller
{

    /*
    |--------------------------------------------------------------------------
    | LISTE DES AGENTS
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $agents = Agent::with([
                'service.direction',
                'grade',
                'specialite',
                'diplome',
                'statut'
            ])
            ->latest()
            ->paginate(10);

        return view('agents.index', compact('agents'));
    }


    /*
    |--------------------------------------------------------------------------
    | FORMULAIRE CREATION AGENT
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        $directions  = Direction::orderBy('nom')->get();
        $services    = Service::orderBy('nom')->get();
        $grades      = Grade::orderBy('nom')->get();
        $specialites = Specialite::orderBy('nom')->get();
        $diplomes    = Diplome::orderBy('nom')->get();
        $statuts     = Statut::orderBy('nom')->get();

        // récupération des grilles salariales
        $grilles = Grille::all();

        return view('agents.create', compact(
            'directions',
            'services',
            'grades',
            'specialites',
            'diplomes',
            'statuts',
            'grilles'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | ENREGISTREMENT AGENT
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'nom'           => 'required|string|max:255',
            'prenoms'       => 'required|string|max:255',
            'matricule'     => 'required|unique:agents,matricule',
            'sexe'          => 'required',

            'date_embauche' => 'nullable|date',

            'diplome_id'    => 'required|exists:diplomes,id',
            'statut_id'     => 'nullable|exists:statuts,id',

            'categorie'     => 'nullable|string',
            'echelon'       => 'nullable|numeric',

            // CORRECTION ICI
            'service_id'    => 'nullable|exists:services,id',

            'photo'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);


        /*
        |--------------------------------------------------------------------------
        | RECUPERER INDICE + SALAIRE AUTOMATIQUEMENT
        |--------------------------------------------------------------------------
        */

        $grille = Grille::where('categorie', $request->categorie)
                        ->where('echelon', $request->echelon)
                        ->first();

        if($grille){

            $validated['indice'] = $grille->indice;

            $validated['salaire_base'] = $grille->salaire;

        }


        /*
        |--------------------------------------------------------------------------
        | Upload Photo
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('photo')) {

            $file = $request->file('photo');

            $filename = time().'_'.$file->getClientOriginalName();

            $file->move(public_path('images'), $filename);

            $validated['photo'] = $filename;
        }


        /*
        |--------------------------------------------------------------------------
        | CREATION AGENT
        |--------------------------------------------------------------------------
        */

        Agent::create($validated);


        return redirect()
            ->route('agents.index')
            ->with('success', 'Agent créé avec succès.');
    }


    /*
    |--------------------------------------------------------------------------
    | AJAX : SERVICES PAR DIRECTION
    |--------------------------------------------------------------------------
    */
    public function servicesByDirection($id)
    {
        $services = Service::where('direction_id', $id)
                            ->orderBy('nom')
                            ->get();

        return response()->json($services);
    }


    /*
    |--------------------------------------------------------------------------
    | GENERER BULLETIN PDF
    |--------------------------------------------------------------------------
    */
    public function bulletin(Agent $agent)
    {
        $pdf = Pdf::loadView('agents.bulletin', compact('agent'));

        return $pdf->stream('bulletin_'.$agent->matricule.'.pdf');
    }

}