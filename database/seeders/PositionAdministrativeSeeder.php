<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PositionAdministrative;

class PositionAdministrativeSeeder extends Seeder
{
    public function run(): void
    {
        $positions = [
            'Active',
            'Congé',
            'Permission',
            'Mission',
            'Licencié',
            'Formation',
            'Décédé',
        ];

        foreach ($positions as $position) {
            PositionAdministrative::firstOrCreate([
                'nom' => $position
            ]);
        }
    }
}