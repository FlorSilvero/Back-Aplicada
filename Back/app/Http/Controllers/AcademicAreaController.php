<?php

namespace App\Http\Controllers;

use App\Http\Requests\area\{StoreAcademicAreaRequest, UpdateAcademicAreaRequest};
use App\Support\ApiResponse;
use App\Models\AcademicArea;
use App\Http\Resources\area\AcademicAreaResource;
use App\Services\AcademicAreaService;
use App\Traits\ValidationRulesExtractor;
use Illuminate\Http\{JsonResponse, Request};

/**
 * @tags AcademicArea
 */
class AcademicAreaController extends Controller {

    use ValidationRulesExtractor;

    protected AcademicAreaService $academicAreaService;

    public function __construct(AcademicAreaService $academicAreaService) {
        $this->academicAreaService = $academicAreaService;

        // Solo administradores pueden acceder a TODAS las rutas de áreas académicas
        // Aplicar middleware de admin sólo a rutas de modificación. Permitir
        // que usuarios autenticados (rol 'user') accedan a index/show/references.
        $this->middleware('role:admin')->except(['index', 'show', 'references']);
        
    }

    /**
     * List all academic areas
     * 
     * Retrieves a complete list of all academic areas available in the system.
     * This endpoint is accessible to all authenticated users.
     * 
     * @tags AcademicArea
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse {
        //$this->authorize('viewAny', AcademicArea::class);
        
        $academicAreas = $this->academicAreaService->all();
        
        return ApiResponse::success(
            AcademicAreaResource::collection($academicAreas),
            'Academic areas retrieved successfully'
        );
    }

    /**
     * Create a new academic area
     * 
     * Creates a new academic area with the provided information.
     * Only administrators can access this endpoint.
     * 
     * @tags AcademicArea
     * @return JsonResponse
     */
    public function store(StoreAcademicAreaRequest $request): JsonResponse {
        //$this->authorize('create', AcademicArea::class);
        
        $academicArea = $this->academicAreaService->create($request->validated());
        
        return ApiResponse::success(
            new AcademicAreaResource($academicArea),
            'Academic area created successfully',
            201
        );
    }

    /**
     * Get a specific academic area
     * 
     * Retrieves detailed information about a specific academic area by its ID.
     * This endpoint is accessible to all authenticated users.
     * 
     * @tags AcademicArea
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse {
        //$this->authorize('view', AcademicArea::class);

        $academicArea = $this->academicAreaService->getById($id);

        return ApiResponse::success(
            new AcademicAreaResource($academicArea),
            'Academic area retrieved successfully'
        );
    }

    /**
     * Update an academic area
     * 
     * Updates the information of an existing academic area.
     * Only administrators can access this endpoint.
     * 
     * @tags AcademicArea
     * @return JsonResponse
     */
    public function update(UpdateAcademicAreaRequest $request, string $id): JsonResponse {
        //$this->authorize('update', AcademicArea::class);
        
        $academicArea = $this->academicAreaService->update($id, $request->validated());
        
        return ApiResponse::success(
            new AcademicAreaResource($academicArea),
            'Academic area updated successfully'
        );
    }

    /**
     * Delete an academic area
     * 
     * Permanently deletes an academic area from the system.
     * Only administrators can access this endpoint.
     * 
     * @tags AcademicArea
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse {
        //$this->authorize('delete', AcademicArea::class);

        $isDelete = $this->academicAreaService->delete($id);

        if(!$isDelete) {
            return ApiResponse::error('Error deleting academic area', 500);
        }

        return ApiResponse::success('Academic area deleted successfully');
    }

    /**
     * Get academic area references
     * 
     * Retrieves all diplomas, courses, and modules that reference this academic area.
     * Useful for understanding the impact before deleting an area.
     * This endpoint is accessible to all authenticated users.
     * 
     * @tags AcademicArea
     * @return JsonResponse
     */
    public function references(string $id): JsonResponse {
        //$this->authorize('view', AcademicArea::class);

        $references = $this->academicAreaService->getReferences((int)$id);

        return ApiResponse::success($references->toArray(), 'Academic area references retrieved successfully.');
    }
}
