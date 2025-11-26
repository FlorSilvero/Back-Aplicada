<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Cache;

class RateLimit
{
    public function handle(Request $request, Closure $next, $maxAttempts = 60, $decayMinutes = 1): Response
    {
        // Convertir parámetros a enteros
        $maxAttempts = (int) $maxAttempts;
        $decayMinutes = (int) $decayMinutes;
        
        $key = $this->resolveRequestSignature($request);
        
        // Verificar límite de intentos (solo en caché, sin BD)
        if (Cache::has($key)) {
            $attempts = Cache::get($key);
            
            if ($attempts >= $maxAttempts) {
                return response()->json([
                    'success' => false,
                    'message' => 'Demasiados intentos. Intenta de nuevo más tarde.',
                    'retry_after' => $decayMinutes * 60
                ], 429);
            }
            
            Cache::increment($key);
        } else {
            Cache::put($key, 1, now()->addMinutes($decayMinutes));
        }

        $response = $next($request);

        // Si la respuesta es exitosa, limpiar el contador
        if ($response->getStatusCode() < 400) {
            Cache::forget($key);
        }

        return $response;
    }

    protected function resolveRequestSignature(Request $request)
    {
        $user = auth()->user();
        $ip = $request->ip();
        $route = $request->route()->getName() ?? $request->path();
        
        if ($user) {
            return "rate_limit:user:{$user->id}:{$route}";
        }
        
        return "rate_limit:ip:{$ip}:{$route}";
    }
}