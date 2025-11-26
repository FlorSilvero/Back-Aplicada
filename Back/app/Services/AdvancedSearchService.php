<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use App\Models\Course;
use App\Models\Diploma;
use App\Models\Module;
use App\Models\Material;

class AdvancedSearchService {
    /**
     * Búsqueda principal usando tsvector con ranking y cache
     */
    public function globalSearch(string $query, array $options = []): array {
        $entityType = $options['entity_type'] ?? null;
        // Support multiple entity types via options['entity_types'] (array or comma-separated string)
        $entityTypes = $options['entity_types'] ?? null;
        if (is_string($entityTypes)) {
            $entityTypes = array_values(array_filter(array_map('trim', explode(',', $entityTypes))));
        }
        if (empty($entityTypes) && $entityType) {
            $entityTypes = [$entityType];
        }
        $status = $options['status'] ?? null; // published|archived
        $academicAreaId = $options['academic_area_id'] ?? null;
        $topicId = $options['topic_id'] ?? null;
        $authorId = $options['author_id'] ?? null;
        $page = max(1, $options['page'] ?? 1);
        $perPage = min(50, max(5, $options['per_page'] ?? 15));
        $useCache = $options['cache'] ?? true;
        $sortBy = $options['sort_by'] ?? 'all';
        $startDate = $options['start_date'] ?? null;
        $endDate = $options['end_date'] ?? null;
        
        // Normalizar query para PostgreSQL
        $normalizedQuery = $this->normalizeQuery($query);
        
        // Detectar si es una búsqueda solo por filtros (query vacía o solo espacios)
        $isFilterOnlySearch = empty(trim($query)) || trim($query) === ' ';
        
        // Clave de cache (incluir todos los filtros)
        $cacheKey = "search:" . md5($query . $entityType . $status . $academicAreaId . $topicId . $authorId . $page . $perPage . $sortBy . $startDate . $endDate);
        
        if ($useCache && Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }
        
        try {
            $results = collect();
            
            // Preparar filtros de fecha para pasar a los métodos de búsqueda
            $dateFilters = [];
            if ($startDate) {
                $dateFilters['start_date'] = $startDate;
            }
            if ($endDate) {
                $dateFilters['end_date'] = $endDate;
            }
            
            // Log para debugging (remover en producción)
            if (!empty($dateFilters)) {
                \Log::info("Date filters applied in globalSearch", [
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'dateFilters' => $dateFilters
                ]);
            }
            
            if ($isFilterOnlySearch) {
                // Búsqueda solo por filtros (sin texto)
                if (!empty($entityTypes)) {
                    // Si vienen varios tipos, iterar
                    $results = collect();
                    foreach ($entityTypes as $et) {
                        $results = $results->merge($this->getAllEntitiesOfType($et, $dateFilters));
                    }
                } else {
                    // Si hay filtro por status, excluir materiales que no tienen versionado
                    if ($status) {
                        $results = collect()
                            ->merge($this->getAllEntitiesOfType('diplomas', $dateFilters))
                            ->merge($this->getAllEntitiesOfType('courses', $dateFilters))
                            ->merge($this->getAllEntitiesOfType('modules', $dateFilters));
                    } else {
                        $results = collect()
                            ->merge($this->getAllEntitiesOfType('diplomas', $dateFilters))
                            ->merge($this->getAllEntitiesOfType('courses', $dateFilters))
                            ->merge($this->getAllEntitiesOfType('modules', $dateFilters))
                            ->merge($this->getAllEntitiesOfType('materials', $dateFilters));
                    }
                }
            } else {
                // Búsqueda por texto
                if (!empty($entityTypes)) {
                    $results = collect();
                    foreach ($entityTypes as $et) {
                        $results = $results->merge($this->searchSingleEntity($et, $normalizedQuery, $dateFilters));
                    }
                } else {
                    // Si hay filtro por status, excluir materiales que no tienen versionado
                    if ($status) {
                        $results = collect()
                            ->merge($this->searchSingleEntity('diplomas', $normalizedQuery, $dateFilters))
                            ->merge($this->searchSingleEntity('courses', $normalizedQuery, $dateFilters))
                            ->merge($this->searchSingleEntity('modules', $normalizedQuery, $dateFilters));
                    } else {
                        // Buscar en todas las entidades
                        $results = collect()
                            ->merge($this->searchSingleEntity('diplomas', $normalizedQuery, $dateFilters))
                            ->merge($this->searchSingleEntity('courses', $normalizedQuery, $dateFilters))
                            ->merge($this->searchSingleEntity('modules', $normalizedQuery, $dateFilters))
                            ->merge($this->searchSingleEntity('materials', $normalizedQuery, $dateFilters));
                    }
                }
            }
            
            // Aplicar filtro por status si fue solicitado (solo para entidades versionadas)
            if ($status) {
                try {
                    $versionService = app(\App\Services\VersionService::class);

                    $results = $results->filter(function ($item) use ($versionService, $status) {
                        $type = $item['type'] ?? null; // singular: diploma, course, module, material
                        if (!$type) return false;

                        // Los materiales no tienen sistema de versiones, excluirlos cuando se filtra por status
                        if ($type === 'material') {
                            return false;
                        }

                        // Para entidades versionadas (diploma, course, module)
                        try {
                            $allowedIds = $versionService->getByStatus($type, $status);
                        } catch (\InvalidArgumentException $e) {
                            // Si el tipo no está soportado por VersionService, excluir
                            return false;
                        }

                        // Si no hay entidades permitidas para el tipo y status pedido, excluir
                        if (empty($allowedIds)) return false;

                        return in_array($item['id'], $allowedIds, true);
                    })->values();
                } catch (\Exception $e) {
                    // Si cualquier error ocurre al filtrar por versiones, ignorarlo y seguir sin filtro
                }
            }

            // Aplicar filtros adicionales (academic_area_id, topic_id, author_id)
            if ($academicAreaId || $topicId || $authorId) {
                $results = $results->filter(function ($item) use ($academicAreaId, $topicId, $authorId) {
                    $type = $item['type'] ?? null;
                    $id = $item['id'] ?? null;
                    
                    if (!$type || !$id) return false;

                    // Los materiales no tienen relaciones con academic areas o topics
                    if ($type === 'material') {
                        return !$academicAreaId && !$topicId; // Solo pasan si no se pide filtro por area/topic
                    }

                    try {
                        // Obtener el modelo Eloquent para verificar relaciones
                        $modelClass = $this->getModelClass($type . 's'); // convertir a plural
                        if (!$modelClass) return false;

                        $model = $modelClass::with(['academicAreas', 'topic', 'authors'])->find($id);
                        if (!$model) return false;

                        // Filtrar por academic_area_id
                        if ($academicAreaId) {
                            $hasArea = $model->academicAreas && $model->academicAreas->contains('id', $academicAreaId);
                            if (!$hasArea) return false;
                        }

                        // Filtrar por topic_id (modules puede tener múltiples topics)
                        if ($topicId) {
                            if ($type === 'module') {
                                $hasTopic = $model->topics && $model->topics->contains('id', $topicId);
                            } else {
                                $hasTopic = $model->topic && $model->topic->id == $topicId;
                            }
                            if (!$hasTopic) return false;
                        }

                        // Filtrar por author_id (si se implementa en el futuro)
                        if ($authorId) {
                            $hasAuthor = $model->authors && $model->authors->contains('id', $authorId);
                            if (!$hasAuthor) return false;
                        }

                        return true;
                    } catch (\Exception $e) {
                        \Log::warning("Error filtering by relations for {$type} {$id}: " . $e->getMessage());
                        return false;
                    }
                })->values();
            }
            
            // Ordenar por ranking de PostgreSQL + criterios adicionales
            $sortedResults = $this->applySorting($results, $sortBy, $entityType);
            
            // Paginación manual
            $total = $sortedResults->count();
            $offset = ($page - 1) * $perPage;
            $paginatedResults = $sortedResults->slice($offset, $perPage)->values();
            
            $result = [
                'success' => true,
                'query' => $query,
                'normalized_query' => $normalizedQuery,
                'entity_type' => $entityType,
                'results' => $paginatedResults,
                'pagination' => $this->buildPagination($total, $page, $perPage),
                'summary' => $this->buildSummary($sortedResults),
                'performance' => [
                    'total_found' => $total,
                    'search_type' => 'tsvector_fulltext'
                ]
            ];
            
            // Cache por 5 minutos
            if ($useCache) {
                Cache::put($cacheKey, $result, 300);
                $this->rememberCacheKey('search_cache_keys', $cacheKey);
            }
            
            return $result;
            
        } catch (\Exception $e) {
            // Fallback a búsqueda LIKE en caso de error
            return $this->fallbackSearch($query, $options);
        }
    }
    
