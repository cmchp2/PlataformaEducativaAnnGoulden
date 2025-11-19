<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panel de Alumno') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8 text-gray-900">
                    
                    <!-- Mensaje de Bienvenida -->
                    <h3 class="text-2xl font-bold mb-6">
                        ¡Hola, <span class="text-blue-600">{{ Auth::user()->name }}</span>! Elige un tema para practicar:
                    </h3>
                    
                    <!-- Rejilla de Temas -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                        @forelse ($topics as $topic)
                            <!-- Tarjeta de Tema (enlace al juego) -->
                            <div class="block p-6 bg-white border border-gray-200 rounded-xl shadow-lg transform hover:scale-105 hover:shadow-xl transition-all duration-200 ease-in-out">
                                
                                <h4 class="text-2xl font-extrabold mb-2 text-gray-800">{{ $topic->name }}</h4>
                                <p class="text-gray-600 mb-4 h-12 overflow-hidden">{{ $topic->description }}</p>
                                
                                <div class="flex justify-between items-center mt-4">
                                    <!-- Enlace para Jugar -->
                                    <a href="{{ route('game.play', $topic) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-800 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                                        Jugar
                                    </a>

                                    <!-- Enlace para Contenido Teórico -->
                                    <a href="{{ route('content.view', $topic) }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 active:bg-green-800 focus:outline-none focus:border-green-900 focus:ring ring-green-300 disabled:opacity-25 transition ease-in-out duration-150">
                                        Contenido Teórico
                                    </a>
                                </div>

                                <!-- Etiqueta de Grado -->
                                <div class="text-right mt-4">
                                    <span class="inline-block bg-gray-100 text-gray-800 text-sm font-bold px-3 py-1 rounded-full">
                                        Grado: {{ $topic->grade_level }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <!-- Mensaje si no hay temas creados -->
                            <div class="md:col-span-2 lg:col-span-3 text-center text-gray-500 p-10">
                                <p class="text-xl font-semibold">No hay temas disponibles en este momento.</p>
                                <p>(Pídele a tu administrador que cree algunos temas y sus parámetros de ejercicios).</p>
                            </div>
                        @endforelse
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>