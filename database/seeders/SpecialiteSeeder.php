<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Specialite;

class SpecialiteSeeder extends Seeder
{
    public function run(): void
    {
        $specialites = [
            'Chirurgie',
            'Pédiatrie',
            'Gynécologie',
            'Laboratoire'
        ];

        foreach ($specialites as $specialite) {
            Specialite::firstOrCreate(['nom' => $specialite]);
        }
    }
}