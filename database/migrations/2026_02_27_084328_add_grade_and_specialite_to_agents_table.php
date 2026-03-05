<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('agents', function (Blueprint $table) {

            $table->foreignId('grade_id')
                  ->nullable()
                  ->after('grade')
                  ->constrained('grades')
                  ->cascadeOnDelete();

            $table->foreignId('specialite_id')
                  ->nullable()
                  ->after('grade_id')
                  ->constrained('specialites')
                  ->cascadeOnDelete();
        });
    }

    public function down()
    {
        Schema::table('agents', function (Blueprint $table) {

            $table->dropForeign(['grade_id']);
            $table->dropForeign(['specialite_id']);

            $table->dropColumn(['grade_id', 'specialite_id']);
        });
    }
};