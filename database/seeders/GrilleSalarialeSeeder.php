<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Grille;

class GrilleSalarialeSeeder extends Seeder
{
    public function run()
    {

        $data = [

            [7,17,3325,997500],
            [7,16,3285,985500],
            [7,15,3135,940500],
            [7,14,2985,895500],
            [7,13,2835,850500],

            [6,17,3105,931500],
            [6,16,2955,886500],
            [6,15,2805,841500],

            [5,17,2405,721500],
            [5,16,2270,681000],

            [4,17,1635,490500],

            [3,17,1470,441000],

            [2,17,1050,315000],

            [1,17,985,295500]

        ];

        foreach($data as $g){

            Grille::create([
                'categorie'=>$g[0],
                'echelon'=>$g[1],
                'indice'=>$g[2],
                'salaire'=>$g[3],
            ]);

        }

    }
}