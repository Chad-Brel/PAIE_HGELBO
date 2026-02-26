<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('agents', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | INFORMATIONS PERSONNELLES
            |--------------------------------------------------------------------------
            */

            $table->string('photo')->nullable();
            $table->string('matricule')->unique();
            $table->string('nom');
            $table->string('prenoms');
            $table->string('nom_jeune_fille')->nullable();
            $table->string('sexe')->nullable();
            $table->date('date_naissance')->nullable();
            $table->string('lieu_naissance')->nullable();
            $table->string('telephone')->nullable();
            $table->string('email')->nullable();
            $table->string('adresse')->nullable();

            /*
            |--------------------------------------------------------------------------
            | INFORMATIONS PROFESSIONNELLES
            |--------------------------------------------------------------------------
            */

            $table->string('poste')->nullable();
            $table->string('fonction')->nullable();
            $table->string('grade')->nullable();
            $table->integer('categorie')->nullable();
            $table->integer('echelon')->nullable();
            $table->string('indice')->nullable();
            $table->integer('salaire_base')->default(0);
            $table->date('date_embauche')->nullable();
            $table->string('mode_paiement')->nullable();

            /*
            |--------------------------------------------------------------------------
            | RELATIONS
            |--------------------------------------------------------------------------
            */

            $table->foreignId('service_id')
                  ->constrained('services')
                  ->cascadeOnDelete();

            $table->foreignId('direction_id')
                  ->constrained('directions')
                  ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('agents');
    }
};