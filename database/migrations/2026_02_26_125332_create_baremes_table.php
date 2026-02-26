<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('baremes', function (Blueprint $table) {
            $table->id();

            $table->enum('type', ['prime', 'indemnite', 'retenue']);
            $table->string('libelle');

            $table->string('categorie')->nullable()->index();
            $table->string('poste')->nullable()->index();

            $table->foreignId('service_id')
                  ->nullable()
                  ->constrained()
                  ->nullOnDelete()
                  ->index();

            $table->decimal('montant', 15, 2);

            $table->enum('periodicite', ['mensuelle', 'annuelle', 'unique'])
                  ->default('mensuelle');

            $table->timestamps();

            $table->unique([
                'libelle',
                'categorie',
                'poste',
                'service_id'
            ], 'bareme_unique_rule');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('baremes');
    }
};