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
        Schema::create('cumuls_annuels', function (Blueprint $table) {
            $table->id();

            // Relation avec la table agents
            $table->foreignId('agent_id')
                  ->constrained('agents')
                  ->onDelete('cascade');

            $table->year('annee');

            // Cumuls fiscaux et sociaux
            $table->decimal('cumul_irpp', 15, 2)->default(0);
            $table->decimal('cumul_brut_irpp', 15, 2)->default(0);
            $table->decimal('cumul_cnss', 15, 2)->default(0);

            $table->timestamps();

            // Empêche doublon annuel
            $table->unique(['agent_id', 'annee']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cumuls_annuels');
    }
};
