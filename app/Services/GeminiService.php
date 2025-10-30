<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    protected $apiKey;
    protected $endpoint = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent';

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key');
    }

    private function generateContent(string $prompt): ?array
    {
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post($this->endpoint . '?key=' . $this->apiKey, [
            'contents' => [
                [
                    'parts' => [
                        [
                            'text' => $prompt
                        ]
                    ]
                ]
            ]
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        Log::error('Error communicating with Gemini API', [
            'status' => $response->status(),
            'response' => $response->body()
        ]);

        return null;
    }

    private function extractText(array $response): string
    {
        return $response['candidates'][0]['content']['parts'][0]['text'] ?? '';
    }

    public function getEncouragingMessage(string $studentName): string
    {
        $prompt = "Crea un mensaje de ánimo corto y motivador para un estudiante llamado {$studentName} que está aprendiendo un nuevo tema. El mensaje debe ser positivo y alentador.";
        $response = $this->generateContent($prompt);
        return $this->extractText($response);
    }

    public function getHint(string $question, string $wrongAnswer): string
    {
        $prompt = "El estudiante ha respondido '{$wrongAnswer}' a la pregunta: '{$question}'. Proporciona una pista sutil y breve que guíe al estudiante hacia la respuesta correcta sin revelarla directamente.";
        $response = $this->generateContent($prompt);
        return $this->extractText($response);
    }

    public function getDetailedExplanation(string $question, string $correctAnswer): string
    {
        $prompt = "Explica detalladamente y paso a paso cómo resolver la siguiente pregunta: '{$question}'. La respuesta correcta es '{$correctAnswer}'. La explicación debe ser clara y fácil de entender para un estudiante.";
        $response = $this->generateContent($prompt);
        return $this->extractText($response);
    }

    public function generatePracticeQuestions(string $topic, int $count = 3): string
    {
        $prompt = "Genera {$count} nuevas preguntas de práctica sobre el tema '{$topic}'. Las preguntas deben tener un formato similar a las que ya existen en el sistema, incluyendo la pregunta, opciones y la respuesta correcta. Formatea la salida como un JSON.";
        $response = $this->generateContent($prompt);
        return $this->extractText($response);
    }
}