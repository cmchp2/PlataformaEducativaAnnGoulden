<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
// Asegúrate de que User está importado
use App\Models\User;

class CheckAdminRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Esta es la forma correcta de verificarlo, usando el objeto $request
        // y las funciones que definimos en el modelo User.
        if (!$request->user() || !($request->user()->isSuperAdmin() || $request->user()->isAdmin())) {
            abort(403, 'Acceso no autorizado.');
        }

        return $next($request);
    }
}
