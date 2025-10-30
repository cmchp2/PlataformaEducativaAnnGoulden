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
        Schema::table('topics', function (Blueprint $table) {
            $table->renameColumn('name', 'nombre_tema');
            $table->renameColumn('subject', 'materia');
            $table->integer('order')->nullable();
            $table->unique('nombre_tema');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('topics', function (Blueprint $table) {
            $table->renameColumn('nombre_tema', 'name');
            $table->renameColumn('materia', 'subject');
            $table->dropColumn('order');
            $table->dropUnique(['nombre_tema']);
        });
    }
};
