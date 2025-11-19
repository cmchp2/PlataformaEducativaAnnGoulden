<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Creación Masiva de Usuarios') }}
    </h2>
</x-slot>

<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6 sm:px-20 bg-white border-b border-gray-200">
                <div class="text-2xl">
                    Importar Usuarios desde CSV/Excel
                </div>

                <div class="mt-6 text-gray-500">
                    Sube un archivo .csv o .xlsx para crear múltiples cuentas de usuario. Asegúrate de que el archivo tenga los encabezados correctos: `name`, `email`, `password`, `role`, `grade` (opcional), `section` (opcional).
                </div>
                
                <div class="mt-8">
                    <form wire:submit.prevent="importUsers" enctype="multipart/form-data">
                        <input type="file" wire:model="file" class="block w-full text-sm text-gray-500
                            file:mr-4 file:py-2 file:px-4
                            file:rounded-md file:border-0
                            file:text-sm file:font-semibold
                            file:bg-indigo-50 file:text-indigo-700
                            hover:file:bg-indigo-100" />
                        
                        @error('file') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror

                        <button type="submit" class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            Importar Usuarios
                        </button>
                    </form>

                    @if (session()->has('success'))
                        <div class="mt-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    @if (session()->has('error'))
                        <div class="mt-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                            <span class="block sm:inline">{{ session('error') }}</span>
                        </div>
                    @endif
                </div>

                <div class="mt-8">
                    <h3 class="text-xl font-bold">Plantilla de Archivo</h3>
                    <p class="text-gray-600">Puedes usar la siguiente estructura como plantilla para tu archivo CSV o Excel:</p>
                    <pre class="bg-gray-100 p-4 rounded-md mt-2 text-sm">
name,email,password,role,grade,section
Juan Pérez,juan.perez@example.com,password123,alumno,5,A
María López,maria.lopez@example.com,securepass,docente,,
Administrador,admin@example.com,adminpass,admin,,
                    </pre>
                </div>
            </div>
        </div>
    </div>
</div>
