<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('structures_salariales', function (Blueprint $table) {
            $table->id();

            /* ==========================
               IDENTIFICATION STRUCTURE
            ========================== */
            $table->string('categorie')->nullable();
            $table->string('grade')->nullable();
            $table->string('echelon')->nullable();
            $table->string('libelle')->nullable(); // ex: Médecin Spécialiste Cat A

            /* ==========================
               SALAIRE DE BASE
            ========================== */
            $table->decimal('salaire_base', 15, 2)->default(0);

            /* ==========================
               PRIMES
            ========================== */
            $table->decimal('prime_sujetion', 15, 2)->default(0);
            $table->decimal('prime_risque', 15, 2)->default(0);
            $table->decimal('prime_responsabilite', 15, 2)->default(0);
            $table->decimal('prime_garde', 15, 2)->default(0);
            $table->decimal('prime_astreinte', 15, 2)->default(0);
            $table->decimal('prime_caisse', 15, 2)->default(0);
            $table->decimal('prime_rayon_x', 15, 2)->default(0);
            $table->decimal('prime_hinterland', 15, 2)->default(0);
            $table->decimal('prime_salissure', 15, 2)->default(0);

            /* ==========================
               INDEMNITES
            ========================== */
            $table->decimal('indemnite_speciale', 15, 2)->default(0);
            $table->decimal('indemnite_particuliere', 15, 2)->default(0);
            $table->decimal('indemnite_fonction', 15, 2)->default(0);
            $table->decimal('indemnite_logement', 15, 2)->default(0);
            $table->decimal('indemnite_transport', 15, 2)->default(0);

            /* ==========================
               STATUT
            ========================== */
            $table->boolean('active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('structures_salariales');
    }
};