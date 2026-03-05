<?php

namespace App\Http\Controllers;

use App\Models\Grille;
use Illuminate\Http\Request;

class GrilleController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 1️⃣ Charger tous les échelons selon la catégorie (AJAX)
    |--------------------------------------------------------------------------
    */
    public function byCategorie($categorie)
    {
        $grilles = Grille::where('categorie', $categorie)
                    ->orderBy('echelon', 'desc')
                    ->get();

        return response()->json($grilles);
    }

    /*
    |--------------------------------------------------------------------------
    | 2️⃣ Charger salaire + indice précis (optionnel)
    |--------------------------------------------------------------------------
    */
    public function getSalaire($categorie, $echelon)
    {
        $grille = Grille::where('categorie', $categorie)
                    ->where('echelon', $echelon)
                    ->first();

        if ($grille) {
            return response()->json([
                'indice' => $grille->indice,
                'salaire' => $grille->salaire
            ]);
        }

        return response()->json(null);
    }
}