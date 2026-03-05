<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agent_element_remuneration', function (Blueprint $table) {

            $table->id();

            // Agent concerné
            $table->foreignId('agent_id')
                  ->constrained('agents')
                  ->cascadeOnDelete();

            // Prime / indemnité concernée
            $table->foreignId('element_remuneration_id')
                  ->constrained('elements_remuneration')
                  ->cascadeOnDelete();

            // Quantité (ex : nombre de gardes)
            $table->integer('quantite')->default(1);

            // Permet de surcharger le montant si nécessaire
            $table->decimal('montant_personnalise', 15, 2)->nullable();

            // Date d'effet
            $table->date('date_debut')->nullable();
            $table->date('date_fin')->nullable();

            $table->timestamps();

            // ✅ Nom court pour éviter l'erreur MySQL (max 64 caractères)
            $table->unique(
                ['agent_id', 'element_remuneration_id'],
                'agent_element_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agent_element_remuneration');
    }
};