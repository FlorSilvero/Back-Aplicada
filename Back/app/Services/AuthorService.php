<?php

namespace App\Services;

use App\Models\Author;
use App\Dtos\References\AuthorReferencesDto;
use App\Traits\{ReferencableTrait, NormalizesAuthorDataTrait};
use App\Services\Contracts\BaseServiceInterface;
use Illuminate\Support\Facades\DB;

class AuthorService implements BaseServiceInterface {
    // Incluir funcionalidades de referencias (getReferences)
    use ReferencableTrait;

    // Incluir normalización de datos
    use NormalizesAuthorDataTrait;

    // Propiedades requeridas por ReferencableTrait
    protected string $modelClass = Author::class;
    protected string $referenceDtoClass = AuthorReferencesDto::class;


    // ====================================================
    // IMPLEMENTACIÓN DE : BaseVersionableServiceInterface
    // ====================================================

    // Lista todos los autores
    public function all() {
        return Author::withCount(['diplomas', 'courses', 'modules'])->get();
    }

    // Busca un autor por ID
    public function getById(int $id): Author {
        return Author::findOrFail($id);
    }

    // Crea un autor
    public function create(array $data): Author {
        return DB::transaction(function () use ($data) {

            // Normalizar datos antes de crear
            $normalizedData = $this->normalizeAuthorData($data);
            
            $author = Author::create($normalizedData);
            return $author->fresh();
        });
    }

    // Actualiza un autor
    public function update(int $id, array $data): Author {
        $author = $this->getById($id);

        return DB::transaction(function () use ($author, $data) {

            // Normalizar datos antes de actualizar
            $normalizedData = $this->normalizeAuthorData($data);

            $author->update($normalizedData);
            return $author->fresh();
        });
    }

    // Elimina un autor
    public function delete(int $id): bool {
        $author = $this->getById($id);

        return $author->delete();
    }
}