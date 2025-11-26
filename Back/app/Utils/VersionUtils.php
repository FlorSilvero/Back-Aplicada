<?php

namespace App\Utils;

use App\Services\VersionService;
use App\Models\Version;
use Illuminate\Database\Eloquent\Collection;

class VersionUtils
{
    /**
     * Crear versión raíz (base) para una entidad
     */
    public static function createRootVersion(
        VersionService $versionService,
        string $entityType,
        int $entityId,
        string $status = 'published'
    ): Version {
        return $versionService->createRootVersion($entityType, $entityId, $status);
    }

    /**
     * Crear versión hija para una entidad
     */
    public static function createChildVersion(
        VersionService $versionService,
        string $entityType,
        int $entityId,
        int $parentId,
        string $status = 'published'
    ): Version {
        return $versionService->createChildVersion($entityType, $entityId, $parentId, $status);
    }

    /**
     * Actualizar estado de la versión de una entidad
     */
    public static function updateEntityStatus(
        VersionService $versionService,
        string $entityType,
        int $entityId,
        string $status
    ): bool {
        return $versionService->updateStatus($entityType, $entityId, $status);
    }

    /**
     * Obtener historial de versiones de una entidad
     */
    public static function getEntityVersionHistory(
        VersionService $versionService,
        string $entityType,
        string $modelClass,
        int $entityId,
        array $relations = []
    ): Collection {
        // Obtener la versión de la entidad especificada
        $currentVersion = Version::where('entity_type', $entityType)
            ->where('entity_id', $entityId)
            ->first();

        if (!$currentVersion) {
            return new Collection();
        }

        // Obtener todas las versiones relacionadas (base_version_id)
        $baseVersionId = $currentVersion->base_version_id ?? $currentVersion->id;
        
        $versionIds = Version::where('entity_type', $entityType)
            ->where(function ($query) use ($baseVersionId) {
                $query->where('base_version_id', $baseVersionId)
                      ->orWhere('id', $baseVersionId);
            })
            ->pluck('entity_id')
            ->toArray();

        // Obtener las entidades correspondientes con sus relaciones
        return $modelClass::with(array_merge($relations, ['versions']))
            ->whereIn('id', $versionIds)
            ->get();
    }

    /**
     * Verificar si una entidad tiene versiones hijas
     */
    public static function hasChildVersions(string $entityType, int $entityId): bool
    {
        return Version::where('entity_type', $entityType)
            ->whereHas('parentVersion', function ($query) use ($entityId) {
                $query->where('entity_id', $entityId);
            })
            ->exists();
    }

    /**
     * Obtener versión actual de una entidad
     */
    public static function getCurrentVersion(string $entityType, int $entityId): ?Version
    {
        return Version::where('entity_type', $entityType)
            ->where('entity_id', $entityId)
            ->first();
    }

    /**
     * Obtener todas las versiones de una familia (mismo base_version_id)
     */
    public static function getVersionFamily(string $entityType, int $baseVersionId): Collection
    {
        return Version::where('entity_type', $entityType)
            ->where(function ($query) use ($baseVersionId) {
                $query->where('base_version_id', $baseVersionId)
                      ->orWhere('id', $baseVersionId);
            })
            ->orderBy('created_at')
            ->get();
    }

    /**
     * Contar versiones de una entidad
     */
    public static function countVersions(string $entityType, int $baseVersionId): int
    {
        return Version::where('entity_type', $entityType)
            ->where(function ($query) use ($baseVersionId) {
                $query->where('base_version_id', $baseVersionId)
                      ->orWhere('id', $baseVersionId);
            })
            ->count();
    }
}