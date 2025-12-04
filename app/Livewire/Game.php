<?php

namespace App\Livewire;

use App\Models\Question;
use App\Models\Topic;
use App\Services\GeminiService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class Game extends Component
{
    public Topic $topic;
    private GeminiService $geminiService;

    // Estado del Juego
    public $lives = 3;
    public $score = 0;
    public $isGameOver = false;

    // Estado de la Pregunta Actual
    public $currentQuestion = null; // Puede ser un objeto Question o un array de la IA
    public $options = [];
    public $selectedAnswer = null;

    // Estado del Juego (IA vs Fijo)
    public $gameMode = 'fixed';

    // --- PROPIEDADES PARA IA ---
    public $aiDifficultyLevel = 1;
    public $aiCorrectAnswersCount = 0;
    public $isLoadingAi = false;
    public $showIncreaseDifficultyButton = false; // NUEVA PROPIEDAD
    public $lastAiQuestionText = null;

    // Mensajes de Feedback
    public $message = '';
    public $messageClass = '';
    public $explanation = '';

    // Controla si el usuario debe hacer clic en "Siguiente"
    public $awaitingNextQuestion = false;

    public function boot(GeminiService $geminiService)
    {
        $this->geminiService = $geminiService;
    }

    public function mount(Topic $topic)
    {
        $this->topic = $topic;
        $this->startGame();
    }

    public function startGame()
    {
        $this->resetGame();
        $this->loadNextQuestion();
    }

    public function loadNextQuestion()
    {
        $this->resetQuestionState();
        $userId = Auth::id();

        $topicQuestionIds = $this->topic->questions()->pluck('id');

        $completedQuestionIds = DB::table('question_progress')
            ->where('user_id', $userId)
            ->whereIn('question_id', $topicQuestionIds)
            ->where('is_correct', true)
            ->pluck('question_id');

        $nextQuestionId = $topicQuestionIds->diff($completedQuestionIds)->first();

        if ($nextQuestionId) {
            $this->gameMode = 'fixed';
            $questionModel = Question::find($nextQuestionId);
            $this->currentQuestion = [
                'id' => $questionModel->id,
                'question' => $questionModel->question_text,
                'answer' => $questionModel->correct_option,
                'explanation' => $questionModel->explanation,
            ];
            $this->options = [
                1 => $questionModel->option_1,
                2 => $questionModel->option_2,
                3 => $questionModel->option_3,
                4 => $questionModel->option_4,
                5 => $questionModel->option_5,
            ];
        } else {
            $this->gameMode = 'ia';
            $this->generateAiQuestion();
        }
    }

    public function submitAnswer()
    {
        if ($this->isGameOver || $this->awaitingNextQuestion) return;

        $this->validate(['selectedAnswer' => 'required']);

        $userAnswer = $this->evaluateAnswer($this->selectedAnswer);
        $correctAnswer = $this->evaluateAnswer($this->currentQuestion['answer']);

        // Comprobar si ambas respuestas pudieron ser evaluadas
        if ($userAnswer === null) {
            $this->message = 'Formato de respuesta no reconocido. Intenta con números o fracciones (ej. 3/4).';
            $this->messageClass = 'text-red-600';
            return;
        }

        // Usar una pequeña tolerancia para la comparación de flotantes
        $isCorrect = (abs($userAnswer - $correctAnswer) < 0.001);

        if ($isCorrect) {
            $this->handleCorrectAnswer();
            $this->awaitingNextQuestion = true;
        } else {
            $this->handleIncorrectAnswer();
        }

        if ($this->gameMode == 'fixed') {
            DB::table('question_progress')->updateOrInsert(
                ['user_id' => Auth::id(), 'question_id' => $this->currentQuestion['id']],
                ['is_correct' => $isCorrect, 'attempts' => DB::raw('attempts + 1'), 'updated_at' => now()]
            );
        }

        if ($this->lives <= 0) {
            $this->isGameOver = true;
            $this->message = "¡Juego Terminado! Tu puntuación final es: {$this->score}";
            $this->messageClass = 'text-blue-600';
        }
    }

    private function evaluateAnswer($answer): ?float
    {
        if (is_numeric($answer)) {
            return (float) $answer;
        }

        $answer = trim((string) $answer);

        // Manejar comas como separador decimal
        $answer = str_replace(',', '.', $answer);

        // Manejar fracciones como "1/2"
        if (strpos($answer, '/') !== false) {
            $parts = explode('/', $answer);
            if (count($parts) === 2 && is_numeric($parts[0]) && is_numeric($parts[1]) && $parts[1] != 0) {
                return (float) $parts[0] / (float) $parts[1];
            }
        }
        
        // Si después de los reemplazos es numérico
        if (is_numeric($answer)) {
            return (float) $answer;
        }

        return null; // Retorna null si el formato no es reconocido
    }

    public function handleCorrectAnswer()
    {
        $this->score += 10;
        $this->message = '¡Correcto! ¡Sigue así!';
        $this->messageClass = 'text-green-600';

        if ($this->gameMode == 'ia') {
            $this->aiCorrectAnswersCount++;
            if ($this->aiCorrectAnswersCount >= 3) {
                $this->showIncreaseDifficultyButton = true;
                $this->message = '¡Excelente racha! Puedes aumentar la dificultad si quieres.';
            }
        }
    }

    public function handleIncorrectAnswer()
    {
        $this->lives -= 1;
        $this->messageClass = 'text-red-600';

        // For AI mode, prioritize showing a hint.
        if ($this->gameMode == 'ia') {
            $this->aiCorrectAnswersCount = 0;
            $this->showIncreaseDifficultyButton = false;
            
            if (!empty($this->currentQuestion['hint'])) {
                $this->message = '¡Casi! Aquí tienes una pista:';
                $this->explanation = $this->currentQuestion['hint'];
            } else {
                // Fallback for AI questions if no hint is provided
                $this->message = "¡Incorrecto! La respuesta correcta era {$this->currentQuestion['answer']}.";
            }
        } 
        // For fixed mode, show the explanation and answer.
        else {
            $this->message = "¡Incorrecto! La respuesta correcta era {$this->currentQuestion['answer']}.";
            if (!empty($this->currentQuestion['explanation'])) {
                $this->explanation = $this->currentQuestion['explanation'];
            }
        }
    }

    public function generateAiQuestion()
    {
        $this->isLoadingAi = true;
        $this->currentQuestion = null;

        try {
            // Pasamos la última pregunta generada para fomentar la variedad
            $questionData = $this->geminiService->generateMathQuestion(
                $this->topic->name,
                $this->aiDifficultyLevel,
                $this->topic->grade_level,
                $this->lastAiQuestionText
            );

            if (is_array($questionData) && isset($questionData['question']) && isset($questionData['answer'])) {
                $this->currentQuestion = [
                    'id' => 'ia-' . uniqid(),
                    'question' => $questionData['question'],
                    'answer' => $questionData['answer'],
                    'explanation' => $questionData['explanation'] ?? '',
                    'hint' => $questionData['hint'] ?? null,
                ];
                // Guardamos el texto de la pregunta actual para la siguiente iteración
                $this->lastAiQuestionText = $questionData['question'];
            } else {
                Log::error('La respuesta de GeminiService no es un array válido o le faltan claves.', ['response' => $questionData]);
                $this->setFallbackQuestion();
            }
        } catch (\Exception $e) {
            Log::error('Error al llamar a GeminiService: ' . $e->getMessage());
            $this->setFallbackQuestion();
        } finally {
            $this->isLoadingAi = false;
        }
    }

    private function setFallbackQuestion()
    {
        $this->message = 'Hubo un problema al generar la pregunta de IA. Usando una de respaldo.';
        $this->messageClass = 'text-orange-500';
        $a = rand(1, 10) * $this->aiDifficultyLevel;
        $b = rand(1, 10);
        $this->currentQuestion = [
            'id' => 'fallback-' . uniqid(),
            'question' => "¿Cuánto es {$a} + {$b}?",
            'answer' => $a + $b,
            'explanation' => 'Esta es una pregunta de respaldo debido a un error de conexión.',
        ];
    }

    public function resetGame()
    {
        $this->lives = 3;
        $this->score = 0;
        $this->isGameOver = false;
        $this->aiDifficultyLevel = 1;
        $this->aiCorrectAnswersCount = 0;
        $this->showIncreaseDifficultyButton = false;
        $this->lastAiQuestionText = null; // Reiniciar la última pregunta
        $this->resetQuestionState();
    }

    private function resetQuestionState()
    {
        $this->selectedAnswer = null;
        $this->message = '';
        $this->messageClass = '';
        $this->explanation = '';
        $this->awaitingNextQuestion = false;
    }

    public function nextQuestion()
    {
        if ($this->isGameOver) return;

        if ($this->awaitingNextQuestion) {
            $this->showIncreaseDifficultyButton = false; // Oculta el botón al continuar
            $this->loadNextQuestion();
        }
    }

    // --- NUEVO MÉTODO ---
    public function increaseDifficulty()
    {
        if (!$this->showIncreaseDifficultyButton) return;

        $this->aiDifficultyLevel++;
        $this->aiCorrectAnswersCount = 0;
        $this->showIncreaseDifficultyButton = false;
        
        $this->message = '¡Nivel aumentado a ' . $this->aiDifficultyLevel . '!';
        $this->messageClass = 'text-purple-600';

        // Forzamos la carga de una nueva pregunta de IA con la nueva dificultad
        $this->gameMode = 'ia';
        $this->awaitingNextQuestion = false; // Permitir que la nueva pregunta se muestre inmediatamente
        $this->generateAiQuestion();
    }

    public function render()
    {
        return view('livewire.game');
    }
}