<?php
namespace App\Services;

use App\Models\AcademicArea;
use App\DTOs\References\AcademicAreaReferencesDto;
use App\Traits\ReferencableTrait;
use Illuminate\Database\Eloquent\Collection;
use App\Services\Contracts\BaseServiceInterface;
use Illuminate\Support\Facades\DB;

class AcademicAreaService implements BaseServiceInterface {

    // // Incluir funcionalidades de referencias (getReferences)
    // use ReferencableTrait;
    
    // Propiedades requeridas por ReferencableTrait
    protected string $modelClass = AcademicArea::class;
    protected string $referenceDtoClass = \App\DTOs\References\AcademicAreaReferencesDto::class;


    // ====================================================
    // IMPLEMENTACIÓN DE : BaseVersionableServiceInterface
    // ====================================================
    
    
    // Listar Áreas academicas
    public function all() {
        return AcademicArea::withCount(['diplomas', 'courses', 'modules'])->get();
    }

    // Obtener un Área académica por su id
    public function getById(int $id): AcademicArea {
        return AcademicArea::findOrFail($id);
    }
    
    // Crear una nueva área académica
    public function create(array $data): AcademicArea {
        return DB::transaction(function () use ($data) {
            // Trim whitespace from name
            $data['name'] = trim($data['name']);
            
            // Verifico que el area academica sea unica en la Base de datos
            $existe = AcademicArea::where('name', $data['name'])->first();
            if ($existe) {
                throw new \Exception("El área académica ya existe.");
            }

            return AcademicArea::create($data);
        });
    }

    // Actualizar un área académica
    public function update(int $id, array $data): AcademicArea {
        
        $academicArea = $this->getById($id);
        
        return DB::transaction(function () use ($academicArea, $id, $data) {
            // Trim whitespace from name
            $data['name'] = trim($data['name']);

            // Verifico que el area academica sea unica en la Base de datos
            $existe = AcademicArea::where('name', $data['name'])->where('id', '!=', $id)->first();
            if ($existe) {
                throw new \Exception("El área académica ya existe.");
            }

            $academicArea->update($data);

            return $academicArea->fresh();
        });
    }

    // Eliminar un área académica
    public function delete(int $id): bool {
        $academicArea = $this->getById($id);

        return DB::transaction(function () use ($academicArea) {
            // Verificar si el área académica está asociada a algún curso
            $hasRelations = $academicArea->diplomas()->count() > 0 ||
                           $academicArea->courses()->count() > 0 ||
                           $academicArea->modules()->count() > 0;

            if ($hasRelations) {
                throw new \Exception("No se puede eliminar el área académica porque está asociada a otros registros.");
            }

            return $academicArea->delete();
        });
    }

    // Obtener las referencias de un área académica
    public function getReferences(int $id): AcademicAreaReferencesDto {
        $academicArea = $this->getById($id);

        return AcademicAreaReferencesDto::fromModel($academicArea);
    }
}