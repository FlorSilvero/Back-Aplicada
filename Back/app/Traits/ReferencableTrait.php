<?php


namespace App\Traits;
use App\DTOs\ReferenceDtoInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;


/**
 * Trait ReferencableTrait
 * 
 * Proporciona una implementación reutilizable del método getReferences()
 * para servicios que manejan entidades referenciables.
 * 
 * REQUISITOS: El servicio que use este trait debe definir:
 * - protected string $modelClass
 * - protected string $referenceDtoClass
 */
trait ReferencableTrait {

    // Obtiene las referencias donde se utiliza una entidad
    public function getReferences(int $id) : ReferenceDtoInterface{
        $modelClass = $this->modelClass;
        $dtoClass = $this->referenceDtoClass;

        $entity = $modelClass::find($id);

        if (!$entity) {
            throw new ModelNotFoundException("Entidad con ID {$id} no encontrada.");
        }

        // Devuelve el DTO (no el array)
        return $dtoClass::fromModel($entity);
    }   
}