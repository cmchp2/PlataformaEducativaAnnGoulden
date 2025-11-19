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
        Schema::table('users', function (Blueprint $table) {
            $table->integer('grade')->nullable()->after('role')->comment('Grado al que pertenece el alumno');
            $table->string('section', 10)->nullable()->after('grade')->comment('Sección a la que pertenece el alumno (ej. A, B)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['grade', 'section']);
        });
    }
};
