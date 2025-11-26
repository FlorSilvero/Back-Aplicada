<?php

namespace App\Services;

use App\Models\Diploma;
use App\Services\VersionService;
use App\Utils\{FileUtils, RelationUtils, FormDataUtils, DataPreparationUtils, QueryBuilderUtils};
use App\Traits\{FileHandlingTrait, ValidationTrait, VersionTrait};
use App\Services\Contracts\{ ReferencableServiceInterface, PaginableServiceInterface, BaseVersionableServiceInterface};
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\{Storage, DB};
use Illuminate\Database\Eloquent\{ModelNotFoundException, Builder, Model, Collection};
use Symfony\Component\HttpFoundation\StreamedResponse;



class DiplomaService implements BaseVersionableServiceInterface, PaginableServiceInterface {

    // Traits para manejo de archivos, validación y versiones
    use FileHandlingTrait, ValidationTrait, VersionTrait;

    const DiplomaRelations = ['courses.versions', 'modules.versions', 'materials', 'authors', 'academicAreas', 'topic', 'versions'];

    protected AdvancedSearchService $searchService;

    public function __construct(VersionService $versionService, AdvancedSearchService $searchService) {
        $this->setVersionService($versionService);
        $this->searchService = $searchService;
    }

    //Función para encontrar un diploma por su ID
    public function find($id): Diploma{
        return Diploma::with(['academicAreas', 'topic', 'authors', 'courses', 'materials', 'modules', 'versions'])
            ->findOrFail($id);
    }


    // ====================================================
    // IMPLEMENTACIÓN DE : BaseVersionableServiceInterface
    // ====================================================

    // Obtener un diploma por su ID
    public function getById($id): Diploma {
        return Diploma::with(self::DiplomaRelations)
            ->findOrFail($id);
    }

    // Obtener un diploma por su status (publicado/archivado)
    public function getByStatus(string $status): \Illuminate\Database\Eloquent\Collection {
        $diplomas = $this->buildDiplomasQueryByStatus($status)->get();
        return $diplomas;
    }

    // Crear un nuevo diploma (raíz o hijo)
    public function create(array $data, ?int $parentId = null): Diploma {
        return DB::transaction(function () use ($data, $parentId) {
            
            // Preparar datos y relaciones
            $relationKeys = ['academic_areas', 'authors', 'courses', 'modules', 'materials'];
            $prepared = DataPreparationUtils::prepareForCreate($data, $relationKeys, hasTopic: true, hasFile: false);
            
            // Manejar topic_id manualmente (viene como 'topic' en el request)
            if (isset($data['topic'])) {
                $prepared['entityData']['topic_id'] = $data['topic'];
            }

            // Store foto in private/diplomas on local disk if provided
            if (!empty($data['foto'])) {
                $prepared['entityData']['foto'] = FileUtils::storeFile($data['foto'], 'local', 'diplomas');
            } elseif (!empty($data['cover_url'])) {
                // Si viene cover_url (clonación), copiar la foto existente
                $prepared['entityData']['foto'] = FileUtils::copyFile($data['cover_url'], 'local', 'diplomas');
            }

            // Crear diploma Base
            $diploma = Diploma::create($prepared['entityData']);
            $this->syncRelations($diploma, $prepared['relations']);

            if ($parentId) {
                // Crear versión hija
                $this->createChildVersion(
                    'diploma',
                    $diploma->id,
                    $parentId,
                    $data['status'] ?? 'published'
                );
            } else {
                // Crear primera versión
                $this->createRootVersion(
                    'diploma',
                    $diploma->id,
                    $data['status'] ?? 'published'
                );
            }

            // Invalidar caché de búsquedas
            $this->searchService->clearSearchCache();

            return $diploma->load(self::DiplomaRelations);
        });
    }

    
    // Obtener el historial de versiones de un diploma
    public function getVersionHistory(int $id): \Illuminate\Database\Eloquent\Collection {
        $relations = self::DiplomaRelations;

        return $this->getEntityVersionHistory(
            'diploma',
            Diploma::class,
            $id,
            $relations
        );
    }


