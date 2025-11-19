@php use App\Models\User; @endphp <!-- MOVIDO AL INICIO -->

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Usuario') }}: {{ $user->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form action="{{ route('admin.users.update', $user) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <!-- Nombre -->
                        <div>
                            <x-input-label for="name" :value="__('Nombre')" />
                            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Email -->
                        <div class="mt-4">
                            <x-input-label for="email" :value="__('Email')" />
                            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $user->email)" required autocomplete="username" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <!-- Alpine.js container para visibilidad condicional -->
                        <div x-data="{ role: '{{ old('role', $user->role) }}' }">
                            <!-- Rol -->
                            <div class="mt-4">
                                <x-input-label for="role" :value="__('Rol')" />
                                <select name="role" id="role" x-model="role" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                    <option value="" disabled>Selecciona un rol</option>
                                    <option value="{{ User::ROLE_ADMIN }}" @selected(old('role', $user->role) == User::ROLE_ADMIN)>Admin</option>
                                    <option value="{{ User::ROLE_DOCENTE }}" @selected(old('role', $user->role) == User::ROLE_DOCENTE)>Docente</option>
                                    <option value="{{ User::ROLE_ALUMNO }}" @selected(old('role', $user->role) == User::ROLE_ALUMNO)>Alumno</option>
                                </select>
                                <x-input-error :messages="$errors->get('role')" class="mt-2" />
                            </div>

                            <!-- Campos para Alumnos: Grado y Sección -->
                            <div x-show="role === '{{ User::ROLE_ALUMNO }}'" x-transition class="mt-4 space-y-4 p-4 bg-gray-50 rounded-lg border">
                                <h4 class="font-semibold text-gray-700">Datos del Alumno</h4>
                                <!-- Grado -->
                                <div>
                                    <x-input-label for="grade" :value="__('Grado')" />
                                    <select name="grade" id="grade" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                        <option value="" disabled {{ old('grade', $user->grade) == null ? 'selected' : '' }}>Selecciona un grado</option>
                                        @foreach (range(1, 6) as $g)
                                            <option value="{{ $g }}" @selected(old('grade', $user->grade) == $g)>{{ $g }}</option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('grade')" class="mt-2" />
                                </div>

                                <!-- Sección -->
                                <div>
                                    <x-input-label for="section" :value="__('Sección')" />
                                    <select name="section" id="section" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                        <option value="" disabled {{ old('section', $user->section) == null ? 'selected' : '' }}>Selecciona una sección</option>
                                        @foreach (['A', 'B', 'C', 'D', 'E'] as $s)
                                            <option value="{{ $s }}" @selected(old('section', $user->section) == $s)>{{ $s }}</option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('section')" class="mt-2" />
                                </div>
                            </div> {{-- Cierre de Campos para Alumnos --}}

                            <!-- Campos para Docentes: Asignaciones de Grado y Sección -->
                            <div x-show="role === '{{ User::ROLE_DOCENTE }}'" x-transition class="mt-4 space-y-4 p-4 bg-gray-50 rounded-lg border">
                                <h4 class="font-semibold text-gray-700 mb-4">Asignaciones del Docente</h4>
                                <p class="text-sm text-gray-600 mb-4">Selecciona los grados y secciones que este docente gestionará.</p>

                                <div class="grid grid-cols-6 gap-4">
                                    @foreach (range(1, 6) as $grade)
                                        <div class="col-span-1">
                                            <p class="font-medium text-gray-800">Grado {{ $grade }}</p>
                                            @foreach (['A', 'B', 'C', 'D', 'E'] as $section)
                                                @php
                                                    $assignmentValue = $grade . '-' . $section;
                                                    $isChecked = $user->assignments->contains(function ($assignment) use ($grade, $section) {
                                                        return $assignment->grade == $grade && $assignment->section == $section;
                                                    });
                                                @endphp
                                                <div class="flex items-center mt-2">
                                                    <input type="checkbox" name="assignments[]" id="assignment-{{ $assignmentValue }}" value="{{ $assignmentValue }}" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" @checked($isChecked)>
                                                    <label for="assignment-{{ $assignmentValue }}" class="ml-2 text-sm text-gray-700">{{ $section }}</label>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endforeach
                                </div>
                                <x-input-error :messages="$errors->get('assignments')" class="mt-2" />
                            </div>
                        </div> {{-- Cierre de x-data --}}

                        <!-- Contraseña -->
                        <div class="mt-4">
                            <x-input-label for="password" :value="__('Nueva Contraseña (Opcional)')" />
                            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" autocomplete="new-password" />
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            <p class="text-sm text-gray-500 mt-1">Deja este campo en blanco si no deseas cambiar la contraseña.</p>
                        </div>

                        <!-- Confirmar Contraseña -->
                        <div class="mt-4">
                            <x-input-label for="password_confirmation" :value="__('Confirmar Nueva Contraseña')" />
                            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" autocomplete="new-password" />
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('admin.users.index') }}" class="text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                {{ __('Cancelar') }}
                            </a>
                            
                            <x-primary-button class="ms-4">
                                {{ __('Actualizar Usuario') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>