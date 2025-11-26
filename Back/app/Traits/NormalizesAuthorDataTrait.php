<?php

namespace App\Traits;

use App\Utils\AuthorDataNormalizer;

/**
 * NormalizesAuthorDataTrait
 * 
 * Trait para normalizar datos de autor antes de crear/actualizar
 * Mantiene el servicio limpio delegando la normalización
 * 
 * Uso: use NormalizesAuthorDataTrait; en el servicio
 */
trait NormalizesAuthorDataTrait {
    /**
     * Normaliza los datos de autor antes de guardar
     * 
     * @param array $data Datos sin normalizar
     * @return array Datos normalizados
     */
    protected function normalizeAuthorData(array $data): array {
        return AuthorDataNormalizer::normalize($data);
    }
}