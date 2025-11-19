<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <!-- Título del Tema que se está jugando -->
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                ¡A practicar: <span class="text-blue-600">{{ $topic->name }}</span>!
            </h2>
            
            <!-- Botón para regresar al panel de temas -->
            <a href="{{ route('dashboard') }}" 
               class="py-2 px-4 bg-gray-500 hover:bg-gray-700 text-white rounded-lg font-bold shadow transform hover:scale-105 transition-transform">
                &larr; Volver a Temas
            </a>
        </div>
    </x-slot>

    <!-- 
      Aquí es donde cargamos nuestro componente de Livewire 'Game'.
      Le pasamos la variable $topic, que el componente recibirá 
      automáticamente en su método mount().
    -->
    @livewire('game', ['topic' => $topic])

</x-app-layout>
