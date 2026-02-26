<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cotisations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('paie_id')
                  ->constrained('paies')
                  ->onDelete('cascade');

            $table->decimal('cnss_patronale', 15, 2)->default(0);
            $table->decimal('ramu_patronale', 15, 2)->default(0);
            $table->decimal('base_retraite', 15, 2)->default(0);
            $table->decimal('cumul_retraite', 15, 2)->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cotisations');
    }
};
