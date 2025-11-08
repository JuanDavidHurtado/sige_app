<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AuthSession
{
    public function handle(Request $request, Closure $next)
    {
        // Si no hay usuario autenticado, redirige al login
        if (!Session::has('usuario')) {
            return redirect()->route('login');
        }

        // Ejecuta la petición normalmente
        $response = $next($request);

        // Evita que el navegador guarde caché y permita volver atrás
        return $response->header('Cache-Control', 'no-cache, no-store, must-revalidate')
                        ->header('Pragma', 'no-cache')
                        ->header('Expires', '0');
    }
}
