<?php

namespace App\Utils;

/**
 * Para validar los parámetros de las solicitudes para la paginación y ordenamiento
 */

class ValidationUtils
{
    /**
     * Valida per_page
     */
    public static function validatePerPage(int $perPage): int
    {
        return min(max($perPage, 5), 100);
    }

    /**
     * Valida sortBy
     */
    public static function validateSortBy(string $sortBy, array $allowedFields): string
    {
        return in_array($sortBy, $allowedFields) ? $sortBy : 'created_at';
    }

    /**
     * Valida sortDirection
     */
    public static function validateSortDirection(string $direction): string
    {
        return in_array(strtolower($direction), ['asc', 'desc']) ? strtolower($direction) : 'desc';
    }
}