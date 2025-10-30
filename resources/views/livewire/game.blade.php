<div class="bg-white overflow-hidden shadow-sm
      sm:rounded-lg">
    <div class="p-6 text-gray-900 text-center">
        <div class="mb-4 text-right text-2xl font-bold text-gray-700">
            Puntuación: 
            <span class="text-blue-600"> {{ $score }}</span>
        </div>
        <h3 class="text-2xl font-bold">¡Resuelve la
      operación!</h3>
        <p class="text-gray-500 mb-6">{{ $level->description }}</p>
        
        {{-- El problema de matemáticas --}}
        <div class="text-6xl font-bold my-8 p-4 bg-gray-100 rounded-lg">
            <span>{{ $number1 }}</span>
            <span class="mx-4">{{ $operator }}</span>
            <span>{{ $number2 }}</span>
            <span class="mx-4">=</span>
            <span class="text-gray-400">?</span>
        </div>

        {{-- Mostramos el feedback si existe --}}
        @if ($feedback)
            <div class="my-4 text-xl font-bold {{ $isCorrect ? 'text-green-600' : 'text-red-600' }}">
                {{ $feedback }}
            </div>
        @endif

        {{-- Si la respuesta es correcta, mostramos el botón "Siguiente" --}}
        @if ($isCorrect)
            <button wire:click="generateProblem" class= "w-full text-white bg-blue-500 hover:bg-blue-600 font-bold py-3 px-6 rounded-lg text-2xl">
                Siguiente Problema
            </button>
        @else
            {{-- Si no, mostramos el formulario para responder --}}
            <form wire:submit.prevent="checkAnswer">
                <input type="number" wire:model.defer="userAnswer" class="text-3xl text-center w-48 rounded-md border-gray-300 shadow-sm" placeholder="Tu respuesta" autofocus>
                <button type="submit" class="ml-4 text-white bg-green-500 hover:bg-green-600 font-bold py-3 px-6 rounded-lg text-2xl">
                    Comprobar
                </button>
            </form>
        @endif
    </div>
</div>