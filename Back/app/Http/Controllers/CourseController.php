<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Services\CourseService;
use App\Support\ApiResponse;
use App\Traits\ValidationRulesExtractor;
use App\Http\Requests\course\{StoreCourseRequest, UpdateCourseRequest};
use App\Http\Requests\UpdateStatusRequest;
use App\Http\Resources\course\{CourseResource, CoursePaginatedCollection};
use Illuminate\Http\{JsonResponse, Request};
use Illuminate\Support\Facades\Storage;

/**
 * @tags Course
 */
class CourseController extends Controller {
    
    use ValidationRulesExtractor;

    protected CourseService $courseService;

    public function __construct(CourseService $courseService) {
        $this->courseService = $courseService;

    // Solo administradores pueden acceder a TODAS las rutas de cursos
    // Excluimos el endpoint streamResource para permitir que usuarios no-admin
    // puedan obtener la imagen del curso.
    $this->middleware('role:admin')->except('indexPaginated', 'show', 'index', 'streamResource');
    }

    
    // listado de cursos publicados
    #[\Dedoc\Scramble\Attributes\ExcludeRouteFromDocs]
    public function index(): JsonResponse {
        //$this->authorize('create', Course::class);
        
        $courses = $this->courseService->getByStatus('published');

        return ApiResponse::success(
            CourseResource::collection($courses),
            'Courses retrieved successfully'
        ); 
    }


    // Listado de cursos archivados
    #[\Dedoc\Scramble\Attributes\ExcludeRouteFromDocs]
    public function allArchived(): JsonResponse{

        //$this->authorize('viewAny', Course::class);

        $courses = $this->courseService->getByStatus('archived');

        return ApiResponse::success(
            CourseResource::collection($courses),
            'Archived courses retrieved successfully'
        );
    }

    
    /**
     * Create a new course
     * 
     * Creates a new course with all its details including title, description, dates,
     * multimedia content, and relationships with topics, academic areas, authors, and materials.
     * Supports file upload for course image (foto).
     * 
     * @tags Course
     * @return JsonResponse
     */
    public function store(StoreCourseRequest $request, int $parentId = null): JsonResponse {
        
        //$this->authorize('create', Course::class);
        
        $data = $request->validated();
        
        // Pasar el archivo directamente al service si existe
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto');
        }

        //Verifico si se envio el dato parentId tanto en la URL como en el body de la request
        $parentCourseId = $parentId ?? $request->input('parent_course_id');

        $course = $this->courseService->create($data, $parentCourseId);

