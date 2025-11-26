<?php

// app\Utils\QueryBuilderUtils.php


namespace App\Utils;

use App\Services\VersionService;
use Illuminate\Database\Eloquent\Builder;

/**
 * QueryBuilderUtils
 * Utilidad para construir queries complejas reutilizables
 */
class QueryBuilderUtils
{
    /**
     * Construir query base para obtener entidades por estado (published/archived/both)
     * 
     * @param VersionService $versionService Servicio de versiones
     * @param string $modelClass Clase del modelo (Diploma::class, Course::class, etc)
     * @param string $entityType Tipo de entidad ('diploma', 'course', 'module')
     * @param string|null $status Estado a filtrar ('published', 'archived', null para ambos)
     * @param array $relations Relaciones a cargar con eager loading
     * @return Builder Query builder listo para aplicar más filtros
     */
    public static function buildQueryByStatus(
        VersionService $versionService,
        string $modelClass,
        string $entityType,
        ?string $status,
        array $relations = []
    ): Builder {
        
        // Obtener IDs según el status
        $entityIds = self::getEntityIdsByStatus($versionService, $entityType, $status);

        if (empty($entityIds)) {
            // Devolver query que no traerá resultados
            return $modelClass::where('id', '<', 0);
        }

        // Construir query base con relaciones
        $query = $modelClass::with(self::prepareRelationsWithVersionFilter($relations, $status))
            ->whereIn('id', $entityIds);

        return $query;
    }


    /**
     * Obtener IDs de entidades según su status
     * 
     * @param VersionService $versionService
     * @param string $entityType
     * @param string|null $status
     * @return array Array de IDs
     */
    private static function getEntityIdsByStatus(
        VersionService $versionService,
        string $entityType,
        ?string $status
    ): array {
        switch ($status) {
            case 'published':
                return $versionService->getByStatus($entityType, 'published');
                
            case 'archived':
                return $versionService->getByStatus($entityType, 'archived');
                
            default:
                // Si status es null, obtener tanto published como archived
                $publishedIds = $versionService->getByStatus($entityType, 'published');
                $archivedIds = $versionService->getByStatus($entityType, 'archived');
                return array_unique(array_merge($publishedIds, $archivedIds));
        }
    }

    /**
     * Preparar relaciones con filtro de versiones si aplica
     * 
     * @param array $relations Array de nombres de relaciones
     * @param string|null $status Status para filtrar versiones
     * @return array Relaciones preparadas con closures si es necesario
     */
    private static function prepareRelationsWithVersionFilter(array $relations, ?string $status): array
    {
        // Si no hay status específico o no hay relación 'versions', devolver tal cual
        if (!$status || !in_array('versions', $relations)) {
            return $relations;
        }

        // Buscar la key de 'versions' en el array
        $versionsKey = array_search('versions', $relations);
        
        if ($versionsKey !== false) {
            // Reemplazar 'versions' por un closure que filtra por status
            $relations[$versionsKey] = 'versions:id,entity_id,entity_type,version_number,status,parent_version_id,created_at';
            
            // Alternativamente, usar un array asociativo correcto
            unset($relations[$versionsKey]);
            $relations['versions'] = function($query) use ($status) {
                $query->where('status', $status);
            };
        }

        return $relations;
    }

    /**
     * Aplicar búsqueda en múltiples campos de texto
     * 
     * @param Builder $query Query builder
     * @param string $search Término de búsqueda
     * @param array $fields Campos en los que buscar
     * @return Builder Query builder modificado
     */
    public static function applyMultiFieldSearch(Builder $query, string $search, array $fields): Builder
    {
        return $query->where(function($q) use ($search, $fields) {
            foreach ($fields as $field) {
                $q->orWhere($field, 'LIKE', "%{$search}%");
            }
        });
    }

    /**
     * Aplicar filtros de fecha (exacta o rango)
     * 
     * @param Builder $query Query builder
     * @param array $filters Array de filtros de fecha
     * @param string $field Nombre del campo de fecha
     * @return Builder Query builder modificado
     */
    public static function applyDateFilters(Builder $query, array $filters, string $field): Builder
    {
        // Fecha exacta
        if (!empty($filters[$field])) {
            $query->whereDate($field, $filters[$field]);
        }
        
        // Rango desde
        if (!empty($filters["{$field}_from"])) {
            $query->whereDate($field, '>=', $filters["{$field}_from"]);
        }
        
        // Rango hasta
        if (!empty($filters["{$field}_to"])) {
            $query->whereDate($field, '<=', $filters["{$field}_to"]);
        }

        return $query;
    }

    /**
     * Aplicar filtro por relación many-to-many con array de IDs
     * 
     * @param Builder $query Query builder
     * @param string $relation Nombre de la relación
     * @param array $ids Array de IDs a filtrar
     * @param string $table Nombre de la tabla pivot (opcional, se infiere de la relación)
     * @return Builder Query builder modificado
     */
    public static function applyRelationFilter(
        Builder $query, 
        string $relation, 
        array $ids,
        ?string $table = null
    ): Builder {
        return $query->whereHas($relation, function($q) use ($ids, $table) {
            if ($table) {
                $q->whereIn("{$table}.id", $ids);
            } else {
                $q->whereIn('id', $ids);
            }
        });
    }
}
