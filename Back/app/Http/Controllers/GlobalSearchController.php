<?php

namespace App\Http\Controllers;

use App\Services\AdvancedSearchService;
use App\Services\DiplomaService;
use App\Services\CourseService;
use App\Services\ModuleService;
use App\Services\MaterialService;
use Illuminate\Http\Request;
use \App\Http\Requests\SearchRequest;

/**
 * @tags Search
 */
class GlobalSearchController extends Controller {
    protected $diplomaService;
    protected $courseService;
    protected $moduleService;
    protected $materialService;

    public function __construct(
        DiplomaService $diplomaService,
        CourseService $courseService,
        ModuleService $moduleService,
        MaterialService $materialService
    ) {
        $this->diplomaService = $diplomaService;
        $this->courseService = $courseService;
        $this->moduleService = $moduleService;
        $this->materialService = $materialService;
    }

    /**
     * Global search across all entities
     * 
     * Performs a comprehensive search across diplomas, courses, modules, and materials.
     * Supports advanced filtering by entity type, status, academic areas, topics, authors, and dates.
     * Non-admin users only see published content.
     * 
     * @tags Search
     * @return \Illuminate\Http\JsonResponse
     */
    public function search(SearchRequest $request){
        $query = $request->input('query') ?? '';
        $entityTypeRaw = $request->input('entity_type');
        // Allow comma-separated entity_type values (e.g. "diplomas,courses,modules")
        $entityTypes = null;
        if ($entityTypeRaw && is_string($entityTypeRaw)) {
            if (strpos($entityTypeRaw, ',') !== false) {
                $entityTypes = array_values(array_filter(array_map('trim', explode(',', $entityTypeRaw))));
            } else {
                $entityTypes = [trim($entityTypeRaw)];
            }
        }
        $searchType = $request->input('search_type', 'combined');
        $page = $request->input('page', 1);
        $perPage = $request->input('per_page', 15);

        // Si no hay query, usar un espacio para permitir búsquedas solo por filtros
        if (empty(trim($query))) {
            $query = ' ';
        }

        // Llamar al servicio centralizado
        $advanced = app(AdvancedSearchService::class);

        $options = [
            'entity_type' => $entityTypeRaw,
            'entity_types' => $entityTypes,
            'search_type' => $searchType,
            'page' => $page,
            'per_page' => $perPage,
            'cache' => true,
            'status' => $request->input('status'),
            'academic_area_id' => $request->input('academic_area_id'),
            'topic_id' => $request->input('topic_id'),
            'author_id' => $request->input('author_id'),
            'sort_by' => $request->input('sort_by', 'all'),
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
        ];

        // AÑADIR: Aplicar restricción de status según rol del usuario
        $options = $this->applyStatusRestrictionByRole($options, $request);

        $result = $advanced->globalSearch($query, $options);

        // $result contiene keys: success, results (Collection), pagination, summary
        // Convert resource collection to array explicitly to avoid json encoding issues
        $resultsResourceArray = \App\Http\Resources\SearchResultResource::collection(collect($result['results']))->toArray($request);

        return response()->json([
            'success' => $result['success'] ?? true,
            'query' => $result['query'] ?? $query,
            'entity_type' => $result['entity_type'] ?? $entityTypeRaw,
            'results' => $resultsResourceArray,
            'pagination' => $result['pagination'] ?? [],
            'summary' => $result['summary'] ?? [],
            'performance' => $result['performance'] ?? [],
            'message' => $result['message'] ?? 'Search completed successfully',
        ]);
    }

    /**
     * Quick search for autocomplete
     * 
     * Performs a fast search across all entities with limited results.
     * Ideal for autocomplete and quick lookup features.
     * Returns a maximum of 8 results by default.
     * 
     * @tags Search
     * @return \Illuminate\Http\JsonResponse
     */
    public function quickSearch(Request $request) {

        $request->validate([
            'query' => 'required|string|min:1|max:255',
            'limit' => 'nullable|integer|min:1|max:20'
        ]);

        $query = $request->input('query');
        $limit = $request->input('limit', 8);

        $options = [];
        $options = $this->applyStatusRestrictionByRole($options, $request);

        $advanced = app(AdvancedSearchService::class);
        $result = $advanced->quickSearch($query, $limit, $options);

        return response()->json([
            'success' => $result['success'] ?? true,
            'query' => $result['query'] ?? $query,
            'total' => $result['total'] ?? ($result['results'] ? count($result['results']) : 0),
            'results' => $result['results'] ?? [],
            'message' => $result['message'] ?? 'Quick search completed',
        ]);
    }

    // AÑADIR: Método para aplicar restricción por rol (copiar de DiplomaController)
    private function applyStatusRestrictionByRole(array $options, Request $request): array {
        $user = $request->user();
        
        // Si el usuario no es admin, forzar status a "published"
        if (!$user || $user->role !== 'admin') {
            $options['status'] = 'published';
            return $options;
        }
        
        // Si es admin y no especificó status, mostrar solo published por defecto
        /* if ($user && $user->role === 'admin' && !isset($options['status'])) {
            unset($options['status']);
        } */
        
        return $options;
    }

}


