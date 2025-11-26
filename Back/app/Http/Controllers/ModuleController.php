<?php

namespace App\Http\Controllers;

use App\Models\Module;
use Illuminate\Http\{JsonResponse, Request};
use App\Services\ModuleService;
use App\Traits\ValidationRulesExtractor;
use App\Http\Requests\module\{StoremoduleRequest, UpdatemoduleRequest};
use App\Http\Requests\UpdateStatusRequest;
use App\Http\Resources\module\{ModuleResource, ModulePaginatedCollection};
use App\Support\ApiResponse;

/**
 * @tags Module
 */
class ModuleController extends Controller{
    
    use ValidationRulesExtractor;
    // Servicio de módulos
    protected ModuleService $moduleService;

    // Inyección de dependencias
    public function __construct(ModuleService $moduleService){
        $this->moduleService = $moduleService;

    // Solo administradores pueden acceder a TODAS las rutas de modulos
    // Excluimos el endpoint streamResource para permitir que usuarios no-admin
    // puedan obtener la imagen del módulo.
    $this->middleware('role:admin')->except('indexPaginated', 'show', 'index', 'streamResource');
    }


    // Listado de modulos
    #[\Dedoc\Scramble\Attributes\ExcludeRouteFromDocs]
    public function index(): JsonResponse {

        //$this->authorize('viewAny', Module::class);

        $modules = $this->moduleService->getByStatus('published');

        return ApiResponse::success(
            ModuleResource::collection($modules),
            'Modules retrieved successfully'
        );
    }


    // Listado de modulos archivados
    #[\Dedoc\Scramble\Attributes\ExcludeRouteFromDocs]
    public function allArchived(): JsonResponse {

        //$this->authorize('viewAny', Module::class);
        
        $modules = $this->moduleService->getByStatus('archived');

        return ApiResponse::success(
            ModuleResource::collection($modules),
            'Archived modules retrieved successfully'
        );
    }


    /**
     * Create a new module
     * 
     * Creates a new module with all its details including title, description, dates,
     * multimedia content, and relationships with topics, academic areas, authors, and materials.
     * Supports file upload for module image (foto).
     * 
     * @tags Module
     * @return JsonResponse
     */
    public function store(StoremoduleRequest $request, int $parentId = null): JsonResponse {

        //$this->authorize('create', Module::class);
        
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto');
        }

        // Verificar parentId tanto de la URL como del body de la request
        $parentModuleId = $parentId ?? $request->input('parent_module_id');

        $module = $this->moduleService->create($data, $parentModuleId);

