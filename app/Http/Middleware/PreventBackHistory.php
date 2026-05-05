<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventBackHistory
{
    /**
     * Maneja una solicitud entrante.
     * Añade cabeceras para evitar que el navegador guarde la página en caché.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Estas líneas obligan al navegador a pedir la página al servidor 
        // siempre, en lugar de usar una copia guardada.
        return $response->header('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate')
                        ->header('Pragma', 'no-cache')
                        ->header('Expires', 'Sun, 02 Jan 1990 00:00:00 GMT');
    }
}