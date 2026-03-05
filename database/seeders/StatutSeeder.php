<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Statut;

class StatutSeeder extends Seeder
{
    public function run(): void
    {
        $statuts = [
            'Décisionnaire',
            'Contractuel',
            'Fonctionnaire',
            'Détaché',
            'Prestataire',
            'Coopérant',
            'Stagiaire',
        ];

        foreach ($statuts as $statut) {
            Statut::firstOrCreate(['nom' => $statut]);
        }
    }
}