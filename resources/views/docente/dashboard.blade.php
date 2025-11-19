<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panel de Docente') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Mensaje de Bienvenida -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-6 md:p-8 text-gray-900">
                    <h3 class="text-2xl font-bold mb-2">
                        ¡Hola, <span class="text-indigo-600">{{ Auth::user()->name }}</span>!
                    </h3>
                    <p class="text-gray-700">
                        Bienvenido al panel de estadísticas. Aquí puedes seguir el progreso de tus alumnos.
                    </p>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Total Alumnos Card -->
                <div class="bg-white p-6 rounded-lg shadow-md flex items-center">
                    <div class="bg-blue-500 text-white p-4 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.653-.124-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.653.124-1.283.356-1.857m0 0a3.002 3.002 0 013.29-2.143m3.29 2.143a3 3 0 11-6.58 0m6.58 0a3 3 0 10-6.58 0z" /></svg>
                    </div>
                    <div class="ml-4">
                        <h4 class="text-gray-500 text-sm font-semibold">Total de Alumnos Asignados</h4>
                        <p class="text-3xl font-bold text-gray-900">{{ $totalStudentCount }}</p>
                    </div>
                </div>
                <!-- Total Temas Card -->
                <div class="bg-white p-6 rounded-lg shadow-md flex items-center">
                    <div class="bg-green-500 text-white p-4 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" /></svg>
                    </div>
                    <div class="ml-4">
                        <h4 class="text-gray-500 text-sm font-semibold">Temas en tus Grados</h4>
                        <p class="text-3xl font-bold text-gray-900">{{ $topicCount }}</p>
                    </div>
                </div>
                <!-- Manage Content Card -->
                <a href="{{ route('docente.content.index') }}" class="bg-white p-6 rounded-lg shadow-md flex items-center hover:bg-gray-50 transition">
                    <div class="bg-indigo-500 text-white p-4 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v11.494m-5.747-8.494h11.494" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h4 class="text-gray-500 text-sm font-semibold">Gestionar Contenido</h4>
                        <p class="text-xl font-bold text-gray-900">Crear y Editar</p>
                    </div>
                </a>
            </div>

            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Student Progress Table (2/3 width) -->
                <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow-md">
                    <h4 class="text-xl font-bold mb-4">Progreso de Alumnos (Actividades Fijas)</h4>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alumno</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Progreso</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Completadas</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($studentsWithStats as $stat)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $stat['student']->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $stat['student']->email }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="w-full bg-gray-200 rounded-full h-4">
                                                <div class="bg-blue-600 h-4 rounded-full" style="width: {{ $stat['completion_percentage'] }}%"></div>
                                            </div>
                                            <span class="text-sm font-medium text-gray-700 ml-2">{{ $stat['completion_percentage'] }}%</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $stat['correct_count'] }} / {{ $stat['total_questions'] }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-4 text-center text-gray-500">No hay alumnos asignados para mostrar estadísticas.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Difficult Questions List (1/3 width) -->
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h4 class="text-xl font-bold mb-4">Preguntas con Mayor Dificultad</h4>
                    <ul class="space-y-4">
                        @forelse ($difficultQuestions as $question)
                            <li class="border-b pb-2">
                                <p class="text-sm text-gray-800 truncate">{{ $question->question_text }}</p>
                                <span class="text-xs font-bold text-red-500">{{ $question->failed_attempts }} intentos fallidos</span>
                            </li>
                        @empty
                            <li class="text-center text-gray-500">No hay datos de intentos para mostrar.</li>
                        @endforelse
                    </ul>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
