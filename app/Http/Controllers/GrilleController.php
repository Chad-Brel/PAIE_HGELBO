<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GrilleController extends Controller
{
    public function getSalaire($categorie, $echelon)
    {
        // EXEMPLE DE GRILLE (à adapter selon ta vraie grille)
        $grille = [
            1 => [1 => 200000, 2 => 210000, 3 => 220000],
            2 => [1 => 250000, 2 => 260000, 3 => 270000],
            3 => [1 => 300000, 2 => 310000, 3 => 320000],
        ];

        if(isset($grille[$categorie][$echelon])){

            $salaire = $grille[$categorie][$echelon];
            $indice = $categorie . '' . $echelon; // exemple calcul indice

            return response()->json([
                'indice' => $indice,
                'salaire' => $salaire
            ]);
        }

        return response()->json(null);
    }
}