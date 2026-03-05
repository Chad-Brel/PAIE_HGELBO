<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DirectionSeeder::class,
            StatutSeeder::class,
            CategorieSeeder::class,
            PositionAdministrativeSeeder::class,
            GrilleSalarialeSeeder::class, // 👈 AJOUTE CETTE LIGNE
        ]);
    }
}