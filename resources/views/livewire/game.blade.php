<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8"> <div class="bg-gradient-to-br from-blue-100 to-indigo-200 overflow-hidden shadow-2xl sm:rounded-2xl p-6 md:p-8">

            <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
                <div class="text-xl font-bold text-gray-700">
                    Vidas:
                    <span class="inline-block ml-2">
                        @for ($i = 0; $i < $lives; $i++)
                            <span class="text-red-500 text-3xl" title="Vida">❤️</span>
                        @endfor
                        @for ($i = $lives; $i < 3; $i++)
                            <span class="text-gray-300 text-3xl" title="Vida perdida">🤍</span>
                        @endfor
                    </span>
                </div>
                <div class="text-xl font-bold text-gray-700">
                    Puntuación:
                    <span class="inline-block ml-2 text-3xl text-blue-600">{{ $score }}</span>
                </div>
            </div>

            <div class="text-center">

                @if ($isGameOver)
                    
                    <div class="my-10 p-6 bg-white/50 rounded-lg text-center">
                        <h2 class="text-4xl font-extrabold text-blue-800 mb-4">¡Juego Terminado!</h2>
                        <p class="text-2xl text-gray-700 mb-8">
                            Tu puntuación final es: <span class="font-bold text-blue-600">{{ $score }}</span>
                        </p>
                        <button wire:click="resetGame" 
                                class="w-full sm:w-auto bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg text-2xl shadow-lg transform hover:scale-105 transition-transform duration-200">
                            Jugar de Nuevo
                        </button>
                    </div>

                @else

                    <div wire:key="question-{{ $gameMode }}-{{ $currentQuestion ? $currentQuestion['id'] : 'ia' }}">
                        
                        <div class="text-center">
                            
                            @if ($gameMode == 'fixed' && $currentQuestion)
                                <div class="bg-white rounded-lg shadow-inner p-6">
                                    <h3 class="text-2xl font-bold text-indigo-700 mb-4">{{ $topic->name }} (Fijo)</h3>
                                    
                                    <p class="text-2xl md:text-3xl font-semibold text-gray-800 my-6">
                                        {{ $currentQuestion['question'] }}
                                    </p>

                                    @if (isset($currentQuestion['image_path']) && $currentQuestion['image_path'])
                                        <div class="my-6 flex justify-center">
                                            <img src="{{ Storage::url($currentQuestion['image_path']) }}" alt="Imagen del problema" class="max-w-full md:max-w-sm rounded-lg border border-gray-200 shadow-md">
                                        </div>
                                    @endif

                                    <div class="mt-8 space-y-4 text-left max-w-lg mx-auto">
                                        @foreach ($options as $key => $optionText)
                                            <label for="option-{{ $key }}" 
                                                   class="flex items-center p-4 border-2 rounded-lg cursor-pointer transition-all duration-150
                                                          {{ $awaitingNextQuestion && $currentQuestion['answer'] == $key ? 'border-green-500 bg-green-50' : '' }}
                                                          {{ $awaitingNextQuestion && $selectedAnswer == $key && $currentQuestion['answer'] != $key ? 'border-red-500 bg-red-50' : '' }}
                                                          {{ !$awaitingNextQuestion ? 'border-gray-200 hover:border-indigo-500' : 'opacity-75' }}">
                                                
                                                <input type="radio" id="option-{{ $key }}" wire:model="selectedAnswer" value="{{ $key }}" 
                                                       class="h-6 w-6 text-indigo-600 border-gray-300 focus:ring-indigo-500"
                                                       {{ $awaitingNextQuestion ? 'disabled' : '' }}>
                                                <span class="ml-4 text-lg font-medium text-gray-700">{{ $optionText }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                    <x-input-error :messages="$errors->get('selectedAnswer')" class="mt-2 text-red-600 font-bold" />
                                </div>
                            
                            @elseif ($gameMode == 'ia')
                                <div class="bg-white rounded-lg shadow-inner p-6">
                                    <h3 class="text-2xl font-bold text-purple-700 mb-4">{{ $topic->name }} (Modo IA - Nivel {{ $aiDifficultyLevel }})</h3>
                                    <p class="text-sm text-gray-500">¡Completaste las preguntas del docente! Ahora, la IA genera preguntas infinitas.</p>
                                    
                                    <div class="text-6xl font-extrabold text-gray-800 my-10 p-6 min-h-[150px] flex items-center justify-center">
                                        @if ($isLoadingAi)
                                            <span class="inline-block animate-spin rounded-full h-10 w-10 border-t-4 border-b-4 border-purple-500"></span>
                                            <span class="ml-4 text-xl text-gray-600">Generando pregunta...</span>
                                        @else
                                            <p>{{ $currentQuestion['question'] ?? 'Cargando pregunta...' }}</p>
                                        @endif
                                    </div>
                                    
                                    <input  wire:model.defer="selectedAnswer" 
                                            type="text" 
                                            class="text-4xl text-center w-48 mx-auto rounded-lg shadow-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                            placeholder="?"
                                            autofocus
                                            wire:keydown.enter="submitAnswer"
                                            {{ $awaitingNextQuestion || $isLoadingAi ? 'disabled' : '' }}>
                                    <x-input-error :messages="$errors->get('selectedAnswer')" class="mt-2 text-red-600 font-bold" />
                                </div>
                            
                            @else
                                <p class="text-2xl text-gray-600">Cargando pregunta...</p>
                            @endif

                            <div class="mt-6">
                                @if ($awaitingNextQuestion)
                                    <div class="flex justify-center items-center gap-4">
                                        <button type="button" wire:click="nextQuestion"
                                                class="w-full sm:w-auto bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg text-xl shadow-lg transform hover:scale-105 transition-transform duration-200">
                                            Continuar
                                        </button>
                                
                                        @if ($showIncreaseDifficultyButton)
                                            <button type="button" wire:click="increaseDifficulty"
                                                    class="w-full sm:w-auto bg-purple-600 hover:bg-purple-800 text-white font-bold py-3 px-6 rounded-lg text-xl shadow-lg transform hover:scale-105 transition-transform duration-200 animate-pulse"
                                                    title="¡Sube de nivel para un mayor desafío!">
                                                Aumentar Dificultad 🔥
                                            </button>
                                        @endif
                                    </div>
                                @else
                                    <button type="button" wire:click="submitAnswer"
                                            class="w-full sm:w-auto bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-8 rounded-lg text-2xl shadow-lg transform hover:scale-105 transition-transform duration-200"
                                            wire:loading.attr="disabled"
                                            wire:target="submitAnswer">
                                        
                                        <span wire:loading wire:target="submitAnswer" class="inline-block animate-spin rounded-full h-5 w-5 border-t-2 border-b-2 border-white"></span>
                                        <span wire:loading.remove wire:target="submitAnswer">Comprobar</span>
                                    </button>
                                @endif
                            </div>
                            </div>
                    </div>
                @endif

                @if ($message && !$isGameOver)
                    <div class="mt-6 p-4 rounded-lg text-center
                        {{ $messageClass == 'text-green-600' ? 'bg-green-100 border border-green-400' : '' }}
                        {{ $messageClass == 'text-red-600' ? 'bg-red-100 border border-red-400' : '' }}
                        {{ $messageClass == 'text-purple-600' ? 'bg-purple-100 border border-purple-400' : '' }}
                    ">
                        
                        <p class="text-2xl font-semibold {{ $messageClass }}">
                            {{ $message }}
                        </p>

                        @if ($explanation)
                            <div class="mt-4 pt-4 border-t border-gray-300 text-left">
                                <strong class="text-gray-700 font-bold">Explicación:</strong>
                                <p class="text-gray-600">{{ $explanation }}</p>
                            </div>
                        @endif
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>