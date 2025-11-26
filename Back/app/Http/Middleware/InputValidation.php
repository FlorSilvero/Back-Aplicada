<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class InputValidation
{
    // longitud máxima por campo (configurable vía env: SANITIZER_MAX_INPUT_LENGTH)
    protected int $maxLength;

    public function __construct()
    {
        $this->maxLength = (int) env('SANITIZER_MAX_INPUT_LENGTH', 10000);
    }

    public function handle(Request $request, Closure $next): Response
    {
        $data = $request->all();

        $this->sanitizeRecursive($data);

        $request->merge($data);

        return $next($request);
    }

    private function sanitizeRecursive(&$value, string $keyPath = ''): void
    {
        // Ignorar archivos subidos
        if ($value instanceof UploadedFile) {
            return;
        }

        if (is_array($value)) {
            foreach ($value as $k => &$v) {
                $this->sanitizeRecursive($v, $keyPath === '' ? (string)$k : $keyPath . '.' . $k);
            }
            unset($v);
            return;
        }

        if (!is_string($value)) {
            return;
        }

        // 1) Eliminar caracteres de control invisibles (salva tab/newline si se desea)
        $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value);

        // 2) Quitar etiquetas <script> completas (previene XSS en la fuente)
        $value = preg_replace('/<script[\s\S]*?>[\s\S]*?<\/script>/i', '', $value);

        // 3) Colapsar espacios y trim
        $value = preg_replace('/\s+/u', ' ', $value);
        $value = trim($value);

        // 4) Comprobar longitud multibyte
        if (mb_strlen($value, 'UTF-8') > $this->maxLength) {
            abort(413, 'Entrada demasiado larga');
        }

        // 5) Detectar patrones sospechosos (loggear, no bloquear salvo criterio)
        if (preg_match('/\b(UNION|SELECT|INSERT|UPDATE|DELETE|DROP)\b/i', $value) ||
            preg_match('/(--|;|\/\*|\*\/)/', $value)) {
            Log::warning('Input sospechoso detectado', [
                'key' => $keyPath,
                'snippet' => mb_strimwidth($value, 0, 200, '...', 'UTF-8'),
            ]);
        }
    }
}