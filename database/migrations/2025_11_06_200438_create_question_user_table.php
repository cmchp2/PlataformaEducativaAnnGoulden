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
        // Esta tabla rastrea qué preguntas fijas ha completado un alumno
        Schema::create('question_progress', function (Blueprint $table) {
            $table->id();
            
            // A qué usuario pertenece este progreso
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');
            
            // Qué pregunta completó
            $table->foreignId('question_id')
                  ->constrained('questions')
                  ->onDelete('cascade');
            
            // ¿La respondió correctamente?
            $table->boolean('is_correct');
            
            // ¿Cuántos intentos le tomó? (Para estadísticas futuras)
            $table->integer('attempts')->default(1);

            $table->timestamps(); // created_at será la fecha en que la completó

            // Un usuario solo debe tener un registro de "completado" por cada pregunta fija
            $table->unique(['user_id', 'question_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('question_progress');
    }
};