<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\Topic;
use Illuminate\Support\Facades\File;

class QuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Matemáticas
        $mathJsonPath = 'C:\laragon\www\P-E-ANN-GOULDEN\asistente_educativo\data\matematicas_preguntas.json';
        $mathQuestions = json_decode(File::get($mathJsonPath), true);
        foreach ($mathQuestions as $q) {
            $topic = Topic::where('name', $q['tema'])->first();
            if ($topic) {
                Question::create([
                    'question_text' => $q['pregunta'],
                    'options' => json_encode($q['opciones']),
                    'correct_answer' => $q['respuesta_correcta'],
                    'topic_id' => $topic->id,
                    'difficulty' => $q['dificultad'],
                ]);
            }
        }

        // Comunicación
        $comJsonPath = 'C:\laragon\www\P-E-ANN-GOULDEN\asistente_educativo\data\comunicacion_preguntas.json';
        $comQuestions = json_decode(File::get($comJsonPath), true);
        foreach ($comQuestions as $q) {
            $topic = Topic::where('name', $q['tema'])->first();
            if ($topic) {
                Question::create([
                    'question_text' => $q['pregunta'],
                    'options' => json_encode($q['opciones']),
                    'correct_answer' => $q['respuesta_correcta'],
                    'topic_id' => $topic->id,
                    'difficulty' => $q['dificultad'],
                ]);
            }
        }
    }
}