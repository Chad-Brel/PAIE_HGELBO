<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Diplome;

class DiplomeController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Récupérer un diplôme + ses primes (AJAX)
    |--------------------------------------------------------------------------
    */
    public function getDiplome($id)
    {
        $diplome = Diplome::with('primes')->findOrFail($id);

        $total_primes = $diplome->primes->sum('montant');
        $total_brut = $diplome->salaire_base + $total_primes;

        return response()->json([
            'nom' => $diplome->nom,
            'categorie' => $diplome->categorie,
            'echelon' => $diplome->echelon,
            'indice' => $diplome->indice,
            'salaire_base' => $diplome->salaire_base,
            'primes' => $diplome->primes,
            'total_primes' => $total_primes,
            'total_brut' => $total_brut
        ]);
    }
}