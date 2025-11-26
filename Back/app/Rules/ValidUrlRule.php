<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidUrlRule implements Rule
{
    /**
     * Lista de dominios de ejemplo que deben ser rechazados
     */
    private const EXAMPLE_DOMAINS = [
        'example.com',
        'example.org',
        'example.net',
        'test.com',
        'test.org',
        'localhost',
        '127.0.0.1',
    ];

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        // Si el valor está vacío o es null, la validación pasa (porque es nullable)
        if (empty($value)) {
            return true;
        }

        // Primero verificar que tenga formato de URL válido
        if (!filter_var($value, FILTER_VALIDATE_URL)) {
            return false;
        }

        // Extraer el dominio de la URL
        $parsedUrl = parse_url($value);
        
        if (!isset($parsedUrl['host'])) {
            return false;
        }

        $host = strtolower($parsedUrl['host']);

        // Remover el puerto si existe (ej: example.com:8080 -> example.com)
        $host = preg_replace('/:\d+$/', '', $host);

        // Verificar que no sea un dominio de ejemplo
        // Verificamos tanto el dominio exacto como subdominios
        foreach (self::EXAMPLE_DOMAINS as $exampleDomain) {
            if ($host === $exampleDomain) {
                return false;
            }
            // Verificar si es un subdominio de un dominio de ejemplo
            // Ejemplo: test.example.com debería ser rechazado
            if (str_ends_with($host, '.' . $exampleDomain)) {
                return false;
            }
        }

        // Verificar que el dominio tenga un DNS válido
        // Primero intentamos con gethostbyname que es más compatible (funciona en Windows)
        $ip = @gethostbyname($host);
        
        // Si gethostbyname devuelve el mismo host, significa que no resolvió
        if ($ip === $host) {
            // Fallback: intentar con checkdnsrr si está disponible (no funciona en Windows por defecto)
            if (function_exists('checkdnsrr')) {
                $hasValidDns = checkdnsrr($host, 'A') || checkdnsrr($host, 'AAAA') || checkdnsrr($host, 'CNAME');
                if (!$hasValidDns) {
                    return false;
                }
            } else {
                // Si checkdnsrr no está disponible y gethostbyname falló, rechazamos
                return false;
            }
        }

        return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'La URL proporcionada no es válida. Verifique que el dominio sea correcto y no sea una URL de ejemplo.';
    }
}