        return ApiResponse::success(new ModuleResource($module), 'Module created successfully', 201);
    }


    /**
     * Get a specific module
     * 
     * Retrieves detailed information about a specific module by its ID.
     * Non-admin users can only access published modules.
     * Admins can access modules with any status.
     * 
     * @tags Module
     * @return JsonResponse
     */
    public function show($id, Request $request): JsonResponse {
        
        //$this->authorize('view', Module::class;

        $module = $this->moduleService->getById((int)$id); // <-- Si find() lanza ModelNotFoundException, el Handler devuelve 404 automáticamente
        
        // Verificar que el usuario tenga permiso para ver este módulo según su status
        $user = $request->user();
        $isAdmin = $user && $user->role === 'admin';
        
        // Obtener el status actual del módulo usando getById de VersionService
        $versionService = app(\App\Services\VersionService::class);
        $version = $versionService->getById($module->id, 'module');
        $moduleStatus = $version ? $version->status : null;
        
        // Si el usuario no es admin y el módulo está archivado, denegar acceso
        if (!$isAdmin && $moduleStatus === 'archived') {
            return ApiResponse::error('No tienes permiso para acceder a este recurso', 403);
        }
        
        // Si el usuario no es admin y el status no es 'published', también denegar
        if (!$isAdmin && $moduleStatus !== 'published') {
            return ApiResponse::error('No tienes permiso para acceder a este recurso', 403);
        }

        // Envolver en ModuleResource para aplicar la transformación correcta del status
        return ApiResponse::success(new ModuleResource($module), 'Module retrieved successfully');
    }

    
    /**
     * Get module version history
     * 
     * Retrieves the complete version history of a module, showing all changes made over time.
     * Each version includes the full module data at that point in time.
     * 
     * @tags Module
     * @return JsonResponse
     */
    public function version(int $id): jsonResponse {

        //$this->authorize('viewAny', Module::class);

        $moduleVersions = $this->moduleService->getVersionHistory((int)$id);

        return ApiResponse::success(
            ModuleResource::collection($moduleVersions),
            'Module versions retrieved successfully'
        );
    }


    /**
     * Update a module
     * 
     * Updates an existing module with new information.
     * Creates a new version in the version history.
     * Supports file upload for updating the module image.
     * 
     * @tags Module
     * @return JsonResponse
     */
    public function update(UpdatemoduleRequest $request, $id): JsonResponse {
        
        //$this->authorize('update', Module::class);
        
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto');
        }

        $module = $this->moduleService->update((int)$id, $data);

        return ApiResponse::success(new ModuleResource($module), 'Module updated successfully');
    }

    /**
     * Update only the status of a module
     * 
     * This endpoint allows updating only the status field without requiring
     * all other fields. Useful for archiving/restoring from list views.
     * 
     * @tags Module
     * @return JsonResponse
     */
    public function updateStatus(UpdateStatusRequest $request, $id): JsonResponse
    {
        $status = $request->validated()['status'];
        $module = $this->moduleService->updateStatus((int)$id, $status);
        
        return ApiResponse::success(
            //new ModuleResource($module),
            $status === 'archived' 
                ? 'Módulo archivado exitosamente' 
                : 'Módulo restaurado y publicado exitosamente'
        );
    }

    
    /**
     * Delete a module
     * 
     * Permanently deletes a module from the system.
     * Check references before deletion to avoid orphaned content.
     * 
     * @tags Module
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse {
        
        //$this->authorize('delete', Module::class);
        
        $isDeleted = $this->moduleService->delete((int)$id);

        if (!$isDeleted) {
            throw new \RuntimeException('Could not delete module');
        }

        return ApiResponse::success(null, 'Module deleted successfully');
    }

    
    /**
     * Get module references
     * 
     * Retrieves all diplomas and courses that reference this module.
     * Useful for understanding dependencies before deleting a module.
     * 
     * @tags Module
     * @return JsonResponse
     */
    public function references($id): JsonResponse {

        //$this->authorize('viewAny', Module::class);

        $references = $this->moduleService->getReferences((int)$id);

        return ApiResponse::success($references->toArray(), 'Module references retrieved successfully');
    }

    /**
     * Stream module image
     * 
     * Streams the module image file for display.
     * This endpoint is publicly accessible to allow image display.
     * 
     * @tags Module
     * @return mixed
     */
    public function streamResource($id) {
        try {
            return $this->moduleService->streamResource((int)$id);
        } catch (\Throwable $e) {
            return ApiResponse::error('Error streaming resource: ' . $e->getMessage(), 404);
        }
    }


    /**
     * Get paginated modules
     * 
     * Retrieves a paginated list of modules with advanced filtering and sorting options.
     * Supports filtering by status, academic areas, topics, authors, and dates.
     * Non-admin users only see published modules.
     * 
     * @tags Module
     * @return JsonResponse
     */
    public function indexPaginated(Request $request): JsonResponse {

        //$this->authorize('viewAny', Module::class);
       
        // Validar parámetros de entrada
        $request->validate([
            'search' => 'nullable|string|max:255',
            'sort_by' => 'nullable|string|in:id,title,created_at,updated_at',
            'sort_direction' => 'nullable|string|in:asc,desc',
            'per_page' => 'nullable|integer|min:5|max:100',
            'status' => 'nullable|string|in:published,archived',
            'academic_area_id' => 'nullable|integer|exists:academic_areas,id',
            'topic_id' => 'nullable|integer|exists:topics,id',
            'author_id' => 'nullable|integer|exists:authors,id',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date'
        ]);

        // Extraer parámetros con valores por defecto
        $perPage = (int) $request->get('per_page', 15);
        $search = $request->get('search');
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDirection = $request->get('sort_direction', 'desc');
        
        // Construir filtros desde query parameters
        $filters = $this->buildFilters($request);
        
        // Aplicar restricción de status según rol del usuario
        $filters = $this->applyStatusRestrictionByRole($filters, $request);
        
        // Obtener datos paginados
        $modules = $this->moduleService->paginated(
            $perPage, 
            $search, 
            $sortBy, 
            $sortDirection, 
            $filters
        );

        // Construir respuesta estructurada
        $collection = new ModulePaginatedCollection($modules);
        $collection->additional(['status' => $request->get('status')]);
        
        return ApiResponse::success($collection, 'Modules retrieved successfully');
    }



    private function buildFilters(Request $request): array {
        return array_filter([
            'status' => $request->get('status'),
            'author_id' => $request->filled('author_id') ? (int) $request->get('author_id') : null,
            'academic_area_id' => $request->filled('academic_area_id') ? (int) $request->get('academic_area_id') : null,
            'topic_id' => $request->filled('topic_id') ? (int) $request->get('topic_id') : null,
            'date_from' => $request->get('date_from'),
            'date_to' => $request->get('date_to'),
        ]);
    }

    /**
     * Aplicar restricción de status según el rol del usuario
     * Los usuarios normales solo pueden ver contenido "published"
     * Los admin pueden ver todo el contenido
     */
    private function applyStatusRestrictionByRole(array $filters, Request $request): array {
        $user = $request->user();
        
        // Si el usuario no es admin, forzar status a "published"
        if (!$user || $user->role !== 'admin') {
            $filters['status'] = 'published';
        }
        
        // Si es admin y no especificó status, mostrar solo published por defecto
        // El admin puede especificar ?status=archived o ?status=all para ver otros contenidos
        if ($user && $user->role === 'admin' && !isset($filters['status'])) {
            $filters['status'] = 'published';
        }
        
        return $filters;
    }
}