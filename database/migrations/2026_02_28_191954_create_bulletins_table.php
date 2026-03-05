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
        Schema::create('lignes_bulletins', function (Blueprint $table) {
        $table->id();
        $table->foreignId('bulletin_id')->constrained()->onDelete('cascade');

        $table->string('code')->nullable();
        $table->string('libelle');
        $table->decimal('base', 12, 2)->nullable();
        $table->decimal('taux', 8, 2)->nullable();
        $table->decimal('montant', 12, 2);

        $table->enum('type', ['gain', 'retenue']);

        $table->timestamps();

     });  
     
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bulletins');
    }
};
