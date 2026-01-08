<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAge
{
    /**
     * Handle an incoming request.
     * Verifica si el usuario tiene la edad mínima requerida.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Obtener la edad del parámetro de la URL
        $age = $request->input('age');

        // Si no se proporciona edad o es menor de 18
        if (!$age || $age < 18) {
            return response('Acceso denegado. Debes ser mayor de 18 años.', 403);
        }

        // Si pasa la verificación, continuar con la petición
        return $next($request);
    }
}