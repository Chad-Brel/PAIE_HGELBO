<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('paies', function (Blueprint $table) {
            $table->id();

            // Relation avec agents
            $table->foreignId('agent_id')
                  ->constrained('agents')
                  ->onDelete('cascade');

            $table->unsignedTinyInteger('mois');
            $table->year('annee');

            /*
            |--------------------------------------------------------------------------
            | GAINS
            |--------------------------------------------------------------------------
            */
            $table->decimal('salaire_brut', 15, 2)->default(0);
            $table->decimal('total_primes_imposables', 15, 2)->default(0);
            $table->decimal('total_primes_non_imposables', 15, 2)->default(0);
            $table->decimal('total_gains', 15, 2)->default(0);

            /*
            |--------------------------------------------------------------------------
            | RETENUES
            |--------------------------------------------------------------------------
            */
            $table->decimal('total_retenues', 15, 2)->default(0);

            /*
            |--------------------------------------------------------------------------
            | RESULTAT FINAL
            |--------------------------------------------------------------------------
            */
            $table->decimal('net_a_payer', 15, 2)->default(0);
            $table->decimal('net_arrondi', 15, 2)->default(0);
            $table->decimal('rappel_salaire', 15, 2)->default(0);

            // Empêcher doublon de paie pour un agent sur un mois donné
            $table->unique(['agent_id', 'mois', 'annee']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paies');
    }
};
