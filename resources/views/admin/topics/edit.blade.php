<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Tema') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form action="{{ route('admin.topics.update', $topic) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <!-- Nombre -->
                        <div>
                            <x-input-label for="name" :value="__('Nombre del Tema')" />
                            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $topic->name)" required autofocus autocomplete="name" />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Grado (Grade Level) -->
                        <div class="mt-4">
                            <x-input-label for="grade_level" :value="__('Grado Escolar (1-6)')" />
                            <x-text-input id="grade_level" class="block mt-1 w-full" type="number" name="grade_level" :value="old('grade_level', $topic->grade_level)" required min="1" max="6" />
                            <x-input-error :messages="$errors->get('grade_level')" class="mt-2" />
                        </div>

                        <!-- Descripción -->
                        <div class="mt-4">
                            <x-input-label for="description" :value="__('Descripción (Opcional)')" />
                            <textarea id="description" name="description" rows="4" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('description', $topic->description) }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>


                        <div class="flex items-center justify-end mt-4">
                             <a href="{{ route('admin.topics.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-800 uppercase tracking-widest hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 ms-4">
                                {{ __('Cancelar') }}
                            </a>
                            
                            <x-primary-button class="ms-4">
                                {{ __('Actualizar Tema') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>