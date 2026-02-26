<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [

            // Direction Générale
            ['nom' => 'Service informatique', 'direction' => 'Direction Générale'],
            ['nom' => 'Service audit interne', 'direction' => 'Direction Générale'],
            ['nom' => 'Service marketing hospitalier', 'direction' => 'Direction Générale'],

            // DARH
            ['nom' => 'Service du personnel', 'direction' => 'DARH'],
            ['nom' => 'Service de la solde', 'direction' => 'DARH'],
            ['nom' => 'Service social', 'direction' => 'DARH'],

            // DEF
            ['nom' => 'Service économique', 'direction' => 'DEF'],
            ['nom' => 'Service du budget', 'direction' => 'DEF'],
            ['nom' => 'Service de la comptabilité', 'direction' => 'DEF'],

            // DLP
            ['nom' => 'Service de l’hôtellerie', 'direction' => 'DLP'],
            ['nom' => 'Service de la logistique', 'direction' => 'DLP'],
            ['nom' => 'Service maintenance', 'direction' => 'DLP'],

            // DGM
            ['nom' => 'Service facturation', 'direction' => 'DGM'],
            ['nom' => 'Service statistiques', 'direction' => 'DGM'],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
