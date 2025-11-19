<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // --- LÍNEA AÑADIDA ---
        // Aquí registramos nuestro middleware con el apodo 'role.admin'
        $middleware->alias([
            'role.admin' => \App\Http\Middleware\CheckAdminRole::class,
            'role.docente' => \App\Http\Middleware\CheckDocenteRole::class,
        ]);
        // --- FIN DE LÍNEA AÑADIDA ---
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();