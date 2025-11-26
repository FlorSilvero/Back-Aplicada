<?php

namespace App\Utils;

/**
 * AuthorDataNormalizer
 * 
 * Utilidad para normalizar y validar datos de autores
 * Reutilizable para otros modelos que requieran normalización similar
 */
class AuthorDataNormalizer {
    /**
     * Normaliza un array completo de datos de autor
     * 
     * @param array $data Datos del autor sin normalizar
     * @return array Datos normalizados
     */
    public static function normalize(array $data): array {
        $normalized = $data;

        // Normalizar nombre
        if (isset($normalized['name'])) {
            $normalized['name'] = self::normalizeName($normalized['name']);
        }

        // Normalizar apellido
        if (isset($normalized['last_name'])) {
            $normalized['last_name'] = self::normalizeName($normalized['last_name']);
        }

        // Normalizar DNI (quitar puntos, guiones, espacios)
        if (isset($normalized['dni'])) {
            $normalized['dni'] = self::normalizeDni($normalized['dni']);
        }

        // Normalizar email (solo lowercase y trim)
        if (isset($normalized['email'])) {
            $normalized['email'] = self::normalizeEmail($normalized['email']);
        }

        // Normalizar especialidad
        if (isset($normalized['specialty'])) {
            $normalized['specialty'] = self::normalizeSpecialty($normalized['specialty']);
        }

        return $normalized;
    }

    /**
     * Normaliza nombre o apellido
     * - Trim de espacios
     - Capitalización estándar (ucwords)
     * 
     * @param string|null $value
     * @return string|null
     */
    public static function normalizeName(?string $value): ?string {
        if (empty($value)) {
            return $value;
        }

        // Trim y normalizar espacios múltiples
        $normalized = trim($value);
        $normalized = preg_replace('/\s+/', ' ', $normalized);
        
        // Capitalización estándar (primera letra de cada palabra en mayúscula)
        $normalized = mb_convert_case($normalized, MB_CASE_TITLE, 'UTF-8');
        
        return $normalized;
    }

    /**
     * Normaliza DNI
     * - Quita puntos, guiones, espacios
     * - Solo deja números
     * 
     * @param string|null $value
     * @return string|null
     */
    public static function normalizeDni(?string $value): ?string {
        if (empty($value)) {
            return $value;
        }

        // Quitar todo excepto números
        $normalized = preg_replace('/[^0-9]/', '', $value);
        
        return $normalized;
    }

    /**
     * Normaliza email
     * - Trim y lowercase
     * 
     * @param string|null $value
     * @return string|null
     */
    public static function normalizeEmail(?string $value): ?string {
        if (empty($value)) {
            return $value;
        }

        return strtolower(trim($value));
    }

    /**
     * Normaliza especialidad
     * - Trim y capitalización estándar
     * 
     * @param string|null $value
     * @return string|null
     */
    public static function normalizeSpecialty(?string $value): ?string {
        if (empty($value)) {
            return null; // Null si está vacío
        }

        // Trim y normalizar espacios múltiples
        $normalized = trim($value);
        $normalized = preg_replace('/\s+/', ' ', $normalized);
        
        // Capitalización estándar
        $normalized = mb_convert_case($normalized, MB_CASE_TITLE, 'UTF-8');
        
        return $normalized;
    }
}