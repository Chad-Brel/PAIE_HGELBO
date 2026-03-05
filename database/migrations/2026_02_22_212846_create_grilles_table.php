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
        Schema::create('grilles', function (Blueprint $table) {
            $table->id();
            $table->string('categorie'); // C1 C2 C3 C4 C5 C6 C7
            $table->integer('echelon');  // 1 à 17
            $table->integer('indice');
            $table->decimal('salaire',12,2);
        $table->timestamps();
    });
    
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grilles');
    }
};