    //Función para actualizar un diploma existente
    /**
     * Update only the status of a diploma
     * 
     * This method allows updating only the status without requiring all other fields.
     * Useful for archiving/restoring operations from list views.
     */
    public function updateStatus($id, string $status): Diploma {
        return DB::transaction(function () use ($id, $status) {
            $diploma = $this->getById($id);
            
            if (!$diploma) {
                throw new ModelNotFoundException("No se encontró el diploma con ID {$id}");
            }

            // El status se maneja a través del sistema de versiones, no directamente en la tabla diplomas
            // Actualizar el status de versión (esto es lo que realmente controla el status)
            $this->updateEntityStatus('diploma', $id, $status);

            // Invalidar caché de búsquedas
            $this->searchService->clearSearchCache();

            return $diploma->fresh(self::DiplomaRelations);
        });
    }

    public function update($id, array $data): Diploma {
        return DB::transaction(function () use ($id, $data) {
            $diploma = $this->getById($id);
            
            if (!$diploma) {
                throw new ModelNotFoundException("No se encontró el diploma con ID {$id}");
            }

            // Preparar datos y relaciones
            $relationKeys = ['academic_areas', 'authors', 'courses', 'modules', 'materials'];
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
                    FileUtils::deleteFile($diploma->foto, 'local');
                    $prepared['entityData']['foto'] = FileUtils::storeFile($data['foto'], 'local', 'diplomas');
                } else {
                    // Remove existing if explicit empty/null passed
                    FileUtils::deleteFile($diploma->foto, 'local');
                    $prepared['entityData']['foto'] = null;
                }
            }

            // Actualizar diploma
            $diploma->update($prepared['entityData']);
            $this->syncRelations($diploma, $prepared['relations']);

            // Manejo del cambio de estado de versión
            if (isset($data['status'])) {
                $this->updateEntityStatus(
                    'diploma',
                    $id,
                    $data['status']
                );
            }

            // Invalidar caché de búsquedas
            $this->searchService->clearSearchCache();

            return $diploma->load(self::DiplomaRelations);
        });
    }


    //Función para eliminar un diploma
    public function delete($id) : bool {
        return DB::transaction(function () use ($id) {
            $diploma = $this->getById($id);

            // Eliminar foto si existe
            FileUtils::deleteFile($diploma->foto);

            $result = $diploma->delete();

            // Invalidar caché de búsquedas
            $this->searchService->clearSearchCache();

            return $result;
        });
    }

    public function getFormData(): array {
        return FormDataUtils::getBasicFormData();
    }

    public function getEditFormData($diploma): array {
        $relationMap = [
            'selectedCourses' => 'courses',
            'selectedModules' => 'modules',
            'selectedMaterials' => 'materials',
            'selectedAuthors' => 'authors',
            'selectedAreas' => 'academicAreas',
        ];
    
        $formData = FormDataUtils::getEditFormData($diploma, $relationMap);
        
        // Agregar topic_id manualmente ya que es belongsTo
        $formData['selectedTopic'] = $diploma->topic_id ?: '';
        
        return $formData;
    }


    // ================================================
    // IMPLEMENTACIÓN DE : PaginableServiceInterface
    // ================================================

    // Listado paginado de diplomas con búsqueda, orden y filtros
    public function paginated(
        int $perPage = 15,
        ?string $search = null,
        string $sortBy = 'created_at',
        string $sortDirection = 'desc',
        array $filters = []
    ): \Illuminate\Contracts\Pagination\LengthAwarePaginator {
        // Validar los parametros por seguridad
        $perPage = $this->validatePerPage($perPage);
        $allowedSortFields = ['title', 'created_at', 'creation_date', 'start_date', 'updated_at', 'description', 'duration'];
        $sortBy = $this->validateSortBy($sortBy, $allowedSortFields);
        $sortDirection = $this->validateSortDirection($sortDirection);

        /**
         * Construir query base según el filtro de status
         */
        $status = isset($filters['status']) ? strtolower(trim($filters['status'])) : null;

        // Construir query base según el status
        $query = $this->buildDiplomasQueryByStatus($status);

        // Aplicar la busqueda si existe
        if(!empty($search)){
            $query = $this->applySearch($query, $search);
        }

        // Aplicar filtros (excluyendo 'status' ya que se manejó arriba)
        $filtersWithoutStatus = array_diff_key($filters, ['status' => '']);
        if (!empty($filtersWithoutStatus)) {
            $query = $this->applyFilters($query, $filtersWithoutStatus);
        }

        $query = $query->orderBy($sortBy, $sortDirection);

        return $query->paginate($perPage);
    }

    // Busqueda de Diplomas (delegada a AdvancedSearchService)
    public function search(string $query, string $type = 'combined', array $options = []): \Illuminate\Support\Collection {
        $advanced = app(\App\Services\AdvancedSearchService::class);

        // For modules we may want only published by default:
        $options['entity_type'] = 'diploma';
        $options['search_type'] = $type;

        $raw = $advanced->searchEntity('diploma', $query, $options);

        // map raw results to include model relations if needed (or keep arrays)
        return $raw;
    }




    // ============================================
    //              MÉTODOS PRIVADOS
    // ============================================

    // Construir query base de diplomas según el status de la versión
    private function buildDiplomasQueryByStatus(?string $status): Builder {
        $relations = self::DiplomaRelations;
        
        return QueryBuilderUtils::buildQueryByStatus(
            $this->versionService,
            Diploma::class,
            'diploma',
            $status,
            $relations
        );
    }


    private function syncRelations($diploma, $relations): void {
        $relationMap = [
            'courses' => 'courses',
            'modules' => 'modules',
            'materials' => 'materials',
            'authors' => 'authors',
            'academic_areas' => 'academicAreas',
        ];
    
        RelationUtils::syncManyToMany($diploma, $relations, $relationMap);
    }


    // Aplicar búsqueda en múltiples campos
    private function applySearch($query, string $search) {
        /**
         * ¿Por qué búsqueda en múltiples campos?
         * Usuario no sabe en qué campo está la info que busca
         */
        return $query->where(function($q) use ($search) {
            $q->where('title', 'LIKE', "%{$search}%")
              ->orWhere('introduction', 'LIKE', "%{$search}%")
              ->orWhere('duration', 'LIKE', "%{$search}%")
              ->orWhere('description', 'LIKE', "%{$search}%")
              ->orWhere('contenido', 'LIKE', "%{$search}%")
              ->orWhere('enrollment_requirements', 'LIKE', "%{$search}%")
              ->orWhere('certification_requirements', 'LIKE', "%{$search}%")
              ->orWhere('notes', 'LIKE', "%{$search}%");
        });
    }

    // Aplicar filtros específicos
    private function applyFilters($query, array $filters) {
        /**
         * ¿Por qué filtros con whereHas?
         * Permite filtrar por relaciones M:M sin duplicar registros
         */
         
        // Filtros por fecha de creación
        if (!empty($filters['creation_date'])) {
            $query->whereDate('creation_date', $filters['creation_date']);
        }
        if (!empty($filters['creation_date_from'])) {
            $query->whereDate('creation_date', '>=', $filters['creation_date_from']);
        }
        if (!empty($filters['creation_date_to'])) {
            $query->whereDate('creation_date', '<=', $filters['creation_date_to']);
        }
        
        // Filtros por fecha de inicio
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
    public function toResource($data)
    {
        $resourceClass = \App\Http\Resources\DiplomaResource::class;

        if (!class_exists($resourceClass)) {
            // Fallback: return raw data/array so controller continues working
            return $data;
        }

        // If paginator
        if ($data instanceof \Illuminate\Pagination\LengthAwarePaginator || $data instanceof \Illuminate\Contracts\Pagination\Paginator) {
            return \App\Http\Resources\DiplomaResource::collection($data);
        }

        // If collection
        if ($data instanceof \Illuminate\Database\Eloquent\Collection) {
            return \App\Http\Resources\DiplomaResource::collection($data);
        }

        // Single model
        return new \App\Http\Resources\DiplomaResource($data);
    }

    public function streamResource(int $id): StreamedResponse
    {
        $diploma = $this->find($id);

        // Verificar permisos: solo admins pueden acceder a recursos de diplomas archivados
        $user = request()->user();
        $isAdmin = $user && $user->role === 'admin';
        
        // Obtener el status actual del diploma usando VersionService
        $versionService = app(\App\Services\VersionService::class);
        $version = $versionService->getById($diploma->id, 'diploma');
        $diplomaStatus = $version ? $version->status : null;
        
        // Si el usuario no es admin y el diploma está archivado, denegar acceso
        if (!$isAdmin && $diplomaStatus === 'archived') {
            abort(403, 'No tienes permiso para acceder a este recurso');
        }

        $filePath = $diploma->foto;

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