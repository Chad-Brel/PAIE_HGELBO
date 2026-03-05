<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('elements_remuneration', function (Blueprint $table) {

            $table->id();

            // Nom de la prime / indemnité
            $table->string('nom');

            // prime ou indemnite
            $table->enum('type', ['prime', 'indemnite']);

            /*
            Mode de calcul :
            - fixe : montant fixe
            - pourcentage : % du salaire de base
            - par_categorie : dépend de la catégorie
            - par_poste : dépend du poste
            - par_quantite : ex : garde
            - dynamique : calcul personnalisé (ancienneté)
            */
            $table->enum('mode_calcul', [
                'fixe',
                'pourcentage',
                'par_categorie',
                'par_poste',
                'par_quantite',
                'dynamique'
            ]);

            // Montant ou pourcentage (si applicable)
            $table->decimal('valeur', 15, 2)->nullable();

            // Si c’est mensuel ou annuel
            $table->boolean('est_mensuel')->default(true);

            // Si l’élément est actif
            $table->boolean('actif')->default(true);

            // Description optionnelle
            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('elements_remuneration');
    }
};