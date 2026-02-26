<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('details_paie', function (Blueprint $table) {
            $table->id();

            $table->foreignId('paie_id')
                  ->constrained('paies')
                  ->onDelete('cascade');

            $table->string('type'); // gain ou retenue
            $table->string('libelle');
            $table->decimal('montant', 15, 2)->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('details_paie');
    }
};
