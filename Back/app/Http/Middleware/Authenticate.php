<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        // Para rutas de API, no redirigimos sino que devolvemos null
        // Esto hará que Laravel lance una AuthenticationException
        // que será manejada por el Handler.php y convertida a JSON
        if ($request->expectsJson() || $request->is('api/*')) {
            return null;
        }

        // Para rutas web normales, redirige al login
        return route('login');
    }
}