<?php

namespace App\Services;

use App\Models\Module;
use App\Services\VersionService;
use App\Services\Contracts\{ ReferencableServiceInterface, PaginableServiceInterface, BaseVersionableServiceInterface};
use App\DTOs\{ReferenceDtoInterface, References\ModuleReferencesDto};
use App\Utils\{FileUtils, RelationUtils, FormDataUtils, DataPreparationUtils, QueryBuilderUtils};
use App\Traits\{FileHandlingTrait, ValidationTrait, VersionTrait, ReferencableTrait};
use Illuminate\Support\Facades\{Storage, DB};
use Illuminate\Database\Eloquent\{Collection, Builder, Model};
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ModuleService implements BaseVersionableServiceInterface, PaginableServiceInterface {
    
    use FileHandlingTrait, ValidationTrait, VersionTrait, ReferencableTrait;

    const ModuleRelations = ['authors', 'academicAreas', 'topic', 'materials', 'versions'];

    // Propiedades requeridas por ReferencableTrait
    protected string $modelClass = Module::class;
    protected string $referenceDtoClass = ModuleReferencesDto::class;

    protected AdvancedSearchService $searchService;

    public function __construct(VersionService $versionService, AdvancedSearchService $searchService) {
        $this->setVersionService($versionService);
        $this->searchService = $searchService;
    }



    // ====================================================
    // IMPLEMENTACIÓN DE : BaseVersionableServiceInterface
    // ====================================================

    // Buscar un modulo por su ID
    public function getById(int $id): Module {
        return Module::with(self::ModuleRelations)
            ->findOrFail($id);
    }

    // Obtener un modulo por su status
    public function getByStatus(string $status): Collection {
        $modules = $this->buildModulesQueryByStatus($status)->get();
        return $modules;
    }

    // Crear un Modulo como raiz o descendiente
    public function create(array $data, ?int $parentId = null): Module {

        return DB::transaction(function () use ($data, $parentId) {
            // Claves de relaciones comunes
            $relationKeys = ['academic_areas', 'authors', 'materials'];

            // Preparar datos y relaciones
            $prepared = DataPreparationUtils::prepareForCreate(
                $data,
                $relationKeys,
                hasTopic: true,
                hasFile: true
            );

            // Crear el módulo
            $module = Module::create($prepared['entityData']);
            $this->syncRelations($module, $prepared['relations']);

            // Crear versión raíz o hija según corresponda
            if ($parentId) {
                $this->createChildVersion(
                    'module',
                    $module->id,
                    $parentId,
                    $data['status'] ?? 'published'
                );
            } else {
                $this->createRootVersion(
                    'module',
                    $module->id,
                    $data['status'] ?? 'published'
                );
            }

            // Invalidar caché de búsquedas
            $this->searchService->clearSearchCache();

            return $module->load(self::ModuleRelations);
        });
    }


    // Obtener el historial de versiones de un módulo (Árbol completo)
    public function getVersionHistory(int $id): Collection{
        $relations = self::ModuleRelations;

        return $this->getEntityVersionHistory(
            'module',
            Module::class,
            $id,
            $relations
        );
    }


    // Actualiza módulo con relaciones y foto (si se envia)
    /**
     * Update only the status of a module
     * 
     * This method allows updating only the status without requiring all other fields.
     * Useful for archiving/restoring operations from list views.
     */
    public function updateStatus(int $id, string $status): Module {
        return DB::transaction(function () use ($id, $status) {
            $module = $this->getById($id);
            
            if (!$module) {
                throw new ModelNotFoundException("No se encontró el módulo con ID {$id}");
            }

            // El status se maneja a través del sistema de versiones, no directamente en la tabla modules
            // Actualizar el status de versión (esto es lo que realmente controla el status)
            $this->updateEntityStatus('module', $id, $status);

            // Invalidar caché de búsquedas
            $this->searchService->clearSearchCache();

            return $module->fresh(self::ModuleRelations);
        });
    }

    public function update(int $id, array $data): Module{
        return DB::transaction(function () use ($id, $data) {
            $module = $this->getById($id);

            if (!$module) {
                throw new ModelNotFoundException("No se encontró el módulo con ID {$id}");
            }

            // Preparar datos y relaciones (módulo usa topic_id belongsTo, no topics M:M)
            $relationKeys = ['academic_areas', 'authors', 'materials'];
            $prepared = DataPreparationUtils::prepareForUpdate($data, $relationKeys, hasTopic: true);

            // Manejar foto si se proporciona una nueva
            if (isset($data['foto']) && $data['foto']) {
                FileUtils::deleteFile($module->foto);
                $prepared['entityData']['foto'] = FileUtils::storeFile($data['foto']);
            }

            // Actualizar módulo
            $module->update($prepared['entityData']);
            $this->syncRelations($module, $prepared['relations']);

            // Manejo del cambio de estado de versión
            if (isset($data['status'])) {
                $this->updateEntityStatus(
                    'module',
                    $id,
                    $data['status']
                );
            }

            // Invalidar caché de búsquedas
            $this->searchService->clearSearchCache();

            return $module->load(self::ModuleRelations);
        });
    }

    // Elimina el módulo
    public function delete(int $id): bool {
        return DB::transaction(function () use ($id) {
            $module = $this->getById($id);

            // Eliminar foto si existe
            FileUtils::deleteFile($module->foto);

            $result = $module->delete();

            // Invalidar caché de búsquedas
            $this->searchService->clearSearchCache();

            return $result;
        });
    }

    // Datos para formularios (create/edit)
    public function getFormData(): array {
        return FormDataUtils::getBasicFormData();
    }

    // Datos para formulario de edición
    public function getEditFormData(Model $module): array {
        $relationMap = [
            'selectedMaterials' => 'materials',
            'selectedAuthors' => 'authors',
            'selectedAreas' => 'academicAreas'
        ];
    
        $formData = FormDataUtils::getEditFormData($module, $relationMap);
        
        // Agregar topic_id manualmente ya que es belongsTo
        $formData['selectedTopic'] = $module->topic_id ?: '';
        
        return $formData;
    }


    // ================================================
    // IMPLEMENTACIÓN DE : PaginableServiceInterface
    // ================================================

    // Listado paginado de módulos con búsqueda, orden y filtros
    public function paginated(
        int $perPage = 15,
        ?string $search = null,
        string $sortBy = 'created_at',
        string $sortDirection = 'desc',
        array $filters = []
    ): LengthAwarePaginator {
        // Validar los parametros por seguridad
        $perPage = $this->validatePerPage($perPage);
        $allowedSortFields = ['title', 'created_at', 'creation_date', 'updated_at', 'description'];
        $sortBy = $this->validateSortBy($sortBy, $allowedSortFields);
        $sortDirection = $this->validateSortDirection($sortDirection);

        // Extraer status de filtros si existe
        $status = isset($filters['status']) ? strtolower(trim($filters['status'])) : null;

        // Construir query base según el status
        $query = $this->buildModulesQueryByStatus($status);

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

    // Busqueda de Modulos (delegada a AdvancedSearchService)
    public function search(string $query, string $type = 'combined', array $options = []): \Illuminate\Support\Collection {

        $advanced = app(\App\Services\AdvancedSearchService::class);

        // Configurar opciones específicas para módulos
        $options['entity_type'] = 'modules';
        $options['search_type'] = $type;

        $raw = $advanced->searchEntity('modules', $query, $options);

        // Mapear resultados crudos a incluir relaciones del modelo si es necesario (o mantener arreglos)
        return $raw;
    }




    // ============================================
    //              MÉTODOS PRIVADOS
    // ============================================

    // Construir query base de módulos según el status de versión
    private function buildModulesQueryByStatus(?string $status): Builder {
        $relations = self::ModuleRelations;
        
        return QueryBuilderUtils::buildQueryByStatus(
            $this->versionService,
            Module::class,
            'module',
            $status,
            $relations
        );
    }

    // Sincroniza relaciones M:M con arrays de IDs
    private function syncRelations(Module $module, array $relations): void {
        $relationMap = [
            'academic_areas' => 'academicAreas',
            'authors' => 'authors',
            'materials' => 'materials'
        ];
    
        RelationUtils::syncManyToMany($module, $relations, $relationMap);
    }

    // Aplicar búsqueda en múltiples campos
    private function applySearch($query, string $search) {
        /**
         * ¿Por qué búsqueda en múltiples campos?
         * Usuario no sabe en qué campo está la info que busca
         */
        return $query->where(function($q) use ($search){
            $q->where('title', 'LIKE', "%{$search}%")
              ->orWhere('description', 'LIKE', "%{$search}%")
              ->orWhere('notes', 'LIKE', "%{$search}%");
        });
    }

    // Aplicar filtros específicos
    private function applyFilters($query, array $filters) {
        /**
         * ¿Por qué filtros con whereHas?
         * Permite filtrar por relaciones M:M sin duplicar registros
         */

        // Filtro por autor específico
        if (!empty($filters['author_id'])) {
            $query->whereHas('authors', function($q) use ($filters) {
                $q->where('authors.id', $filters['author_id']);
            });
        }
        
        // Filtro por área académica
        if (!empty($filters['academic_area_id'])) {
            $query->whereHas('academicAreas', function($q) use ($filters) {
                $q->where('academic_areas.id', $filters['academic_area_id']);
            });
        }
        
        // Filtro por tópico
        if (!empty($filters['topic_id'])) {
            $query->where('topic_id', $filters['topic_id']);
        }
        
        return $query;
    }

    // Stream de la foto del módulo
    public function streamResource(int $id): StreamedResponse
    {
        $module = $this->getById($id);

        // Verificar permisos: solo admins pueden acceder a recursos de módulos archivados
        $user = request()->user();
        $isAdmin = $user && $user->role === 'admin';
        
        // Obtener el status actual del módulo usando VersionService
        $versionService = app(\App\Services\VersionService::class);
        $version = $versionService->getById($module->id, 'module');
        $moduleStatus = $version ? $version->status : null;
        
        // Si el usuario no es admin y el módulo está archivado, denegar acceso
        if (!$isAdmin && $moduleStatus === 'archived') {
            abort(403, 'No tienes permiso para acceder a este recurso');
        }

        $filePath = $module->foto;

        if (empty($filePath)) {
            abort(404, 'Foto no encontrada.');
        }

        // Try public disk first (default storage for modules)
        if (Storage::disk('public')->exists($filePath)) {
            $mimeType = Storage::disk('public')->mimeType($filePath);
            return response()->stream(function () use ($filePath) {
                echo Storage::disk('public')->get($filePath);
            }, 200, [
                'Content-Type' => $mimeType,
                'Content-Disposition' => 'inline; filename="' . basename($filePath) . '"',
            ]);
        }

        // Backward compatibility: try local disk
        if (Storage::disk('local')->exists($filePath)) {
            $mimeType = Storage::disk('local')->mimeType($filePath);
            return response()->stream(function () use ($filePath) {
                echo Storage::disk('local')->get($filePath);
            }, 200, [
                'Content-Type' => $mimeType,
                'Content-Disposition' => 'inline; filename="' . basename($filePath) . '"',
            ]);
        }

        abort(404, 'Foto no encontrada.');
    }

}