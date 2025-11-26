<?php

namespace App\Services\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * PaginableServiceInterface
 * 
 * Para servicios que implementan paginación, búsqueda y filtros personalizados.
 * Cada servicio implementa su propia lógica de búsqueda/filtros según sus necesidades.
 * 
 * Implementado por: ModuleService, CourseService, DiplomaService, MaterialService
 */
interface PaginableServiceInterface {
    
    /**
     * Obtener listado paginado con búsqueda, ordenamiento y filtros
     * Cada servicio implementa sus propios campos de búsqueda y filtros
     */
    public function paginated(
        int $perPage = 15,
        ?string $search = null,
        string $sortBy = 'created_at',
        string $sortDirection = 'desc',
        array $filters = []
    ): LengthAwarePaginator;

    /**
     * Búsqueda avanzada delegada a AdvancedSearchService
     */
    public function search(string $query, string $type = 'combined', array $options = []): \Illuminate\Support\Collection;
}