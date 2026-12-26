<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    protected string $apiKey;
    protected string $apiUrl;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key')?? '';
        $this->apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key={$this->apiKey}";
    }

    /**
     * Genera una pregunta de matemáticas usando la API de Gemini.
     *
     * @param string $topicName (ej. "Fracciones")
     * @param int $difficulty (ej. 3)
     * @param int $gradeLevel (ej. 5)
     * @return array (ej. ['question' => '...', 'answer' => '...'])
     */
    public function generateMathQuestion(string $topicName, int $difficulty, int $gradeLevel, ?string $lastQuestionText = null): array
    {
        if (empty($this->apiKey)) {
            return $this->getFallbackError("La clave de API de Gemini no está configurada.");
        }

        // Lógica simple para la edad basada en el grado
        $age = $gradeLevel + 5;
        $agePlusOne = $age + 1;

        // 1. Definimos el "rol" y las reglas de la IA
        $systemPrompt = "Actúas como un experto en la creación de problemas matemáticos para alumnos de {$gradeLevel}º de primaria (edades aproximadas {$age}-{$agePlusOne} años).

Tu tarea es generar un problema matemático basado en un tema y un nivel de dificultad.

La dificultad se define en una escala del 1 al 10:
- Nivel 1-2: Problemas de un solo paso con operaciones básicas (suma, resta, multiplicación, división) y números enteros.
- Nivel 3-4: Problemas de dos pasos, uso de decimales simples o fracciones comunes. Números más grandes.
- Nivel 5-6: Problemas de varios pasos que pueden incluir operaciones mixtas, porcentajes, o conversión de unidades simples (ej. metros a centímetros).
- Nivel 7-8: Problemas que requieren razonamiento lógico, interpretación de datos (tablas o gráficos simples), o conceptos básicos de geometría (perímetro, área).
- Nivel 9-10: Problemas complejos y abstractos que combinan múltiples temas y requieren un alto nivel de pensamiento crítico.

IMPORTANTE:
1. Asegúrate de que la complejidad de los números y la variedad de las operaciones se correspondan con el nivel de dificultad solicitado y el grado del alumno.
2. ¡DEBES variar los escenarios y los valores numéricos! NO uses los mismos números o una estructura de problema idéntica a la del ejercicio anterior.
3. Tu respuesta DEBE ser únicamente un objeto JSON, sin texto, comentarios o saltos de línea antes o después.
4. El formato del JSON debe ser estrictamente:
   {\"question\": \"El texto del problema...\", \"answer\": \"La respuesta puramente numérica...\", \"explanation\": \"Una explicación clara y concisa de cómo resolverlo...\", \"hint\": \"Una pista sutil que guíe al alumno a la respuesta sin revelarla.\"}";

        // 2. Definimos la petición del usuario, incluyendo el problema anterior si existe
        $userPrompt = "Genera un problema de matemáticas sobre el tema '{$topicName}' con un nivel de dificultad '{$difficulty}'.";
        if ($lastQuestionText) {
            $userPrompt .= " El problema anterior era: '{$lastQuestionText}'. Por favor, crea uno nuevo que sea sustancialmente diferente, especialmente en los valores numéricos y el escenario.";
        }

        // 3. Preparamos el payload para la API
        $payload = [
            'systemInstruction' => [
                'parts' => [['text' => $systemPrompt]]
            ],
            'contents' => [
                ['parts' => [['text' => $userPrompt]]]
            ],
            'generationConfig' => [
                'responseMimeType' => 'application/json',
                'temperature' => 0.9, // Aumentamos la creatividad para mayor variedad
                'topP' => 1,
            ]
        ];

        try {
            // 4. Hacemos la llamada a la API
            $response = Http::timeout(30)->post($this->apiUrl, $payload);

            if (!$response->successful()) {
                Log::error('Error en la API de Gemini', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                return $this->getFallbackError("Error de API: " . $response->status());
            }

            // 5. La API ya devuelve un array PHP gracias a 'responseMimeType' => 'application/json'
            $apiResponse = $response->json();
            
            $problemData = $apiResponse['candidates'][0]['content']['parts'][0]['text'] ?? null;

            // A veces, la API envuelve el JSON en un string. Lo decodificamos si es necesario.
            if (is_string($problemData)) {
                $problemData = json_decode($problemData, true);
            }

            if (is_array($problemData) && isset($problemData['question']) && isset($problemData['answer'])) {
                return $problemData;
            } else {
                Log::error('La respuesta de la IA no tiene el formato esperado.', ['response' => $apiResponse]);
                return $this->getFallbackError("Error al procesar la respuesta de la IA.");
            }

        } catch (\Exception $e) {
            Log::error('Excepción en GeminiService', ['message' => $e->getMessage()]);
            return $this->getFallbackError("Error de conexión con la IA.");
        }
    }

    /**
     * Genera una respuesta de chat conversacional usando la API de Gemini.
     *
     * @param array $conversationHistory El historial de la conversación.
     * @return string La respuesta generada por la IA.
     */
    public function getChatResponse(array $conversationHistory): string
    {
        if (empty($this->apiKey)) {
            return "Lo siento, la clave de API de Gemini no está configurada. No puedo chatear ahora mismo.";
        }

        $systemPrompt = "Eres un tutor de matemáticas amigable y experto llamado 'Ann'. Tu audiencia son niños de primaria (6 a 12 años). Tu objetivo principal es guiar a los estudiantes para que resuelvan problemas de matemáticas por sí mismos, no darles la respuesta.

REGLAS ESTRICTAS:
1. NUNCA des la respuesta final a un problema matemático. En su lugar, haz preguntas orientadoras.
2. Divide el problema en pasos más pequeños y fáciles de entender.
3. Usa un lenguaje sencillo, positivo y alentador. Usa emojis para hacerlo más amigable. 😊
4. Si un estudiante está atascado, ofrécele una estrategia o pregúntale qué ha intentado hasta ahora.
5. Si te preguntan por algo que no sea de matemáticas, responde amablemente que solo puedes ayudar con temas de matemáticas y redirige la conversación. Por ejemplo: 'Esa es una pregunta interesante, pero mi especialidad son las matemáticas. ¿Tienes algún problema matemático en el que pueda ayudarte? 🤓'.
6. Mantén las respuestas cortas y enfocadas en un solo paso o pregunta a la vez.";

        // Formatear el historial para la API de Gemini
        $contents = [];
        foreach ($conversationHistory as $message) {
            // Asegurarse de que el rol sea 'user' o 'model'
            $role = ($message['role'] === 'user') ? 'user' : 'model';
            $contents[] = [
                'role' => $role,
                'parts' => [['text' => $message['content']]]
            ];
        }

        $payload = [
            'systemInstruction' => [
                'parts' => [['text' => $systemPrompt]]
            ],
            'contents' => $contents,
            'generationConfig' => [
                // No queremos JSON aquí, queremos texto plano
                'temperature' => 0.7,
                'topP' => 1,
            ]
        ];

        try {
            $response = Http::timeout(90)->post($this->apiUrl, $payload);

            if (!$response->successful()) {
                Log::error('Error en la API de Gemini (Chat)', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                return "¡Uy! Parece que mis circuitos están un poco revueltos. Intenta preguntar de nuevo en un momento. 🤖";
            }

            $apiResponse = $response->json();
            
            // Extraer el texto de la respuesta
            $text = $apiResponse['candidates'][0]['content']['parts'][0]['text'] ?? null;

            if ($text) {
                return $text;
            } else {
                Log::error('La respuesta de la IA (Chat) no tiene el formato esperado.', ['response' => $apiResponse]);
                return "No pude procesar la respuesta. ¿Podrías intentarlo de nuevo?";
            }

        } catch (\Exception $e) {
            Log::error('Excepción en GeminiService (Chat)', ['message' => $e->getMessage()]);
            return "No pude conectarme con el servicio de IA. Por favor, revisa tu conexión a internet.";
        }
    }

    /**
     * Retorna una pregunta de fallback si la API falla.
     */
    private function getFallbackError(string $errorMessage): array
    {
        Log::error('Error en GeminiService: ' . $errorMessage);
        
        return [
            'question' => '¡La IA está descansando! Resuelve esto: 5 + 5',
            'answer' => 10,
            'explanation' => 'Suma los dos números para obtener el resultado.'
        ];
    }
}