        return ApiResponse::success(
            new CourseResource($course), 
            'Course created successfully', 
            201
        );
    }

    
    /**
     * Get a specific course
     * 
     * Retrieves detailed information about a specific course by its ID.
     * Non-admin users can only access published courses.
     * Admins can access courses with any status.
     * 
     * @tags Course
     * @return JsonResponse
     */
    public function show($id, Request $request): JsonResponse {

        //$this->authorize('view', Course::class);

        $course = $this->courseService->getById((int)$id);

        // Verificar que el usuario tenga permiso para ver este curso según su status
        $user = $request->user();
        $isAdmin = $user && $user->role === 'admin';
        
        // Obtener el status actual del curso usando getById de VersionService
        $versionService = app(\App\Services\VersionService::class);
        $version = $versionService->getById($course->id, 'course');
        $courseStatus = $version ? $version->status : null;
        
        // Si el usuario no es admin y el curso está archivado, denegar acceso
        if (!$isAdmin && $courseStatus === 'archived') {
            return ApiResponse::error('No tienes permiso para acceder a este recurso', 403);
        }
        
        // Si el usuario no es admin y el status no es 'published', también denegar
        if (!$isAdmin && $courseStatus !== 'published') {
            return ApiResponse::error('No tienes permiso para acceder a este recurso', 403);
        }

        return ApiResponse::success(new CourseResource($course), 'Course retrieved successfully');
    }

    
    /**
     * Get course version history
     * 
     * Retrieves the complete version history of a course, showing all changes made over time.
     * Each version includes the full course data at that point in time.
     * 
     * @tags Course
     * @return JsonResponse
     */
    public function version(int $id): jsonResponse {

        //$this->authorize('viewAny', Course::class);

        $courseVersions = $this->courseService->getVersionHistory((int)$id);

        return ApiResponse::success(
            CourseResource::collection($courseVersions),
            'Course versions retrieved successfully'
        );
    }
    

    /**
     * Update a course
     * 
     * Updates an existing course with new information.
     * Creates a new version in the version history.
     * Supports file upload for updating the course image.
     * 
     * @tags Course
     * @return JsonResponse
     */
    public function update(UpdateCourseRequest $request, $id): JsonResponse {
            
        //$this->authorize('update', Course::class);
        
        $data = $request->validated();
        
        // Pasar el archivo directamente al service si existe
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto');
        }

        $course = $this->courseService->update($id, $data);

        return ApiResponse::success(new CourseResource($course), 'Course updated successfully');
    }

    /**
     * Update only the status of a course
     * 
     * This endpoint allows updating only the status field without requiring
     * all other fields. Useful for archiving/restoring from list views.
     * 
     * @tags Course
     * @return JsonResponse
     */
    public function updateStatus(UpdateStatusRequest $request, $id): JsonResponse
    {
        $status = $request->validated()['status'];
        $course = $this->courseService->updateStatus($id, $status);
        
        return ApiResponse::success(
            //new CourseResource($course),
            $status === 'archived' 
                ? 'Curso archivado exitosamente' 
                : 'Curso restaurado y publicado exitosamente'
        );
    }

    
    /**
     * Delete a course
     * 
     * Permanently deletes a course from the system.
     * Check references before deletion to avoid orphaned content.
     * 
     * @tags Course
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse {

        //$this->authorize('delete', $course);
        
        $isDeleted = $this->courseService->delete($id);
        
        if (!$isDeleted) {
            throw new \RuntimeException('Could not delete course');
        }

        return ApiResponse::success(null, 'Course deleted successfully');
    }


    /**
     * Get course references
     * 
     * Retrieves all diplomas and modules that reference this course.
     * Useful for understanding dependencies before deleting a course.
     * 
     * @tags Course
     * @return JsonResponse
     */
    public function references($id): JsonResponse {
        
        $references = $this->courseService->getReferences((int)$id);
        
        return ApiResponse::success($references->toArray(), 'Course references retrieved successfully');
    }

    /**
     * Stream course image
     * 
     * Streams the course image file for display.
     * This endpoint is publicly accessible to allow image display.
     * 
     * @tags Course
     * @return mixed
     */
    public function streamResource($id) {
        try {
            return $this->courseService->streamResource((int)$id);
        } catch (\Throwable $e) {
            return ApiResponse::error('Error streaming resource: ' . $e->getMessage(), 404);
        }
    }

    
    /**
     * Get paginated courses
     * 
     * Retrieves a paginated list of courses with advanced filtering and sorting options.
     * Supports filtering by status, academic areas, topics, dates, and duration.
     * Non-admin users only see published courses.
     * 
     * @tags Course
     * @return JsonResponse
     */
    public function indexPaginated(Request $request): JsonResponse {

        //$this->authorize('viewAny', Module::class);

        // Extraer parámetros de paginación y ordenamiento
        $perPage = (int) $request->get('per_page', 15);
        $search = $request->get('search');
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDirection = $request->get('sort_direction', 'desc');
        
        // Construir filtros desde la request
        $filters = $this->buildFilters($request);
        
        // Aplicar restricción de status según rol del usuario
        $filters = $this->applyStatusRestrictionByRole($filters, $request);
        
        // Obtener cursos paginados
        $courses = $this->courseService->paginated($perPage, $search, $sortBy, $sortDirection, $filters);

        return ApiResponse::success(
            new CoursePaginatedCollection($courses),
            'Courses retrieved successfully'
        );
}

    // Construir lista de filtros desde la Request
    private function buildFilters(Request $request): array {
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
}