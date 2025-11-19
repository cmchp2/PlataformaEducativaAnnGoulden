<?php

namespace App\Livewire;

use App\Services\GeminiService;
use Livewire\Component;

class Chatbot extends Component
{
    public array $messages = [];
    public string $newMessage = '';
    public bool $isLoading = false;

    private GeminiService $geminiService;

    public function boot(GeminiService $geminiService)
    {
        $this->geminiService = $geminiService;
    }

    public function mount()
    {
        // Initialize with a welcome message from the AI
        $this->messages[] = [
            'role' => 'model',
            'content' => '¡Hola! Soy Ann, tu tutor de matemáticas. 🤓 ¿En qué problema necesitas ayuda hoy?'
        ];
    }

    public function sendMessage()
    {
        $trimmedMessage = trim($this->newMessage);
        if (empty($trimmedMessage)) {
            return;
        }

        // Add user message to history
        $this->messages[] = ['role' => 'user', 'content' => $trimmedMessage];

        // Reset input field
        $this->newMessage = '';

        // Show loading indicator
        $this->isLoading = true;
        
        // Get AI response
        $response = $this->geminiService->getChatResponse($this->messages);

        // Add AI response to history
        $this->messages[] = ['role' => 'model', 'content' => $response];

        // Hide loading indicator
        $this->isLoading = false;
    }

    public function render()
    {
        return view('livewire.chatbot');
    }
}
