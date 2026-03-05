<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use Illuminate\Http\Request;

class ConferenceController extends Controller
{
    public function index()
    {
        $agents = Agent::with([
            'categorie',
            'echelon',      // on garde la relation si elle existe
            'statut',
            'remunerations',
            'grade',
            'service',
            'direction'
        ])
        ->orderBy('categorie_id')
        ->orderBy('statut_id')
        ->orderBy('nom')
        ->get();

        return view('conferences.index', compact('agents'));
    }
}