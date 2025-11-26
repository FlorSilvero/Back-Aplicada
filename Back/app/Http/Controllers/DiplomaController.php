<?php

namespace App\Http\Controllers;

use App\Models\Diploma;
use App\Services\DiplomaService;
use App\Traits\ValidationRulesExtractor;
use App\Http\Requests\diploma\{StoreDiplomaRequest, UpdateDiplomaRequest};
use App\Http\Requests\UpdateStatusRequest;
use App\Http\Resources\diploma\{DiplomaResource, DiplomaPaginatedCollection};
use Illuminate\Http\{JsonResponse, Request};
use App\Support\ApiResponse;
use Illuminate\Support\Facades\Storage;

/**
 * @tags Diploma
 */
class DiplomaController extends Controller {
    
    use ValidationRulesExtractor;

    protected DiplomaService $diplomaService;

    public function __construct(DiplomaService $diplomaService) {
        $this->diplomaService = $diplomaService;

        // Solo administradores pueden acceder a TODAS las rutas de diplomas
        // Excluimos el endpoint streamResource para permitir que usuarios no-admin
        // puedan obtener la imagen del diploma (esto evita 403 al cargar imágenes)
        //$this->middleware('role:admin')->except('indexPaginated', 'show', 'index', 'streamResource');
    }


    /**
     * Obtener todos los diplomas publicados
     */
    #[\Dedoc\Scramble\Attributes\ExcludeRouteFromDocs]
    public function index(): JsonResponse {

        //$this->authorize('viewAny', Diploma::class);
        
        $diplomas = $this->diplomaService->getByStatus('published');

        return ApiResponse::success(
            DiplomaResource::collection($diplomas),
            'Diplomas retrieved successfully'
        );
    }

    // Obtener todos los diplomas archivados
    #[\Dedoc\Scramble\Attributes\ExcludeRouteFromDocs]
    public function allArchived(): JsonResponse {

        //$this->authorize('viewAny', Diploma::class);

        $diplomas = $this->diplomaService->getByStatus('archived');

        return ApiResponse::success(
            DiplomaResource::collection($diplomas),
            'Archived diplomas retrieved successfully'
        );
    }

    
    /**
     * Create a new diploma
     * 
     * Creates a new diploma with all its details including title, description, dates,
     * multimedia content, and relationships with topics, academic areas, authors, courses, modules, and materials.
     * Supports file upload for diploma image (foto).
     * 
     * @tags Diploma
     * @return JsonResponse
     */
    public function store(StoreDiplomaRequest $request, int $parentId = null): JsonResponse {
        
        //$this->authorize('create', Diploma::class);
        
        $data = $request->validated();
        
        // Pasar el archivo directamente al service si existe
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto');
        }

        //Verifico si se envio el dato parentId tanto en la URL como en el body de la request
        $parentDiplomaId = $parentId ?? $request->input('parent_diploma_id');

        $diploma = $this->diplomaService->create($data, $parentDiplomaId);

