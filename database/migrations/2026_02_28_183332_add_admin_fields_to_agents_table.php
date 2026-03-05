<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agents', function (Blueprint $table) {

            // ⚠️ NE PAS remettre service_id si déjà présent

            $table->foreignId('direction_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('section_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('statut_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('categorie_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('position_administrative_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('agents', function (Blueprint $table) {

            $table->dropForeign(['direction_id']);
            $table->dropForeign(['section_id']);
            $table->dropForeign(['statut_id']);
            $table->dropForeign(['categorie_id']);
            $table->dropForeign(['position_administrative_id']);

            $table->dropColumn([
                'direction_id',
                'section_id',
                'statut_id',
                'categorie_id',
                'position_administrative_id',
            ]);
        });
    }
};