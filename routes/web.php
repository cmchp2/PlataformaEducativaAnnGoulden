<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request; // Añadido para la redirección
use App\Models\User; // Añadido para los roles
use App\Models\Topic; // Cargar los temas

// Controladores de Admin
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\TopicController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Docente\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Redirigir la ruta raíz "/" al login
Route::get('/', function () {
    return redirect()->route('login');
});

// Rutas de Breeze (Login, Registro, etc.)
require __DIR__.'/auth.php';


// --- RUTAS PROTEGIDAS (Solo para usuarios logueados) ---
Route::middleware(['auth', 'verified'])->group(function () {

    // --- RUTA PRINCIPAL /DASHBOARD (Redirige según el rol) ---
    Route::get('/dashboard', function (Request $request) {
        $user = $request->user();

        if ($user->isSuperAdmin() || $user->isAdmin()) {
            return redirect()->route('admin.users.index');
        
        } elseif ($user->isDocente()) {
            return (new DashboardController)->index(); // Llama al nuevo controlador
        
        } elseif ($user->isAlumno()) {
            
            // --- LÓGICA DE ALUMNO ---
            // 1. Buscar solo los temas que corresponden al grado del alumno
            $topics = Topic::where('grade_level', $user->grade)
                             ->orderBy('name')
                             ->get();
            // 2. Pasarlos a la vista del panel de alumno
            return view('alumno.dashboard', ['topics' => $topics]);
            

        }

        // Fallback por si acaso (debería ser para SuperAdmin si no se redirige)
        return view('dashboard');

    })->name('dashboard');

    // Ruta para la página de "Editar Perfil"
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- RUTAS DE ADMINISTRACIÓN (Solo SuperAdmin y Admin) ---
    Route::middleware('role.admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
        
        // CRUD de Usuarios
        Route::resource('users', UserController::class);

        // Importación masiva de usuarios (temporalmente movida fuera para diagnóstico)
        // Route::get('users/import', \App\Livewire\Admin\MassCreateUsers::class)->name('users.import');
    });

    // --- RUTA DE PRUEBA (FUERA DEL MIDDLEWARE) ---
    // Se usa el nombre original para que el botón existente funcione
    Route::get('admin/users/import', \App\Livewire\Admin\MassCreateUsers::class)->name('admin.users.import');

    // --- RUTAS DE GESTIÓN (Admins y Docentes) ---
    Route::group([
        'prefix' => 'admin',
        'as' => 'admin.',
        'middleware' => function ($request, $next) {
            $user = $request->user();
            if ($user->isSuperAdmin() || $user->isAdmin() || $user->isDocente()) {
                return $next($request);
            }
            abort(403, 'Acción no autorizada.');
        }
    ], function () {
        // CRUD de Temas
        Route::resource('topics', TopicController::class);
        
        // CRUD de Preguntas Fijas
        Route::resource('questions', QuestionController::class);
    });

    // --- RUTAS PARA DOCENTES ---
    Route::middleware(['auth', 'role.docente'])->prefix('docente')->name('docente.')->group(function () {
        Route::get('contenido', \App\Livewire\Docente\ManageContent::class)->name('content.index');
    });


    // --- RUTA DEL JUEGO (Solo Alumnos) ---
    // Esta ruta recibe el ID del tema y se lo pasa a la vista 'play'
    Route::get('/jugar/{topic}', function (Topic $topic) {
        
        // Seguridad: Solo los alumnos pueden acceder aquí
        if (!auth()->user()->isAlumno()) {
            return redirect('/dashboard')->with('error', 'Acción no permitida.');
        }

        // Carga la vista 'play' y le pasa el objeto Topic
        // Esta vista 'play' cargará Livewire
        return view('alumno.play', ['topic' => $topic]);
        
    })->name('game.play');

    // --- RUTA DE CONTENIDO (Solo Alumnos) ---
    Route::get('/contenido/{topic}', \App\Livewire\Alumno\ViewContent::class)->name('content.view');

});