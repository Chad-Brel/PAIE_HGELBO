<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('remunerations', function (Blueprint $table) {

            $table->id();

            $table->foreignId('agent_id')
                  ->constrained('agents')
                  ->onDelete('cascade');

            $table->string('mois');
            $table->integer('annee');

            $table->decimal('salaire_base', 12, 2);

            $table->decimal('prime_sujestion', 12, 2)->default(0);
            $table->decimal('prime_panier', 12, 2)->default(0);
            $table->decimal('indemnite_interieur', 12, 2)->default(0);
            $table->decimal('prime_risque', 12, 2)->default(0);
            $table->decimal('prime_anciennete', 12, 2)->default(0);

            $table->decimal('brut', 12, 2);

            $table->decimal('cnss', 12, 2)->default(0);
            $table->decimal('irpp', 12, 2)->default(0);
            $table->decimal('tus', 12, 2)->default(0);

            $table->decimal('net', 12, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('remunerations');
    }
};