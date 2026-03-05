<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Grade;

class GradeSeeder extends Seeder
{
    public function run(): void
    {
        $grades = [
            'IDE',
            'SFE',
            'ATS',
            'Médecin Généraliste'
        ];

        foreach ($grades as $grade) {
            Grade::firstOrCreate(['nom' => $grade]);
        }
    }
}