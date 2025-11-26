<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\{Request, JsonResponse};
use App\Services\MaterialService;
use App\Http\Requests\material\{StorematerialRequest, UpdatematerialRequest};
use App\Http\Resources\material\{MaterialResource, MaterialPaginatedCollection};
use App\Support\ApiResponse;
use App\Traits\ValidationRulesExtractor;
use Symfony\Component\HttpFoundation\StreamedResponse;  

/**
 * @tags Material
 */
class MaterialController extends Controller {
    
    use ValidationRulesExtractor;
    
    //Servicio para manejar la lógica de negocio relacionada con Materiales
    protected MaterialService $materialService;

    //Inyección de la dependencia del servicio
    public function __construct(MaterialService $materialService){
        $this->materialService = $materialService;
        
    // Solo administradores pueden acceder a TODAS las rutas de materiales
    // Excluimos streamResource para permitir accesos públicos a los recursos
    // (por ejemplo, para que los usuarios puedan ver miniaturas/archivos).
    $this->middleware('role:admin')->except('streamResource');
    }


    // Listado de Materiales
    #[\Dedoc\Scramble\Attributes\ExcludeRouteFromDocs]
    public function index(): JsonResponse{
        
        $materials = $this->materialService->all();

        return ApiResponse::success($materials, 'Materials retrieved successfully');
    }

    /**
     * Create a new material
     * 
     * Creates a new learning material with title, description, type, format, and resource file.
     * Supports file upload for the material resource.
     * 
     * @tags Material
     * @return JsonResponse
     */
    public function store(StoreMaterialRequest $request): JsonResponse {
        $data = $request->validated();
        
        // Pasar el archivo directamente al service si existe
        if ($request->hasFile('resource')) {
            $data['resource'] = $request->file('resource');
        }
    
        $material = $this->materialService->create($data);
    
        return ApiResponse::success(
            new MaterialResource($material),
            'Material created successfully',
            201
        );
    }

    
    /**
     * Get a specific material
     * 
     * Retrieves detailed information about a specific material by its ID.
     * 
     * @tags Material
     * @return JsonResponse
     */
    public function show($id): JsonResponse {

        $material = $this->materialService->getById((int)$id);

        return ApiResponse::success(
            new MaterialResource($material),
            'Material retrieved successfully'
        );
    }
    
    /**
     * Update a material
     * 
     * Updates an existing material with new information.
     * Supports file upload for updating the material resource.
     * 
     * @tags Material
     * @return JsonResponse
     */
    public function update(UpdatematerialRequest $request, $id): JsonResponse {
        $data = $request->validated();
        
        // Pasar el archivo directamente al service si existe
        if ($request->hasFile('resource')) {
            $data['resource'] = $request->file('resource');
        }
    
        $material = $this->materialService->update((int)$id, $data);
    
        return ApiResponse::success(
            new MaterialResource($material),
            'Material updated successfully'
        );
    }


    /**
     * Delete a material
     * 
     * Permanently deletes a material from the system.
     * Check references before deletion to avoid orphaned content.
     * 
     * @tags Material
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse {

        $isDeleted = $this->materialService->delete((int)$id);
        
        if (!$isDeleted) {
            throw new \RuntimeException('Could not delete material');
        }

        return ApiResponse::success(null, 'Material deleted successfully');
    }


    /**
     * Get usage information for a material (where it's being used)
     * Returns JSON with courses, diplomas and modules that use this material
     */
    public function references($id): JsonResponse {

        $references = $this->materialService->getReferences((int)$id);

        return ApiResponse::success($references->toArray(), 'Material references retrieved successfully');
    } 

    

    /**
     * Stream material resource
     * 
     * Streams the material resource file for download or display.
     * This endpoint is publicly accessible to allow resource access.
     * 
     * @tags Material
     * @return StreamedResponse
     */
    public function streamResource($id): StreamedResponse {
        return $this->materialService->streamResource((int)$id);
    }


    /**
     * Verify material URLs
     * 
     * Manually verifies the accessibility of material URLs.
     * Only administrators can access this endpoint.
     * 
     * @tags Material
     * @return JsonResponse
     */
    public function verifyUrls(Request $request): JsonResponse {
        //$this->authorize('verifyUrls', Material::class); // <-- Verifica que el usuario sea el administrador

        $verifyAll = $request->boolean('all', false); // Si se quiere verificar todas, no solo las viejas

        $result = $this->materialService->verifyUrls(!$verifyAll);
        
        return ApiResponse::success([
            'total_checked' => $result['total_checked'],
            'checked_changed' => $result['checked_changed'],
            'checked_at' => $result['checked_at']
        ], 'URL verification completed successfully');
    }
    

    /**
     * Get paginated materials
     * 
     * Retrieves a paginated list of materials with filtering and sorting options.
     * Supports filtering by type, format, module, and dates.
     * 
     * @tags Material
     * @return JsonResponse
     */
    public function indexPaginated(Request $request): JsonResponse {
        $perPage = (int) $request->get('per_page', 15);
        $search = $request->get('search');
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDirection = $request->get('sort_direction', 'desc');
        
        // Construir filtros desde query parameters
        $filters = $this->buildFilters($request);
        
        $materials = $this->materialService->paginated($perPage, $search, $sortBy, $sortDirection, $filters);

        // MaterialPaginatedCollection accede directamente a $request para obtener filtros
        return ApiResponse::success(
            new MaterialPaginatedCollection($materials),
            'Materials retrieved successfully'
        );
    }

    private function buildFilters(Request $request): array {
        $filters = [];
        
        $filters = array_filter([
            'type' => $request->get('type'),
            'format' => $request->get('format'),
            'module_id' => $request->get('module_id'),
            'date_from' => $request->get('date_from'),
            'date_to' => $request->get('date_to'),
        ]);
        
        return $filters;
    }
}


