<?php

// app/traits/VersionUtils.php

namespace App\Traits;

use App\Services\VersionService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;

/**
 * Trait VersionTrait
 *
 * Proporciona lógica reutilizable de versionado para entidades versionables.
 * Requiere que el servicio use inyección de dependencias para VersionService.
 */
trait VersionTrait {

    protected VersionService $versionService;

    // Asigna el servicio de versionado al trait (desde el constructor del servicio que lo use)
    public function setVersionService(VersionService $versionService): void {
        $this->versionService = $versionService;
    }

    // Crear una versión raíz para una nueva entidad
    public function createRootVersion(
        string $entityType,
        int $entityId,
        string $status = 'published'
    ): void {
        $this->versionService->create(
            $entityType,
            $entityId,
            null, // No hay versión previa
            [
                'version_number' => '1.0',
                'status' => $status
            ]
        );
    }

    // Crear una nueva versión hija basada en la versión más reciente del padre
    public function createChildVersion(
        string $entityType,
        int $entityId,
        int $parentId,
        string $status = 'published'
    ): void {
        // Obtener versión más reciente del padre
        $parentVersion = $this->versionService->getMostRecentVersion($entityType, $parentId);

        if (!$parentVersion) {
            throw new ModelNotFoundException(
                "No se encontró una versión para el {$entityType} padre con ID {$parentId}"
            );
        }

        // Generar siguiente número de versión
        $nextVersionNumber = $this->versionService->generateNextChildVersionNumber($parentVersion);

        // Crear la nueva versión como hijo
        $this->versionService->create(
            $entityType,
            $entityId,
            $parentVersion->id,
            [
                'version_number' => $nextVersionNumber,
                'status' => $status
            ]
        );
    }

    // Actualizar el estado de la versión actual de una entidad
    public function updateEntityStatus(
        string $entityType,
        int $entityId,
        string $status
    ): void {
        // Normalizar y validar el status
        $status = strtolower(trim($status));
        $allowed = ['published', 'archived'];

        if (!in_array($status, $allowed, true)) {
            throw new \InvalidArgumentException("Estado inválido para versión: {$status}");
        }

        // Buscar la versión de la entidad
        $version = $this->versionService->getById($entityId, $entityType);

        if ($version) {
            // Actualizar el estado de la versión existente
            $this->versionService->updateStatus($version, $status);
        } else {
            // Si no existe versión, crear una nueva con el status
            $this->versionService->create($entityType, $entityId, null, [
                'status' => $status
            ]);
        }
    }

    // Obtener el historial de versiones de una entidad, con las entidades ordenadas
    public function getEntityVersionHistory(
        string $entityType,
        string $modelClass,
        int $entityId,
        array $relations = []
    ): Collection {
        // Obtener la cadena de ancestros (IDs)
        $ancestorChain = $this->versionService->getVersionHistory($entityType, $entityId);

        // Obtener las entidades correspondientes
        $entities = $modelClass::with($relations)
            ->whereIn('id', $ancestorChain)
            ->get()
            ->keyBy('id');

        // Ordenar según la cadena de ancestros (desde el especificado hasta la raíz)
        $orderedEntities = $ancestorChain->map(function ($id) use ($entities) {
            return $entities->get($id);
        })->filter(); // Filtrar nulls

        return new Collection($orderedEntities);
    }
}
