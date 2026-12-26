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
        Schema::create('questions', function (Blueprint $table) {
            $table->id();

            // La pregunta pertenece a un Tema
            $table->foreignId('topic_id')
                  ->constrained('topics')
                  ->onDelete('cascade'); // Si se borra el tema, se borran sus preguntas

            // El texto del problema (ej. "Calcula: 5 + (3 * 2)" o "Juan tiene 10 manzanas...")
            $table->text('question_text');
            
            // --- NUEVOS CAMPOS ---
            // Ruta de la imagen (para geometría, etc.)
            $table->string('image_path')->nullable(); 

            // Las 5 alternativas
            $table->string('option_1');
            $table->string('option_2');
            $table->string('option_3');
            $table->string('option_4');
            $table->string('option_5');

            // El número de la opción correcta (1, 2, 3, 4, o 5)
            $table->tinyInteger('correct_option'); 
            // ---------------------

            // Nivel de dificultad (para tu idea de IA de 5 aciertos)
            $table->integer('difficulty_level')->default(1);

            // La retroalimentación/explicación que el alumno verá
            $table->text('explanation')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};