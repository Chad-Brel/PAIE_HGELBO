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
        Schema::create('cumul_mensuels', function (Blueprint $table) {
    $table->id();
    $table->foreignId('agent_id')->constrained()->cascadeOnDelete();
    $table->integer('annee');
    $table->integer('mois');

    $table->integer('brut')->default(0);
    $table->integer('irpp')->default(0);
    $table->integer('cnss')->default(0);
    $table->integer('net')->default(0);
    $table->integer('retraite')->default(0);

    $table->timestamps();

    $table->unique(['agent_id', 'annee', 'mois']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cumul_mensuels');
    }
};
