<?php

namespace App\DTOs;

/**
 * Interface ReferenceDtoInterface
 * 
 * Contrato base para todos los DTOs de referencias.
 * Garantiza que cada DTO de referencia pueda convertirse a array
 * manteniendo consistencia en toda la aplicación.
 */

interface ReferenceDtoInterface {

    // Contvierte el DTO a un array estructurado
    public function toArray(): array;

    // Obtiene el ID de la entidad referenciada
    public function getEntityId(): int;

    // Obtiene el titulo de la entidad referenciada
    public function getEntityTitle(): string;

    // Obtiene el total de referencias encontradas
    public function getTotalReference(): int;

}