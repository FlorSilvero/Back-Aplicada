<?php

namespace App\Services;

use App\Services\AdvancedSearchService;

/**
 * SearchService - Wrapper para compatibilidad con implementación anterior
 * @deprecated Use AdvancedSearchService directly
 */
class SearchService
{
    protected $advancedSearchService;

    public function __construct(AdvancedSearchService $advancedSearchService)
    {
        $this->advancedSearchService = $advancedSearchService;
    }

    /**
     * Búsqueda global - delega al nuevo servicio
     * @deprecated Use AdvancedSearchService::globalSearch()
     */
    public function globalSearch(string $query, ?string $entityType = null, array $options = []) {
    
        $options = array_merge(['entity_type' => $entityType, 'page' => 1, 'per_page' => 50], $options);

        return $this->advancedSearchService->globalSearch($query, $options);
    }

}