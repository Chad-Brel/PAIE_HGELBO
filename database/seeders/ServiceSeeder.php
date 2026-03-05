<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;
use App\Models\Direction;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        // Récupération des directions par leur nom EXACT
        $dg   = Direction::where('nom', 'Direction Générale')->first();
        $darh = Direction::where('nom', 'Direction de l’Administration et des Ressources Humaines')->first();
        $def  = Direction::where('nom', 'Direction Économique et Financière')->first();
        $dlp  = Direction::where('nom', 'Direction de la Logistique et du Patrimoine')->first();
        $dgm  = Direction::where('nom', 'Direction de la Gestion des Malades')->first();

        $services = [

            // Direction Générale
            ['nom' => 'Service informatique', 'direction_id' => $dg?->id],
            ['nom' => 'Service audit interne', 'direction_id' => $dg?->id],
            ['nom' => 'Service marketing hospitalier', 'direction_id' => $dg?->id],

            // DARH
            ['nom' => 'Service du personnel', 'direction_id' => $darh?->id],
            ['nom' => 'Service de la solde', 'direction_id' => $darh?->id],
            ['nom' => 'Service social', 'direction_id' => $darh?->id],

            // DEF
            ['nom' => 'Service économique', 'direction_id' => $def?->id],
            ['nom' => 'Service du budget', 'direction_id' => $def?->id],
            ['nom' => 'Service de la comptabilité', 'direction_id' => $def?->id],

            // DLP
            ['nom' => 'Service de l’hôtellerie', 'direction_id' => $dlp?->id],
            ['nom' => 'Service de la logistique', 'direction_id' => $dlp?->id],
            ['nom' => 'Service maintenance', 'direction_id' => $dlp?->id],

            // DGM
            ['nom' => 'Service facturation', 'direction_id' => $dgm?->id],
            ['nom' => 'Service statistiques', 'direction_id' => $dgm?->id],
        ];

        foreach ($services as $service) {
            if ($service['direction_id']) {
                Service::firstOrCreate($service);
            }
        }
    }
}