<?php

use App\Http\Controllers\LevelController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return to_route('login');
});

Route::get('/dashboard', function () {
    $topics = \App\Models\Topic::all();
    return view('dashboard', ['topics' => $topics]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Esta ruta muestra la lista de niveles
Route::get('/levels', [LevelController::class, 'index'])->middleware(['auth'])->name('levels.index');
// Esta ruta muestra un nivel específico
Route::get('/levels/{level}', [LevelController::class, 'show'])->middleware(['auth'])->name('levels.show');

require __DIR__.'/auth.php';

// Admin User Management Routes
Route::middleware(['auth', 'can:is-admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    Route::resource('exercise-parameters', \App\Http\Controllers\Admin\ExerciseParameterController::class);
    Route::get('users/trashed', [\App\Http\Controllers\Admin\UserController::class, 'trashed'])->name('users.trashed');
    Route::patch('users/{id}/restore', [\App\Http\Controllers\Admin\UserController::class, 'restore'])->name('users.restore');
    Route::delete('users/{id}/force-delete', [\App\Http\Controllers\Admin\UserController::class, 'forceDelete'])->name('users.force-delete');
});

// Docente Dashboard Route
Route::middleware(['auth'])->prefix('docente')->name('docente.')->group(function () {
    Route::get('dashboard', [\App\Http\Controllers\DocenteController::class, 'dashboard'])->name('dashboard');
});

