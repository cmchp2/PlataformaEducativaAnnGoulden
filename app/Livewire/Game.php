<?php

namespace App\Livewire;

use App\Models\Level;
use Livewire\Component;
use Exception;

class Game extends Component
{
    public Level $level;
    public int $number1;
    public int $number2;
    public string $operator = '+';
    public ?int $userAnswer = null;
    public string $feedback = '';
    public bool $isCorrect = false;
    public int $score = 0;

    public function mount(Level $level)
    {
        $this->level = $level;
        $this->generateProblem();
    }

    public function generateProblem()
    {
        $this->userAnswer = null;
        $this->feedback = '';
        $this->isCorrect = false;

        match ($this->level->operation_type) {
            'addition' => $this->generateAdditionProblem(),
            'subtraction' => $this->generateSubtractionProblem(),
            'multiplication' => $this->generateMultiplicationProblem(),
            default => throw new Exception('Tipo de operación no válido'),
        };
    }

    public function generateAdditionProblem()
    {
        $max = pow(10, $this->level->difficulty) - 1;
        $min = ($this->level->difficulty > 1) ? pow(10, $this->level->difficulty - 1) : 1;

        $this->number1 = rand($min, $max);
        $this->number2 = rand($min, $max);
        $this->operator = '+';
    }

    public function generateSubtractionProblem()
    {
        $max = pow(10, $this->level->difficulty) - 1;
        $min = ($this->level->difficulty > 1) ? pow(10, $this->level->difficulty - 1) : 1;

        $this->number1 = rand($min, $max);
        $this->number2 = rand($min, $this->number1); // Asegura que el resultado no sea negativo
        $this->operator = '-';
    }

    public function generateMultiplicationProblem()
    {
        // La dificultad determina la tabla de multiplicar
        $this->number1 = $this->level->difficulty;
        $this->number2 = rand(1, 10);
        $this->operator = '×';
    }

    public function checkAnswer()
    {
        $correctAnswer = match ($this->operator) {
            '+' => $this->number1 + $this->number2,
            '-' => $this->number1 - $this->number2,
            '×' => $this->number1 * $this->number2,
        };

        if ((int)$this->userAnswer == $correctAnswer) {
            $this->feedback = '¡Correcto! ¡Muy bien!';
            $this->isCorrect = true;
            $this->score += 10 * $this->level->difficulty; // La puntuación depende de la dificultad de la pregunta
        } else {
            $this->feedback = 'Casi... La respuesta correcta era ' . $correctAnswer . '. ¡Sigue intentando!';
            $this->isCorrect = false;
        }
    }

    public function render()
    {
        return view('livewire.game');
    }
}