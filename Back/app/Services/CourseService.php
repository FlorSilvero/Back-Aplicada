<?php

namespace App\Services;

use App\Models\{Course};
use App\Services\VersionService;
use App\Services\Contracts\{ ReferencableServiceInterface, PaginableServiceInterface, BaseVersionableServiceInterface};
use App\DTOs\{ReferenceDtoInterface, References\CourseReferencesDto};
use App\Utils\{FileUtils, RelationUtils, FormDataUtils, DataPreparationUtils, QueryBuilderUtils};
use App\Traits\{FileHandlingTrait, ValidationTrait, VersionTrait, ReferencableTrait};
use Illuminate\Support\Facades\{Storage, DB};
use Illuminate\Database\Eloquent\{Collection, ModelNotFoundException, Builder, Model};
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CourseService implements BaseVersionableServiceInterface, PaginableServiceInterface {

    // Traits para manejo de archivos, validación, versiones y referencias
    use FileHandlingTrait, ValidationTrait, VersionTrait, ReferencableTrait;

    const CourseRelations = ['modules.versions', 'materials', 'authors', 'academicAreas', 'topic', 'versions'];

    // Propiedades requeridas por ReferencableTrait
    protected string $modelClass = Course::class;
    protected string $referenceDtoClass = CourseReferencesDto::class;

    protected AdvancedSearchService $searchService;

    public function __construct(VersionService $versionService, AdvancedSearchService $searchService){
        $this->versionService = $versionService;
        $this->searchService = $searchService;
    }


    // ====================================================
    // IMPLEMENTACIÓN DE : BaseVersionableServiceInterface
    // ====================================================

    // Buscar un curso por su ID
    public function getById($id): Course{
        return Course::with(self::CourseRelations)
            ->findOrFail($id);
    }

    // Obtener un Curso por su status
    public function getByStatus(string $status): Collection{
        $courses = $this->buildCoursesQueryByStatus($status)->get();
        return $courses;
    }

    // Crear un curso como raiz o descendiente
    public function create(array $data, ?int $parentId = null): Course {
        return DB::transaction(function () use ($data, $parentId) {

            // Preparar datos y relaciones
            $relationKeys = ['academic_areas', 'authors', 'modules', 'materials'];
            $prepared = DataPreparationUtils::prepareForCreate($data, $relationKeys, hasTopic: true, hasFile: true);
            
            // Manejar topic_id manualmente (viene como 'topic' en el request)
            if (isset($data['topic'])) {
                $prepared['entityData']['topic_id'] = $data['topic'];
            }

            if (!empty($data['foto'])) {
                $prepared['entityData']['foto'] = FileUtils::storeFile($data['foto'], 'local', 'cursos');
            }

            // Crear curso Base
            $course = Course::create($prepared['entityData']);
            $this->syncRelations($course, $prepared['relations']);

            // Crear versión raíz o hija según corresponda
            if ($parentId) {
                $this->createChildVersion(
                    'course',
                    $course->id,
                    $parentId,
                    $data['status'] ?? 'published'
                );
            } else {
                $this->createRootVersion(
                    'course',
                    $course->id,
                    $data['status'] ?? 'published'
                );
            }

            // Invalidar caché de búsquedas
            $this->searchService->clearSearchCache();

            return $course->load(self::CourseRelations);
        });
    }

    // Obtener el historial de versiones de un curso
    public function getVersionHistory(int $id): Collection {
        $relations = self::CourseRelations;
        
        return $this->getEntityVersionHistory(
            'course',
            Course::class,
            $id,
            $relations
        );
    }

    // Función para actualizar un curso existente
    /**
     * Update only the status of a course
     * 
     * This method allows updating only the status without requiring all other fields.
     * Useful for archiving/restoring operations from list views.
     */
    public function updateStatus($id, string $status): Course {
        return DB::transaction(function () use ($id, $status) {
            $course = $this->getById($id);
            
            if (!$course) {
                throw new ModelNotFoundException("No se encontró el curso con ID {$id}");
            }

            // El status se maneja a través del sistema de versiones, no directamente en la tabla courses
            // Actualizar el status de versión (esto es lo que realmente controla el status)
            $this->updateEntityStatus('course', $id, $status);

            // Invalidar caché de búsquedas
            $this->searchService->clearSearchCache();

            return $course->fresh(self::CourseRelations);
        });
    }

    public function update($id, array $data): Course{
        return DB::transaction(function () use ($id, $data) {
            $course = $this->getById($id);

            // Preparar datos y relaciones  
            $relationKeys = ['academic_areas', 'authors', 'modules', 'materials'];
            $prepared = DataPreparationUtils::prepareForUpdate($data, $relationKeys, hasTopic: true);
            
            // Manejar topic_id manualmente (puede venir como 'topic' en el request)
            if (isset($data['topic'])) {
                $prepared['entityData']['topic_id'] = $data['topic'];
            } elseif (isset($data['topic_id'])) {
                $prepared['entityData']['topic_id'] = $data['topic_id'];
            }
           
            // Manejar foto en update: eliminar o reemplazar
            if (array_key_exists('foto', $data)) {
                if ($data['foto']) {
                    // Replace existing
                    FileUtils::deleteFile($course->foto, 'local');
                    $prepared['entityData']['foto'] = FileUtils::storeFile($data['foto'], 'local', 'cursos');
                } else {
                    // Remove existing if explicit empty/null passed
                    FileUtils::deleteFile($course->foto, 'local');
                    $prepared['entityData']['foto'] = null;
                }
            }

            // Actualizar curso
            $course->update($prepared['entityData']);
            $this->syncRelations($course, $prepared['relations']);

            // Manejo del cambio de estado de versión
            if (isset($data['status'])) {
                $this->updateEntityStatus(
                    'course',
                    $id,
                    $data['status']
                );
            }

            // Invalidar caché de búsquedas
            $this->searchService->clearSearchCache();

            return $course->load(self::CourseRelations);
        });
    }

    // Función para eliminar un curso
    public function delete($id): bool {

        return DB::transaction(function () use ($id) {
            $course = $this->getById($id);

            // Eliminar foto si existe
            FileUtils::deleteFile($course->foto, 'local');

            // Las relaciones se eliminarán automáticamente por las foreign keys
            $result = $course->delete();

            // Invalidar caché de búsquedas
            $this->searchService->clearSearchCache();

            return $result;
        });
    }

    // Datos para formularios (create/edit)
    public function getFormData(): array{
        return FormDataUtils::getBasicFormData();
    }

    // Datos para formulario de edición
    public function getEditFormData($course): array {

        $relationMap = [
            'selectedAreas' => 'academicAreas',
            'selectedAuthors' => 'authors',
            'selectedModules' => 'modules',
            'selectedMaterials' => 'materials'
        ];

        $formData = FormDataUtils::getEditFormData($course, $relationMap);

        // Agregar topic_id manualmente ya que es belongsTo
        $formData['selectedTopic'] = $course->topic_id ?: '';
        
        return $formData;
    }


    // ================================================
    // IMPLEMENTACIÓN DE : PaginableServiceInterface
    // ================================================

    // lista paginada de cursos con búsqueda, orden y filtros
    public function paginated(
        int $perPage = 15,
        ?string $search = null,
        string $sortBy = 'created_at',
        string $sortDirection = 'desc',
        array $filters = []
    ): LengthAwarePaginator {
        // Validar los parametros por seguridad
        $perPage = $this->validatePerPage($perPage);
        $allowedSortFields = ['title', 'created_at', 'creation_date', 'start_date', 'updated_at', 'description', 'duration'];
        $sortBy = $this->validateSortBy($sortBy, $allowedSortFields);
        $sortDirection = $this->validateSortDirection($sortDirection);

        // Extraer el status de los filtros si existe
        $status = isset($filters['status']) ? strtolower(trim($filters['status'])) : null;

        // Construir query base según el status
        $query = $this->buildCoursesQueryByStatus($status);

        // Aplicar la busqueda si existe
        if(!empty($search)){
            $query = $this->applySearch($query, $search);
        }

        // Aplicar filtros (excluyendo 'status' ya que se manejó arriba)
        $filtersWithoutStatus = array_diff_key($filters, ['status' => '']);
        if (!empty($filtersWithoutStatus)) {
            $query = $this->applyFilters($query, $filtersWithoutStatus);
        }

        // Ordenar por el campo solicitado
        $query = $query->orderBy($sortBy, $sortDirection);

        // Paginar
        return $query->paginate($perPage);
    }

    // Busqueda de Cursos (delegada a AdvancedSearchService)
    public function search(string $query, string $type = 'combined', array $options = []): \Illuminate\Support\Collection {
        $advanced = app(\App\Services\AdvancedSearchService::class);

        // Configurar opciones específicas para cursos
        $options['entity_type'] = 'courses';
        $options['search_type'] = $type;

        $raw = $advanced->searchEntity('courses', $query, $options);

        // Mapear resultados crudos a incluir relaciones del modelo si es necesario (o mantener arreglos)
        return $raw;
    }




    // ============================================
    //              MÉTODOS PRIVADOS
    // ============================================


    // Construir query base según el status de las versiones
    private function buildCoursesQueryByStatus(?string $status): Builder {
        $relations = self::CourseRelations;
        
        return QueryBuilderUtils::buildQueryByStatus(
            $this->versionService,
            Course::class,
            'course',
            $status,
            $relations
        );
    }

    // Sincronizar relaciones many-to-many
    private function syncRelations($course, $relations){ 
        $relationMap = [
            'academic_areas' => 'academicAreas',
            'authors' => 'authors',
            'modules' => 'modules',
            'materials' => 'materials'
        ];
    
        RelationUtils::syncManyToMany($course, $relations, $relationMap);
    }

    // Aplicar búsqueda en múltiples campos
    private function applySearch($query, string $search) {
        /**
         * ¿Por qué búsqueda en múltiples campos?
         * Usuario no sabe en qué campo está la info que busca
         */
        return $query->where(function($q) use ($search) {
            $q->where('title', 'LIKE', "%{$search}%")
              ->orWhere('description', 'LIKE', "%{$search}%")
              ->orWhere('enrollment_requirements', 'LIKE', "%{$search}%")
              ->orWhere('certification_requirements', 'LIKE', "%{$search}%")
              ->orWhere('notes', 'LIKE', "%{$search}%")
              ->orWhere('duration', 'LIKE', "%{$search}%");
        });
    }

    // Aplicar filtros específicos
    private function applyFilters($query, array $filters) {
        /**
         * ¿Por qué filtros con whereHas?
         * Permite filtrar por relaciones M:M sin duplicar registros
         */

        // Filtro por fecha de creación específica o rango
        if (!empty($filters['creation_date'])) {
            $query->whereDate('creation_date', $filters['creation_date']);
        }
        if (!empty($filters['creation_date_from'])) {
            $query->whereDate('creation_date', '>=', $filters['creation_date_from']);
        }
        if (!empty($filters['creation_date_to'])) {
            $query->whereDate('creation_date', '<=', $filters['creation_date_to']);
        }

        // Filtro por fecha de inicio específica o rango
        if (!empty($filters['start_date'])) {
            $query->whereDate('start_date', $filters['start_date']);
        }
        if (!empty($filters['start_date_from'])) {
            $query->whereDate('start_date', '>=', $filters['start_date_from']);
        }
        if (!empty($filters['start_date_to'])) {
            $query->whereDate('start_date', '<=', $filters['start_date_to']);
        }

        // Filtro por múltiples áreas académicas
        if (!empty($filters['academic_areas']) && is_array($filters['academic_areas'])) {
            $query->whereHas('academicAreas', function($q) use ($filters) {
                $q->whereIn('academic_areas.id', $filters['academic_areas']);
            });
        }

        // Filtro por múltiples topics
        if (!empty($filters['topics']) && is_array($filters['topics'])) {
            $query->whereIn('topic_id', $filters['topics']);
        }

        // Filtro por duración exacta
        if (!empty($filters['duration'])) {
            $query->where('duration', 'LIKE', "%{$filters['duration']}%");
        }

        return $query;
    }

    //recursos
    public function streamResource(int $id): StreamedResponse
    {
        $curso = $this->getById($id);

        // Verificar permisos: solo admins pueden acceder a recursos de cursos archivados
        $user = request()->user();
        $isAdmin = $user && $user->role === 'admin';
        
        // Obtener el status actual del curso usando VersionService
        $versionService = app(\App\Services\VersionService::class);
        $version = $versionService->getById($curso->id, 'course');
        $cursoStatus = $version ? $version->status : null;
        
        // Si el usuario no es admin y el curso está archivado, denegar acceso
        if (!$isAdmin && $cursoStatus === 'archived') {
            abort(403, 'No tienes permiso para acceder a este recurso');
        }

        $filePath = $curso->foto;

        // Try new storage location first (local/private)
        if (Storage::disk('local')->exists($filePath)) {
            $mimeType = Storage::disk('local')->mimeType($filePath);
            return response()->stream(function () use ($filePath) {
                echo Storage::disk('local')->get($filePath);
            }, 200, [
                'Content-Type' => $mimeType,
                'Content-Disposition' => 'inline; filename="' . basename($filePath) . '"',
            ]);
        }

        // Backward compatibility: legacy public/uploads paths
        if (Storage::disk('public')->exists($filePath)) {
            $mimeType = Storage::disk('public')->mimeType($filePath);
            return response()->stream(function () use ($filePath) {
                echo Storage::disk('public')->get($filePath);
            }, 200, [
                'Content-Type' => $mimeType,
                'Content-Disposition' => 'inline; filename="' . basename($filePath) . '"',
            ]);
        }

        abort(404, 'Foto no encontrada.');
    }



}