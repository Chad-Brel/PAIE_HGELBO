<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Direction;
use App\Models\Service;

class DirectionSeeder extends Seeder
{
    public function run(): void
    {
        $data = [

            "Direction Générale" => [
                "Secrétariat de direction",
                "Service marketing hospitalier",
                "Service informatique",
                "Service de l’Audit interne",
                "Service de la qualité et de la gestion des risques",
            ],

            "Direction des Affaires Médicales" => [
                "Les services médico-administratifs",
                "Les services médico-techniques",
                "Les services des urgences hospitalières",
                "Le service des consultations externes et de la médecine de travail",
                "Les services d’hospitalisation de long séjour",
            ],

            "Direction des Soins Infirmiers" => [
                "Service de l’organisation des soins",
                "Service de la formation",
                "Service de l’évaluation",
            ],

            "Direction de la Gestion des Malades" => [
                "Service du mouvement des malades et des espaces humanisés",
                "Service de la statistique, des études et de la planification",
                "Service de la facturation",
            ],

            "Direction de l’Administration et des Ressources Humaines" => [
                "Service du personnel",
                "Service de la formation et du perfectionnement",
                "Service de la solde",
                "Service administratif et juridique",
                "Service social",
            ],

            "Direction Économique et Financière" => [
                "Service économique",
                "Service du budget",
                "Service de la comptabilité",
            ],

            "Direction de la Logistique et du Patrimoine" => [
                "Service de l’hôtellerie",
                "Service de la logistique, d’approvisionnement et de transport",
                "Service de la maintenance et des travaux",
                "Service de la sécurité, la salubrité et l’assainissement",
            ],

            "Direction de Contrôle budgétaire" => [],

            "Agence comptable" => [],

            "Autres" => [],
        ];

        foreach ($data as $directionName => $services) {

            $direction = Direction::updateOrCreate(
                ['nom' => $directionName],
                ['nom' => $directionName]
            );

            foreach ($services as $serviceName) {

                Service::updateOrCreate(
                    [
                        'nom' => $serviceName,
                        'direction_id' => $direction->id
                    ],
                    [
                        'nom' => $serviceName,
                        'direction_id' => $direction->id
                    ]
                );
            }
        }
    }
}