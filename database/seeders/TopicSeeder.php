<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Topic;
use Illuminate\Support\Facades\File;

class TopicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subjects = ['Matemáticas', 'Comunicación'];
        $allTopics = [];

        // Matemáticas
        $mathJsonPath = 'C:\laragon\www\P-E-ANN-GOULDEN\asistente_educativo\data\matematicas_preguntas.json';
        $mathQuestions = json_decode(File::get($mathJsonPath), true);
        foreach ($mathQuestions as $question) {
            $allTopics[$question['tema']] = 'Matemáticas';
        }

        // Comunicación
        $comJsonPath = 'C:\laragon\www\P-E-ANN-GOULDEN\asistente_educativo\data\comunicacion_preguntas.json';
        $comQuestions = json_decode(File::get($comJsonPath), true);
        foreach ($comQuestions as $question) {
            $allTopics[$question['tema']] = 'Comunicación';
        }

        foreach ($allTopics as $topicName => $subjectName) {
            Topic::firstOrCreate([
                'nombre_tema' => $topicName,
                'materia' => $subjectName,
            ]);
        }
    }
}
