<?php

namespace App\Services;

use App\Models\Material;
use App\Services\Contracts\StreamableServiceInterface;
use App\DTOs\References\MaterialReferencesDto;
use App\Utils\{FileUtils, FormDataUtils};
use App\Traits\{FileHandlingTrait, ValidationTrait, ReferencableTrait, ChecksUrlStatusTrait};
use Illuminate\Support\Facades\{Storage, DB};
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class MaterialService implements StreamableServiceInterface {

    // Traits para el manejo de archivos, validaciones y referencias
    use FileHandlingTrait, ValidationTrait, ReferencableTrait, ChecksUrlStatusTrait;

    const MaterialRelations = ['modules', 'courses', 'diplomas'];

    // Propiedades requeridas por ReferencableTrait
    protected string $modelClass = Material::class;
    protected string $referenceDtoClass = MaterialReferencesDto::class;

    protected AdvancedSearchService $searchService;

    public function __construct(AdvancedSearchService $searchService) {
        $this->searchService = $searchService;
    }


    public function verifyUrls(bool $onlyOld = true): array {
        return $this->checkMaterialUrls($onlyOld);
    }


    // ====================================================
    // IMPLEMENTACIÓN DE : BaseServiceInterface (vía herencia)
    // ====================================================

    // Listado de Materiales
    public function all(){
        return Material::all();
    }


    // Obtener un material por su id
    public function getById(int $id): Material {
        return Material::findOrFail($id);
    }


    /**
     * Crear un nuevo material
     * El controlador pasa el archivo en $data['resource'] si existe
     */
    public function create(array $data): Material {
        return DB::transaction(function () use ($data) {
            // Manejar archivo si existe (controlador ya lo pasó en $data)
            if (isset($data['resource']) && $data['resource']) {
                $data['resource_url'] = FileUtils::storeFile($data['resource'], 'local', 'materials');
                unset($data['resource']); // Limpiar el archivo del array
            }

            // Generar slug único si no viene
            if (empty($data['slug'])) {
                $data['slug'] = $this->generateSlug($data['title']);
            }

            $material = Material::create($data);

            // Invalidar caché de búsquedas
            $this->searchService->clearSearchCache();

            return $material;
        });
    }


    /**
     * Actualizar un material existente
     * El controlador pasa el archivo en $data['resource'] si existe
     */
    public function update(int $id, array $data): Material {
        $material = $this->getById($id);
        
        return DB::transaction(function () use ($material, $data) {
            // Manejar archivo si existe
            if (isset($data['resource']) && $data['resource']) {
                // Eliminar archivo anterior
                FileUtils::deleteFile($material->resource_url);
                $data['resource_url'] = FileUtils::storeFile($data['resource'], 'local', 'materials');
                unset($data['resource']); // Limpiar el archivo del array
            }

            // Si se actualiza el título, generar nuevo slug
            if (isset($data['title']) && $data['title'] !== $material->title) {
                $data['slug'] = $this->generateSlug($data['title'], $material->id);
            }
            
            $material->update($data);

            // Invalidar caché de búsquedas
            $this->searchService->clearSearchCache();

            return $material->fresh();
        });
    }


    // Eliminar un material especifico
    public function delete(int $id): bool {
        $material = $this->getById($id);
        
        return DB::transaction(function () use ($material) {
            // Eliminar archivo si existe
            if ($material->resource_url) {
                FileUtils::deleteFile($material->resource_url);
            }
            
            $result = $material->delete();

            // Invalidar caché de búsquedas
            $this->searchService->clearSearchCache();

            return $result;
        });
    }


    // Obtener el formulario de datos para la creación
    public function getFormData(): array {
        return FormDataUtils::getBasicFormData();
    }

    // Obtener el formulario de datos para la edición
    public function getEditFormData(Material $material): array {
        return FormDataUtils::getEditFormData($material, [
            'modules' => 'modules',
        ]);
    }



    // ====================================================
    // IMPLEMENTACIÓN DE : StreamableServiceInterface
    // ====================================================

    // Stream de un recurso
    public function streamResource(int $id): StreamedResponse {
        $material = $this->getById($id);

        if (!$material->resource_url || !Storage::disk('local')->exists($material->resource_url)) {
            abort(404, 'Resource not found');
        }

        $filePath = $material->resource_url;
        $mimeType = Storage::disk('local')->mimeType($filePath);

        return Storage::disk('local')->response($filePath, basename($filePath), [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . basename($filePath) . '"',
        ]);
    }



    // ====================================================
    // IMPLEMENTACIÓN DE : PaginableServiceInterface (vía herencia)
    // ====================================================

    public function paginated(
        int $perPage = 15,
        ?string $search = null,
        string $sortBy = 'created_at',
        string $sortDirection = 'desc',
        array $filters = []
    ): LengthAwarePaginator {
        $perPage = $this->validatePerPage($perPage);
        $allowedSortFields = ['id', 'title', 'format', 'created_at', 'updated_at'];
        $sortBy = $this->validateSortBy($sortBy, $allowedSortFields);
        $sortDirection = $this->validateSortDirection($sortDirection);

        $query = Material::with(self::MaterialRelations);

        if (!empty($search)) {
            $query = $this->applySearch($query, $search);
        }

        if (!empty($filters)) {
            // Debug: Log de filtros aplicados (solo en desarrollo)
            if (config('app.debug') && !empty($filters['format'])) {
                \Log::debug('Material filter format', [
                    'requested_format' => $filters['format'],
                    'all_formats_in_db' => Material::select('format')->distinct()->pluck('format')->toArray(),
                ]);
            }
            $query = $this->applyFilters($query, $filters);
        }

        $query->orderBy($sortBy, $sortDirection);

        return $query->paginate($perPage);
    }


    public function search(string $query, string $type = 'combined', array $options = []): \Illuminate\Support\Collection {
        $advanced = app(\App\Services\AdvancedSearchService::class);
        $options['entity_type'] = 'materials';
        $options['search_type'] = $type;
        return $advanced->searchEntity('materials', $query, $options);
    }



    // ====================================================
    // MÉTODOS AUXILIARES PRIVADOS
    // ====================================================

    private function applySearch($query, string $search): \Illuminate\Database\Eloquent\Builder {
        return $query->where(function($q) use ($search) {
            $q->where('title', 'ILIKE', "%{$search}%")
              ->orWhere('description', 'ILIKE', "%{$search}%")
              ->orWhere('format', 'ILIKE', "%{$search}%");
        });
    }


    private function applyFilters($query, array $filters): \Illuminate\Database\Eloquent\Builder {
        if (!empty($filters['format'])) {
            $formatValue = trim($filters['format']);
            $formatLower = strtolower($formatValue);
            
            // Debug: Log de valores en BD cuando se filtra por formato (solo en desarrollo)
            if (config('app.debug')) {
                $allFormats = Material::select('format')->distinct()->pluck('format')->toArray();
                \Log::debug('Material format filter', [
                    'requested_format' => $formatValue,
                    'requested_format_lower' => $formatLower,
                    'all_formats_in_db' => $allFormats,
                    'matching_formats' => array_filter($allFormats, function($f) use ($formatLower) {
                        return strpos(strtolower(trim($f)), $formatLower) !== false || 
                               strpos($formatLower, strtolower(trim($f))) !== false;
                    }),
                ]);
            }
            
            // Los valores en la BD son: "PDF", "Video", "Enlace", "Imagen"
            // Usar comparación case-insensitive con TRIM para todos los formatos
            // Esto maneja variaciones de mayúsculas/minúsculas y espacios
            $query->whereRaw('LOWER(TRIM(materials.format)) = LOWER(?)', [$formatValue]);
        }
        
        if (!empty($filters['module_id'])) {
            $query->whereHas('modules', function($q) use ($filters) {
                $q->where('modules.id', $filters['module_id']);
            });
        }
        
        if (!empty($filters['date_from'])) {
            $query->where('materials.created_at', '>=', $filters['date_from']);
        }
        
        if (!empty($filters['date_to'])) {
            $query->where('materials.created_at', '<=', $filters['date_to']);
        }
        
        return $query;
    }

    private function generateSlug(string $title, ?int $excludeId = null): string {
        $baseSlug = \Illuminate\Support\Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;

        $query = Material::where('slug', $slug);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        while ($query->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
            
            $query = Material::where('slug', $slug);
            if ($excludeId) {
                $query->where('id', '!=', $excludeId);
            }
        }

        return $slug;
    }

}