    /**
     * Búsqueda rápida para autocomplete
     */
    public function quickSearch(string $query, int $limit = 8, array $options = []): array {
        $normalizedQuery = $this->normalizeQuery($query);
        $cacheKey = "quick_search:" . md5($query . $limit . ($options['status'] ?? ''));
        $status = $options['status'] ?? null;
    
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }
        
        try {
            // Solo buscar en títulos para velocidad
            $results = collect();
            
            // Usar tsvector pero solo con peso A (títulos) si está disponible
            $tables = ['diplomas', 'courses', 'modules', 'materials'];
            
            foreach ($tables as $table) {
                try {
                    $hasSearchDocument = DB::getSchemaBuilder()->hasColumn($table, 'search_document');
                    
                    $queryWithoutAccents = $this->removeAccents($query);
                    
                    if ($hasSearchDocument && DB::getDriverName() === 'pgsql') {
                        // Usar PostgreSQL full-text search con soporte para acentos
                        $entityResults = DB::table($table)
                            ->select('id', 'title', 'created_at', DB::raw("'$table' as entity_type"))
                            ->where(function($q) use ($query, $queryWithoutAccents) {
                                $q->whereRaw("search_document @@ plainto_tsquery('simple', ?)", [$queryWithoutAccents])
                                ->orWhere('title', 'ILIKE', "%{$query}%")
                                ->orWhere('title', 'ILIKE', "%{$queryWithoutAccents}%");
                            })
                            ->orderByRaw("ts_rank(search_document, plainto_tsquery('simple', ?)) DESC", [$queryWithoutAccents])
                            ->limit($limit)
                            ->get();
                    } else {
                        // Fallback a LIKE simple
                        if (DB::getDriverName() === 'pgsql') {
                            $entityResults = DB::table($table)
                                ->select('id', 'title', 'created_at', DB::raw("'$table' as entity_type"))
                                ->where(function($q) use ($query, $queryWithoutAccents) {
                                    $q->where('title', 'ILIKE', "%{$query}%");
                                    if ($query !== $queryWithoutAccents) {
                                        $q->orWhere('title', 'ILIKE', "%{$queryWithoutAccents}%");
                                    }
                                })
                                ->limit($limit)
                                ->get();
                        } else {
                            $lowerQuery = strtolower($query);
                            $lowerQueryWithoutAccents = strtolower($queryWithoutAccents);
                            
                            $entityResults = DB::table($table)
                                ->select('id', 'title', 'created_at', DB::raw("'$table' as entity_type"))
                                ->where(function($q) use ($lowerQuery, $lowerQueryWithoutAccents) {
                                    $q->whereRaw('LOWER(title) LIKE ?', ["%{$lowerQuery}%"]);
                                    if ($lowerQuery !== $lowerQueryWithoutAccents) {
                                        $q->orWhereRaw('LOWER(title) LIKE ?', ["%{$lowerQueryWithoutAccents}%"]);
                                    }
                                })
                                ->limit($limit)
                                ->get();
                        }
                    }
                    
                    $mapped = collect($entityResults)->map(function($item) use ($table) {
                        return [
                            'id' => $item->id,
                            'title' => $item->title,
                            'type' => rtrim($table, 's'), // Remove 's' from plural
                            'type_label' => $this->getTypeLabel(rtrim($table, 's')),
                            'url' => "/" . $table . "/{$item->id}",
                            'created_at' => $item->created_at
                        ];
                    });
                    
                    $results = $results->merge($mapped);
                } catch (\Exception $tableError) {
                    // Skip this table if there's an error
                    continue;
                }
            }
    
            // Ordenar resultados por relevancia del título
            $sortedResults = $results->sortBy([
                function($item) use ($query) {
                    if (strcasecmp($item['title'], $query) === 0) return 0;
                    if (stripos($item['title'], $query) === 0) return 1;
                    return 2;
                }
            ])->values();
    
            // Aplicar filtro por status si fue solicitado (solo para entidades versionadas)
            if ($status) {
                try {
                    $versionService = app(\App\Services\VersionService::class);
    
                    $sortedResults = $sortedResults->filter(function ($item) use ($versionService, $status) {
                        $type = $item['type'] ?? null;
                        if (!$type) return false;
    
                        // Los materiales no tienen sistema de versiones, excluirlos cuando se filtra por status
                        if ($type === 'material') {
                            return false;
                        }
    
                        // Para entidades versionadas (diploma, course, module)
                        try {
                            // Usar getByStatus en lugar de getEntitiesByStatus
                            $allowedIds = $versionService->getByStatus($type, $status);
                        } catch (\InvalidArgumentException $e) {
                            // Si el tipo no está soportado por VersionService, excluir
                            return false;
                        }
    
                        // Si no hay entidades permitidas para el tipo y status pedido, excluir
                        if (empty($allowedIds)) return false;
    
                        return in_array($item['id'], $allowedIds, true);
                    })->values();
                } catch (\Exception $e) {
                    // Si cualquier error ocurre al filtrar por versiones, ignorarlo y seguir sin filtro
                }
            }
            
            // Tomar solo el límite solicitado después de filtrar
            $finalResults = $sortedResults->take($limit)->values();
            
            $result = [
                'success' => true,
                'query' => $query,
                'total' => $finalResults->count(),
                'results' => $finalResults,
                'search_type' => 'adaptive_quick'
            ];
            
            Cache::put($cacheKey, $result, 60); // 1 minuto de cache
            $this->rememberCacheKey('quick_search_cache_keys', $cacheKey);
            return $result;
            
        } catch (\Exception $e) {
            // Fallback simple
            return $this->fallbackQuickSearch($query, $limit);
        }
    }
    
    /**
     * Buscar en una sola entidad usando tsvector
     */
    // Exponer una forma simple de buscar por entidad desde otros servicios
    public function searchEntity(string $entityType, string $query, array $options = []): \Illuminate\Support\Collection {
        $normalized = $this->normalizeQuery($query);
        // delegar a searchSingleEntity y mapear
        return $this->searchSingleEntity($entityType, $normalized);
    }
    
    /**
     * Formatear resultado de búsqueda
     */
    private function formatSearchResult($item, string $entityType): array
    {
        $singularType = rtrim($entityType, 's');
        
        // Convert to object if array
        if (is_array($item)) {
            $item = (object) $item;
        }
        
        $result = [
            'id' => $item->id ?? 0,
            'type' => $singularType,
            'title' => $item->title ?? 'No title',
            'description' => isset($item->description) && $item->description ? \Str::limit($item->description, 150) : null,
            'created_at' => $item->created_at ?? now()->toDateTimeString(),
            'rank' => $item->rank ?? 0,
            'title_priority' => 0
        ];
        
        // Campos específicos por tipo
        switch ($singularType) {
            case 'diploma':
            case 'course':
                $result['duration'] = $item->duration ?? null;
                $result['foto'] = $item->foto ?? null;
                break;
            case 'module':
                $result['foto'] = $item->foto ?? null;
                break;
            case 'material':
                $result['format'] = $item->format ?? null;
                $result['url_resource'] = $item->url ?? null;
                break;
        }
        
        return $result;
    }

    /**
     * Buscar en una sola entidad usando tsvector (wrapper)
     * Devuelve colección de arrays ya formateados
     */
    private function searchSingleEntity(string $entityType, string $query, array $dateFilters = []): \Illuminate\Support\Collection
    {
        $table = $entityType;
        $modelClass = $this->getModelClass($entityType);

        if (!$modelClass) {
            return collect();
        }

        try {
            // Verificar si existen las características de PostgreSQL full-text search
            $hasSearchDocument = DB::getSchemaBuilder()->hasColumn($table, 'search_document');
            
            if ($hasSearchDocument && DB::getDriverName() === 'pgsql') {
                // Intentar usar PostgreSQL full-text search con soporte para acentos
                $normalizedQuery = $this->removeAccents($query);
                
                // Usar la consulta normalizada para tsvector Y búsqueda ILIKE para cobertura completa
                $dbQuery = DB::table($table)
                    ->selectRaw("*, ts_rank(search_document, plainto_tsquery('simple', ?)) as rank", [$normalizedQuery])
                    ->where(function($q) use ($query, $normalizedQuery) {
                        // Búsqueda tsvector con consulta normalizada (para encontrar contenido con acentos)
                        $q->whereRaw("search_document @@ plainto_tsquery('simple', ?)", [$normalizedQuery]);
                        
                        // Búsqueda ILIKE con consulta original (para encontrar coincidencias exactas)
                        $q->orWhere('title', 'ILIKE', "%{$query}%")
                          ->orWhere('description', 'ILIKE', "%{$query}%");
                          
                        // Búsqueda ILIKE con consulta normalizada (para encontrar contenido sin acentos cuando se busca con acentos)
                        if ($query !== $normalizedQuery) {
                            $q->orWhere('title', 'ILIKE', "%{$normalizedQuery}%")
                              ->orWhere('description', 'ILIKE', "%{$normalizedQuery}%");
                        }
                    });
                
                // Aplicar filtros de fecha según el tipo de entidad
                $this->applyDateFilters($dbQuery, $entityType, $dateFilters);
                
                $rows = $dbQuery->orderByRaw("ts_rank(search_document, plainto_tsquery('simple', ?)) DESC", [$normalizedQuery])
                    ->limit(1000)
                    ->get();

                return collect($rows)->map(function($row) use ($entityType) {
                    // mapear stdClass a array uniforme
                    $arr = (array) $row;
                    $formatted = $this->formatSearchResult((object)$arr, $entityType);
                    // permitir datos extra
                    $formatted['extra'] = [];
                    return $formatted;
                });
            } else {
                // Fallback a búsqueda simple si no hay columna search_document
                return $this->fallbackSingleEntity($entityType, $query, $dateFilters);
            }
        } catch (\Exception $e) {
            // Si hay cualquier error, usar fallback
            return $this->fallbackSingleEntity($entityType, $query, $dateFilters);
        }
    }
    
    /**
     * Normalizar query para búsqueda
     */
    private function normalizeQuery(string $query): string {
        // Limpiar caracteres especiales que pueden afectar tsquery
        $normalized = trim($query);
        $normalized = preg_replace('/[^\w\sñáéíóúü]/ui', ' ', $normalized);
        $normalized = preg_replace('/\s+/', ' ', $normalized);
        
        return $normalized;
    }

    /**
     * Normalizar texto removiendo acentos para búsqueda más flexible
     */
    private function removeAccents(string $text): string {
        $replacements = [
            'á' => 'a', 'à' => 'a', 'ä' => 'a', 'â' => 'a', 'ā' => 'a', 'ã' => 'a',
            'é' => 'e', 'è' => 'e', 'ë' => 'e', 'ê' => 'e', 'ē' => 'e',
            'í' => 'i', 'ì' => 'i', 'ï' => 'i', 'î' => 'i', 'ī' => 'i',
            'ó' => 'o', 'ò' => 'o', 'ö' => 'o', 'ô' => 'o', 'ō' => 'o', 'õ' => 'o',
            'ú' => 'u', 'ù' => 'u', 'ü' => 'u', 'û' => 'u', 'ū' => 'u',
            'ñ' => 'n', 'ç' => 'c',
            'Á' => 'A', 'À' => 'A', 'Ä' => 'A', 'Â' => 'A', 'Ā' => 'A', 'Ã' => 'A',
            'É' => 'E', 'È' => 'E', 'Ë' => 'E', 'Ê' => 'E', 'Ē' => 'E',
            'Í' => 'I', 'Ì' => 'I', 'Ï' => 'I', 'Î' => 'I', 'Ī' => 'I',
            'Ó' => 'O', 'Ò' => 'O', 'Ö' => 'O', 'Ô' => 'O', 'Ō' => 'O', 'Õ' => 'O',
            'Ú' => 'U', 'Ù' => 'U', 'Ü' => 'U', 'Û' => 'U', 'Ū' => 'U',
            'Ñ' => 'N', 'Ç' => 'C'
        ];
        
        return strtr($text, $replacements);
    }
    
    /**
     * Calcular prioridad del título para ordenamiento
     */
    private function getTitlePriority(string $title, string $query): int
    {
        if (strcasecmp($title, $query) === 0) return 0; // Exacto
        if (stripos($title, $query) === 0) return 1; // Comienza con
        if (stripos($title, $query) !== false) return 2; // Contiene
        return 3; // Otros
    }
    
    /**
     * Obtener clase del modelo
     */
    private function getModelClass(string $entityType): ?string
    {
        $models = [
            'diplomas' => Diploma::class,
            'courses' => Course::class,
            'modules' => Module::class,
            'materials' => Material::class,
        ];
        // Accept both plural and singular forms. If a singular form is passed (e.g. 'diploma'),
        // try converting to plural by appending 's'.
        if (isset($models[$entityType])) {
            return $models[$entityType];
        }

        $plural = rtrim($entityType, 's') . 's';
        if (isset($models[$plural])) {
            return $models[$plural];
        }

        return null;
    }
    
    /**
     * Obtener etiqueta del tipo
     */
    private function getTypeLabel(string $type): string
    {
        $labels = [
            'diploma' => 'Diploma',
            'course' => 'Curso',
            'module' => 'Módulo',
            'material' => 'Material',
        ];
        
        return $labels[$type] ?? ucfirst($type);
    }
    
    /**
     * Construir información de paginación
     */
    private function buildPagination(int $total, int $page, int $perPage): array
    {
        $lastPage = ceil($total / $perPage);
        $offset = ($page - 1) * $perPage;
        
        return [
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'last_page' => $lastPage,
            'from' => $total > 0 ? $offset + 1 : 0,
            'to' => min($offset + $perPage, $total),
            'has_next_page' => $page < $lastPage,
            'has_prev_page' => $page > 1,
        ];
    }
    
    /**
     * Construir resumen de resultados
     */
    private function buildSummary(\Illuminate\Support\Collection $results): array
    {
        return [
            'diplomas_count' => $results->where('type', 'diploma')->count(),
            'courses_count' => $results->where('type', 'course')->count(),
            'modules_count' => $results->where('type', 'module')->count(),
            'materials_count' => $results->where('type', 'material')->count(),
        ];
    }


        /**
     * Aplicar ordenamiento según el parámetro sort_by
     */
    private function applySorting(\Illuminate\Support\Collection $results, string $sortBy, ?string $entityType): \Illuminate\Support\Collection {
        switch ($sortBy) {
            case 'recent':
                // Ordenar por fecha de creación descendente (más recientes primero)
                return $results->sortByDesc('created_at')->values();
                
            case 'shortest':
                // Ordenar por duración ascendente (más cortos primero)
                // Solo aplica para diplomas y cursos
                // Detectar si entity_type contiene diplomas o courses (puede ser string separado por comas)
                $supportsDuration = !$entityType 
                    || str_contains($entityType, 'diplomas') 
                    || str_contains($entityType, 'courses');
                
                if ($supportsDuration) {
                    return $results->sortBy(function($item) {
                        // Si no tiene duration, ponerlo al final
                        if (!isset($item['duration']) || empty($item['duration'])) {
                            return PHP_INT_MAX;
                        }
                        // Convertir duración a minutos para ordenar
                        return $this->durationToMinutes($item['duration']);
                    })->values();
                }
                // Si no es diploma o curso, ordenar por ranking por defecto
                return $results->sortBy([
                    ['rank', 'desc'],
                    ['title_priority', 'asc'],
                    ['created_at', 'desc']
                ])->values();
                
            case 'longest':
                // Ordenar por duración descendente (más largos primero)
                // Solo aplica para diplomas y cursos
                // Detectar si entity_type contiene diplomas o courses (puede ser string separado por comas)
                $supportsDuration = !$entityType 
                    || str_contains($entityType, 'diplomas') 
                    || str_contains($entityType, 'courses');
                
                if ($supportsDuration) {
                    return $results->sortByDesc(function($item) {
                        // Si no tiene duration, ponerlo al principio
                        if (!isset($item['duration']) || empty($item['duration'])) {
                            return 0;
                        }
                        // Convertir duración a minutos para ordenar
                        return $this->durationToMinutes($item['duration']);
                    })->values();
                }
                // Si no es diploma o curso, ordenar por ranking por defecto
                return $results->sortBy([
                    ['rank', 'desc'],
                    ['title_priority', 'asc'],
                    ['created_at', 'desc']
                ])->values();
                
            case 'all':
            default:
                // Ordenar por ranking de PostgreSQL + criterios adicionales
                return $results->sortBy([
                    ['rank', 'desc'], // Ranking de PostgreSQL primero
                    ['title_priority', 'asc'], // Prioridad por título
                    ['created_at', 'desc'] // Más recientes
                ])->values();
        }
    }

    /**
     * Convertir duración de string a minutos para ordenamiento
     * Ejemplos: "6 meses" -> 4320, "3 meses" -> 2160, "7 meses" -> 5040
     */
    private function durationToMinutes(string $duration): int {
        // Extraer número y unidad
        if (preg_match('/(\d+)\s*(mes|meses|month|months|día|días|day|days|semana|semanas|week|weeks|hora|horas|hour|hours)/i', $duration, $matches)) {
            $number = (int)$matches[1];
            $unit = strtolower($matches[2]);
            
            // Convertir a minutos
            if (preg_match('/^(mes|meses|month|months)$/i', $unit)) {
                return $number * 30 * 24 * 60; // Meses a minutos (30 días)
            } elseif (preg_match('/^(semana|semanas|week|weeks)$/i', $unit)) {
                return $number * 7 * 24 * 60; // Semanas a minutos
            } elseif (preg_match('/^(día|días|day|days)$/i', $unit)) {
                return $number * 24 * 60; // Días a minutos
            } elseif (preg_match('/^(hora|horas|hour|hours)$/i', $unit)) {
                return $number * 60; // Horas a minutos
            }
        }
        
        // Si no se puede parsear, retornar 0 (aparecerá primero en shortest, último en longest)
        return 0;
    }

    
    /**
     * Búsqueda de respaldo usando LIKE
     */
    private function fallbackSearch(string $query, array $options): array
    {
        $entityType = $options['entity_type'] ?? null;
        $status = $options['status'] ?? null;
        $page = max(1, $options['page'] ?? 1);
        $perPage = min(50, max(5, $options['per_page'] ?? 15));
        
        $results = collect();
        
        if ($entityType) {
            $results = $this->fallbackSingleEntity($entityType, $query);
        } else {
            $results = collect()
                ->merge($this->fallbackSingleEntity('diplomas', $query))
                ->merge($this->fallbackSingleEntity('courses', $query))
                ->merge($this->fallbackSingleEntity('modules', $query))
                ->merge($this->fallbackSingleEntity('materials', $query));
        }

        // Aplicar filtro por status si fue pedido
        if ($status) {
            try {
                $versionService = app(\App\Services\VersionService::class);
                $results = $results->filter(function ($item) use ($versionService, $status) {
                    $type = $item['type'] ?? null;
                    if (!$type) return false;

                    try {
                        $allowedIds = $versionService->getEntitiesByStatus($type, $status);
                    } catch (\InvalidArgumentException $e) {
                        return true;
                    }

                    if (empty($allowedIds)) return false;
                    return in_array($item['id'], $allowedIds, true);
                })->values();
            } catch (\Exception $e) {
                // ignore
            }
        }
        
        $total = $results->count();
        $offset = ($page - 1) * $perPage;
        $paginatedResults = $results->slice($offset, $perPage)->values();
        
        return [
            'success' => true,
            'query' => $query,
            'entity_type' => $entityType,
            'results' => $paginatedResults,
            'pagination' => $this->buildPagination($total, $page, $perPage),
            'summary' => $this->buildSummary($results),
            'performance' => [
                'total_found' => $total,
                'search_type' => 'like_fallback'
            ]
        ];
    }
    
    /**
     * Búsqueda de respaldo para una entidad
     */
    private function fallbackSingleEntity(string $entityType, string $query, array $dateFilters = []): \Illuminate\Support\Collection
    {
        $model = $this->getModelClass($entityType);
        if (!$model) return collect();
        
        $driver = DB::getDriverName();
        $queryWithoutAccents = $this->removeAccents($query);
        
        $dbQuery = $model::where(function($q) use ($query, $queryWithoutAccents, $driver) {
            if ($driver === 'pgsql') {
                $q->where('title', 'ILIKE', "%{$query}%")
                  ->orWhere('description', 'ILIKE', "%{$query}%");
                
                // También buscar sin acentos si es diferente
                if ($query !== $queryWithoutAccents) {
                    $q->orWhere('title', 'ILIKE', "%{$queryWithoutAccents}%")
                      ->orWhere('description', 'ILIKE', "%{$queryWithoutAccents}%");
                }
            } else {
                // For SQLite, MySQL, etc.
                $lowerQuery = strtolower($query);
                $lowerQueryWithoutAccents = strtolower($queryWithoutAccents);
                
                $q->whereRaw('LOWER(title) LIKE ?', ["%{$lowerQuery}%"])
                  ->orWhereRaw('LOWER(description) LIKE ?', ["%{$lowerQuery}%"]);
                
                if ($lowerQuery !== $lowerQueryWithoutAccents) {
                    $q->orWhereRaw('LOWER(title) LIKE ?', ["%{$lowerQueryWithoutAccents}%"])
                      ->orWhereRaw('LOWER(description) LIKE ?', ["%{$lowerQueryWithoutAccents}%"]);
                }
            }
        });
        
        // Aplicar filtros de fecha
        if (!empty($dateFilters)) {
            $startDate = $dateFilters['start_date'] ?? null;
            $endDate = $dateFilters['end_date'] ?? null;
            
            // Determinar qué campo de fecha usar según el tipo de entidad
            $dateField = 'created_at'; // Por defecto
            if (in_array($entityType, ['diplomas', 'courses'])) {
                $dateField = 'start_date';
            }
            
            // Importante: Excluir valores NULL cuando se filtra por fecha
            $dbQuery->whereNotNull($dateField);
            
            if ($startDate && $endDate) {
                // Usar whereDate para comparar solo las fechas (sin hora)
                $dbQuery->whereDate($dateField, '>=', $startDate)
                        ->whereDate($dateField, '<=', $endDate);
            } elseif ($startDate) {
                $dbQuery->whereDate($dateField, '>=', $startDate);
            } elseif ($endDate) {
                $dbQuery->whereDate($dateField, '<=', $endDate);
            }
        }
        
        return $dbQuery->orderBy('created_at', 'desc')
            ->get()
            ->map(function($item) use ($entityType) {
                return $this->formatSearchResult($item, $entityType);
            });
    }
    
    /**
     * Búsqueda rápida de respaldo
     */
    private function fallbackQuickSearch(string $query, int $limit): array
    {
        $results = collect();
        $models = [
            'diplomas' => Diploma::class,
            'courses' => Course::class,
            'modules' => Module::class,
            'materials' => Material::class,
        ];
        
        $driver = DB::getDriverName();
        
        $queryWithoutAccents = $this->removeAccents($query);
        
        foreach ($models as $table => $model) {
            try {
                if ($driver === 'pgsql') {
                    $entityResults = $model::where(function($q) use ($query, $queryWithoutAccents) {
                        $q->where('title', 'ILIKE', "%{$query}%");
                        if ($query !== $queryWithoutAccents) {
                            $q->orWhere('title', 'ILIKE', "%{$queryWithoutAccents}%");
                        }
                    })
                    ->select('id', 'title', 'created_at')
                    ->limit($limit)
                    ->get();
                } else {
                    $lowerQuery = strtolower($query);
                    $lowerQueryWithoutAccents = strtolower($queryWithoutAccents);
                    
                    $entityResults = $model::where(function($q) use ($lowerQuery, $lowerQueryWithoutAccents) {
                        $q->whereRaw('LOWER(title) LIKE ?', ["%{$lowerQuery}%"]);
                        if ($lowerQuery !== $lowerQueryWithoutAccents) {
                            $q->orWhereRaw('LOWER(title) LIKE ?', ["%{$lowerQueryWithoutAccents}%"]);
                        }
                    })
                    ->select('id', 'title', 'created_at')
                    ->limit($limit)
                    ->get();
                }
                
                $mapped = $entityResults->map(function($item) use ($table) {
                    return [
                        'id' => $item->id,
                        'title' => $item->title,
                        'type' => rtrim($table, 's'),
                        'type_label' => $this->getTypeLabel(rtrim($table, 's')),
                        'url' => "/{$table}/{$item->id}",
                        'created_at' => $item->created_at
                    ];
                });
                
                $results = $results->merge($mapped);
            } catch (\Exception $e) {
                // Skip this model if there's an error
                continue;
            }
        }
        
        return [
            'success' => true,
            'query' => $query,
            'total' => $results->count(),
            'results' => $results->take($limit)->values(),
            'search_type' => 'like_fallback'
        ];
    }

    /**
     * Aplicar filtros de fecha según el tipo de entidad
     * Para diplomas y cursos: usar start_date (fecha de inicio del curso/diploma)
     * Para módulos y materiales: usar created_at (fecha de creación)
     */
    private function applyDateFilters($query, string $entityType, array $dateFilters): void
    {
        if (empty($dateFilters)) {
            return;
        }
        
        $startDate = $dateFilters['start_date'] ?? null;
        $endDate = $dateFilters['end_date'] ?? null;
        
        if (!$startDate && !$endDate) {
            return;
        }
        
        // Determinar qué campo de fecha usar según el tipo de entidad
        $dateField = 'created_at'; // Por defecto para módulos y materiales
        if (in_array($entityType, ['diplomas', 'courses'])) {
            // Diplomas y cursos tienen start_date (fecha de inicio del curso/diploma)
            $dateField = 'start_date';
        }
        // Módulos y materiales usan created_at (fecha de creación)
        
        // Verificar que el campo exista en la tabla antes de aplicar el filtro
        try {
            $table = $entityType;
            $hasColumn = DB::getSchemaBuilder()->hasColumn($table, $dateField);
            
            if (!$hasColumn) {
                // Si el campo no existe, usar created_at como fallback
                $dateField = 'created_at';
            }
            
            // Log para debugging (remover en producción)
            \Log::info("Applying date filters", [
                'entityType' => $entityType,
                'table' => $table,
                'dateField' => $dateField,
                'hasColumn' => $hasColumn,
                'startDate' => $startDate,
                'endDate' => $endDate
            ]);
            
            // Aplicar filtros de fecha
            // Importante: Excluir valores NULL cuando se filtra por fecha
            $query->whereNotNull($dateField);
            
            if ($startDate && $endDate) {
                // Rango completo: elementos que inician entre start_date y end_date
                // Usar whereDate para comparar solo las fechas (sin hora)
                $query->whereDate($dateField, '>=', $startDate)
                      ->whereDate($dateField, '<=', $endDate);
            } elseif ($startDate) {
                // Solo fecha de inicio: elementos que inician desde start_date en adelante
                $query->whereDate($dateField, '>=', $startDate);
            } elseif ($endDate) {
                // Solo fecha de fin: elementos que inician hasta end_date
                $query->whereDate($dateField, '<=', $endDate);
            }
        } catch (\Exception $e) {
            // Si hay algún error, registrar y continuar sin filtrar por fecha
            \Log::warning("Error applying date filters for {$entityType}: " . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
    
    /**
     * Obtener todas las entidades de un tipo específico (para filtros sin búsqueda de texto)
     */
    private function getAllEntitiesOfType(string $entityType, array $dateFilters = []): \Illuminate\Support\Collection
    {
        $table = $entityType;
        $modelClass = $this->getModelClass($entityType);

        if (!$modelClass) {
            return collect();
        }

        try {
            $query = DB::table($table)
                ->selectRaw("*, 0 as rank"); // Sin ranking ya que no hay búsqueda de texto
            
            // Aplicar filtros de fecha según el tipo de entidad
            $this->applyDateFilters($query, $entityType, $dateFilters);
            
            $rows = $query->orderBy('created_at', 'desc')
                ->limit(1000)
                ->get();

            $result = collect($rows)->map(function($row) use ($entityType) {
                return $this->formatSearchResult($row, $entityType);
            });

            return $result;

        } catch (\Exception $e) {
            \Log::warning("Error getting all entities of type {$entityType}: " . $e->getMessage());
            return collect();
        }
    }

    /**
     * Invalidar todo el caché de búsquedas
     * Debe llamarse cuando se crea, actualiza o elimina cualquier entidad
     */
    public function clearSearchCache(): void
    {
        try {
            $this->forgetStoredKeys('search_cache_keys');
            $this->forgetStoredKeys('quick_search_cache_keys');
            \Log::info('Search cache cleared successfully');
        } catch (\Throwable $e) {
            \Log::warning('Failed to clear search cache: ' . $e->getMessage());
        }
    }

    private function rememberCacheKey(string $bucket, string $key): void
    {
        try {
            $keys = Cache::get($bucket, []);
            if (!in_array($key, $keys, true)) {
                $keys[] = $key;
                Cache::forever($bucket, $keys);
            }
        } catch (\Throwable $e) {
            // No romper flujo si falla persistencia de claves
        }
    }

    private function forgetStoredKeys(string $bucket): void
    {
        $keys = Cache::pull($bucket, []);
        foreach (array_unique($keys) as $key) {
            Cache::forget($key);
        }
    }
}