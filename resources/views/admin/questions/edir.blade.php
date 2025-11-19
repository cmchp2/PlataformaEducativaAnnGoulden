<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Pregunta') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8 text-gray-900">

                    <!-- Resumen de Errores -->
                    @if ($errors->any())
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                            <strong class="font-bold">{{ __('¡Ups! Algo salió mal.') }}</strong>
                            <span class="block sm:inline">{{ __('Por favor, corrige los siguientes errores:') }}</span>
                            <ul class="mt-3 list-disc list-inside text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Formulario con soporte para subida de archivos (enctype) -->
                    <form action="{{ route('admin.questions.update', $question) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT') <!-- Importante para la actualización -->

                        <!-- Tema -->
                        <div>
                            <x-input-label for="topic_id" :value="__('Tema al que pertenece')" />
                            <select id="topic_id" name="topic_id" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="">Selecciona un tema</option>
                                @foreach ($topics as $topic)
                                    <option value="{{ $topic->id }}" {{ old('topic_id', $question->topic_id) == $topic->id ? 'selected' : '' }}>
                                        {{ $topic->name }} (Grado: {{ $topic->grade_level }})
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('topic_id')" class="mt-2" />
                        </div>

                        <!-- Texto de la Pregunta -->
                        <div>
                            <x-input-label for="question_text" :value="__('Texto del Problema (Enunciado)')" />
                            <textarea id="question_text" name="question_text" rows="4" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>{{ old('question_text', $question->question_text) }}</textarea>
                            <x-input-error :messages="$errors->get('question_text')" class="mt-2" />
                        </div>

                        <!-- Imagen (Opcional) -->
                        <div>
                            <x-input-label for="image_path" :value="__('Cambiar Imagen (Opcional)')" />
                            <input id="image_path" name="image_path" type="file" class="block mt-1 w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" accept="image/png, image/jpeg, image/jpg">
                            <x-input-error :messages="$errors->get('image_path')" class="mt-2" />
                            
                            <!-- Vista previa de la imagen actual -->
                            @if ($question->image_path)
                                <div class="mt-4">
                                    <span class="block text-sm font-medium text-gray-700">Imagen Actual:</span>
                                    <img src="{{ Storage::url($question->image_path) }}" alt="Imagen de la pregunta" class="mt-2 w-1/2 rounded-md border border-gray-300 p-2">
                                    <p class="text-xs text-gray-500 mt-1">Si subes una nueva imagen, esta será reemplazada.</p>
                                </div>
                            @endif
                        </div>

                        <!-- Alternativas (Opciones) -->
                        <div class="space-y-4 border-t border-b border-gray-200 py-6">
                            <label class="block font-medium text-lg text-gray-700">Alternativas</label>
                            <p class="text-sm text-gray-500 -mt-2 mb-4">Escribe las 5 alternativas y marca la que es correcta.</p>

                            @for ($i = 1; $i <= 5; $i++)
                            <div class="flex items-center gap-3">
                                <!-- Radio button para marcar la correcta -->
                                <input type="radio" id="correct_option_{{ $i }}" name="correct_option" value="{{ $i }}" class="h-5 w-5 text-indigo-600 focus:ring-indigo-500 border-gray-300" 
                                    {{ old('correct_option', $question->correct_option) == $i ? 'checked' : '' }}>
                                
                                <!-- Input para el texto de la opción -->
                                <label for="option_{{ $i }}" class="sr-only">Alternativa {{ $i }}</label>
                                <x-text-input id="option_{{ $i }}" class_="" type="text" name="option_{{ $i }}" :value="old('option_' . $i, $question['option_' . $i])" placeholder="Texto de la alternativa {{ $i }}" required style="flex-grow: 1;"/>
                            </div>
                            <x-input-error :messages="$errors->get('option_' . $i)" class="mt-1 ml-8" />
                            @endfor
                            
                            <x-input-error :messages="$errors->get('correct_option')" class="mt-2 font-bold text-red-600" />
                        </div>

                        <!-- Nivel de Dificultad -->
                        <div>
                            <x-input-label for="difficulty_level" :value="__('Nivel de Dificultad (para IA)')" />
                            <x-text-input id="difficulty_level" class="block mt-1 w-full" type="number" name="difficulty_level" :value="old('difficulty_level', $question->difficulty_level)" required min="1" />
                            <p class="text-sm text-gray-500 mt-1">Este nivel le dirá a la IA qué tan difícil debe ser el siguiente problema.</p>
                            <x-input-error :messages="$errors->get('difficulty_level')" class="mt-2" />
                        </div>

                        <!-- Explicación (Opcional) -->
                        <div>
                            <x-input-label for="explanation" :value="__('Explicación / Retroalimentación (Opcional)')" />
                            <textarea id="explanation" name="explanation" rows="3" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('explanation', $question->explanation) }}</textarea>
                            <p class="text-sm text-gray-500 mt-1">Esta explicación se mostrará al alumno si falla la pregunta.</p>
                            <x-input-error :messages="$errors->get('explanation')" class="mt-2" />
                        </div>

                        <!-- Botones -->
                        <div class="flex items-center justify-end mt-6 gap-4">
                            <a href="{{ route('admin.questions.index') }}" class="text-sm text-gray-600 hover:text-gray-900 rounded-md">
                                {{ __('Cancelar') }}
                            </a>
                            
                            <x-primary-button>
                                {{ __('Actualizar Pregunta') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>