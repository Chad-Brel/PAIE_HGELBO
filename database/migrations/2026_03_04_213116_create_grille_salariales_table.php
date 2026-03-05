<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grille_salariales', function (Blueprint $table) {
            $table->id();
            $table->string('categorie');
            $table->integer('echelon');
            $table->integer('indice');
            $table->decimal('salaire', 15, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grille_salariales');
    }
};