        return ApiResponse::success(new DiplomaResource($diploma), 'Diploma created successfully', 201);     
    }

    
    /**
     * Get a specific diploma
     * 
     * Retrieves detailed information about a specific diploma by its ID.
     * Non-admin users can only access published diplomas.
     * Admins can access diplomas with any status.
     * 
     * @tags Diploma
     * @return JsonResponse
     */
    public function show($id, Request $request): JsonResponse {

        //$this->authorize('view', Diploma::class);

        $diploma = $this->diplomaService->getById((int)$id);

        // Verificar que el usuario tenga permiso para ver este diploma según su status
        $user = $request->user();
        $isAdmin = $user && $user->role === 'admin';
        
        // Obtener el status actual del diploma usando getById de VersionService
        $versionService = app(\App\Services\VersionService::class);
        $version = $versionService->getById($diploma->id, 'diploma');
        $diplomaStatus = $version ? $version->status : null;
        
        // Si el usuario no es admin y el diploma está archivado, denegar acceso
        if (!$isAdmin && $diplomaStatus === 'archived') {
            return ApiResponse::error('No tienes permiso para acceder a este recurso', 403);
        }
        
        // Si el usuario no es admin y el status no es 'published', también denegar
        if (!$isAdmin && $diplomaStatus !== 'published') {
            return ApiResponse::error('No tienes permiso para acceder a este recurso', 403);
        }

        return ApiResponse::success(new DiplomaResource($diploma), 'Diploma retrieved successfully');
    }   


    /**
     * Get diploma version history
     * 
     * Retrieves the complete version history of a diploma, showing all changes made over time.
     * Each version includes the full diploma data at that point in time.
     * 
     * @tags Diploma
     * @return JsonResponse
     */
    public function version(int $id): jsonResponse {

        //$this->authorize('view', Diploma::class);

        $diplomaVersions = $this->diplomaService->getVersionHistory((int)$id);

        return ApiResponse::success(
            DiplomaResource::collection($diplomaVersions),
            'Diploma versions retrieved successfully'
        );
    }

    /**
     * Update a diploma
     * 
     * Updates an existing diploma with new information.
     * Creates a new version in the version history.
     * Supports file upload for updating the diploma image.
     * 
     * @tags Diploma
     * @return JsonResponse
     */
    public function update(UpdateDiplomaRequest $request, $id): JsonResponse {

        //$this->authorize('update', $diploma);
        
        $data = $request->validated();
        
        // Pasar el archivo directamente al service si existe
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto');
        }

        $diploma = $this->diplomaService->update($id, $data);

        return ApiResponse::success(new DiplomaResource($diploma), 'Diploma updated successfully');
    }

    /**
     * Update only the status of a diploma
     * 
     * This endpoint allows updating only the status field without requiring
     * all other fields. Useful for archiving/restoring from list views.
     * 
     * @tags Diploma
     * @return JsonResponse
     */
    public function updateStatus(UpdateStatusRequest $request, $id): JsonResponse
    {
        $status = $request->validated()['status'];
        $diploma = $this->diplomaService->updateStatus($id, $status);
        
        return ApiResponse::success(
            //new DiplomaResource($diploma),
            $status === 'archived' 
                ? 'Diploma archivado exitosamente' 
                : 'Diploma restaurado y publicado exitosamente'
        );
    }

    
    /**
     * Delete a diploma
     * 
     * Permanently deletes a diploma from the system.
     * Check references before deletion to avoid orphaned content.
     * 
     * @tags Diploma
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse {

        //$this->authorize('delete', $diploma);
        
        $isDeleted = $this->diplomaService->delete((int)$id);
        
        if (!$isDeleted) {
            throw new \RuntimeException('Could not delete diploma');
        }

        return ApiResponse::success(null, 'Diploma deleted successfully');
    }


    /**
     * Get paginated diplomas
     * 
     * Retrieves a paginated list of diplomas with advanced filtering and sorting options.
     * Supports filtering by status, academic areas, topics, dates, and duration.
     * Non-admin users only see published diplomas.
     * 
     * @tags Diploma
     * @return JsonResponse
     */
    public function indexPaginated(Request $request): JsonResponse {

        //$this->authorize('view', Diploma::class);

        // Extraer parámetros de paginación y ordenamiento
        $perPage = (int) $request->get('per_page', 15);
        $search = $request->get('search');
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDirection = $request->get('sort_direction', 'desc');

        // Construir filtros desde la request
        $filters = $this->buildFiltersFromRequest($request);

        // Aplicar restricción de status según rol del usuario
        $filters = $this->applyStatusRestrictionByRole($filters, $request);

        // Obtener diplomas paginados
        $diplomas = $this->diplomaService->paginated($perPage, $search, $sortBy, $sortDirection, $filters);

        return ApiResponse::success(
            new DiplomaPaginatedCollection($diplomas),
            'Diplomas retrieved successfully'
        );
    }


    /**
     * Construir array de filtros desde la Request
     * Centraliza la lógica de extracción de filtros para reutilización
     */
    private function buildFiltersFromRequest(Request $request): array {
        return array_filter([
            // Filtro crítico de estado
            'status' => $request->get('status'),
            
            // Filtros de relaciones (arrays)
            'academic_areas' => $this->parseArrayParam($request->get('academic_areas')),
            'topics' => $this->parseArrayParam($request->get('topics')),
            
            // Filtros de fechas de inicio
            'start_date' => $request->get('start_date'),
            'start_date_from' => $request->get('start_date_from'),
            'start_date_to' => $request->get('start_date_to'),
            
            // Filtros de fechas de creación
            'creation_date' => $request->get('creation_date'),
            'creation_date_from' => $request->get('creation_date_from'),
            'creation_date_to' => $request->get('creation_date_to'),
            
            // Filtro de duración
            'duration' => $request->get('duration'),
        ]);
    }

    /**
     * Parsear parámetros de array desde string
     * Convierte "1,2,3" en [1, 2, 3]
     */
    private function parseArrayParam($param): ?array {
        if (empty($param)) {
            return null;
        }
        
        // Si ya es un array, retornarlo
        if (is_array($param)) {
            return array_map('intval', $param);
        }
        
        // Limpiar y convertir string a array
        $param = trim($param, '[]');
        $values = array_map('trim', explode(',', $param));
        
        // Convertir a enteros y filtrar vacíos
        return array_map('intval', array_filter($values));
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

    //recursos
    protected function successResponse($data, string $message = '', int $code = 200): JsonResponse
    {
        return response()->json(['success' => true, 'data' => $data, 'message' => $message], $code);
    }

    protected function errorResponse(string $message, int $code = 500, $errors = null): JsonResponse
    {
        $response = ['success' => false, 'message' => $message];
        if ($errors) $response['errors'] = $errors; 
        return response()->json($response, $code);
    }

    /**
     * Stream diploma image
     * 
     * Streams the diploma image file for display.
     * This endpoint is publicly accessible to allow image display.
     * 
     * @tags Diploma
     * @return mixed
     */
    public function streamResource($id)
    {
        try {
            return $this->diplomaService->streamResource((int)$id);
        } catch (\Throwable $e) {
            return $this->errorResponse('Error streaming resource: ' . $e->getMessage(), 404);
        }
    }
}
