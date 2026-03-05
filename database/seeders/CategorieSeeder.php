<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categorie;

class CategorieSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 7; $i++) {
            Categorie::firstOrCreate([
                'nom' => 'Catégorie ' . $i
            ]);
        }
    }
}