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
        Schema::create('topics', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Ej: "Sumas Básicas", "Restas Llevando"
            $table->text('description')->nullable(); // Ej: "Sumas de dos dígitos para 1er Grado"
            $table->unsignedTinyInteger('grade_level'); // Para 1er, 2do, 3er grado, etc.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('topics');
    }
};