<?php

namespace App\Services;

use App\Models\Topic;
use App\Dtos\References\TopicReferencesDto;
use App\Traits\ReferencableTrait;
use App\Services\Contracts\BaseServiceInterface;
use Illuminate\Support\Facades\DB;

class TopicService implements BaseServiceInterface {

    // Incluir funcionalidades de referencias (getReferences)
    use ReferencableTrait;

    // Propiedades requeridas por ReferencableTrait
    protected string $modelClass = Topic::class;
    protected string $referenceDtoClass = TopicReferencesDto::class;


    // ====================================================
    // IMPLEMENTACIÓN DE : BaseVersionableServiceInterface
    // ====================================================

    // Listar todos los temas
    public function all() {
        return Topic::withCount(['diplomas', 'courses', 'modules'])->get();
    }

    // Obtener un tema por su id
    public function getById(int $id): Topic {
        return Topic::findOrFail($id);
    }

    // Crear un nuevo Tema
    public function create(array $data): Topic {

        return DB::transaction(function () use ($data){
            $topic = Topic::create($data);
            return $topic->fresh(); // <-- Refresca el modelo para obtener los datos más recientes
        });
    }

    // Función que actualiza un Topic existente
    public function update(int $id, array $data): Topic {

        $topic = $this->getById($id);

        return DB::transaction(function () use ($topic, $data){
            $topic->update($data);
            return $topic->fresh();
        });
    }

    // Eliminar un Tema
    public function delete(int $id): bool {
        
        $topic = $this->getById($id);
        return $topic->delete();
    }
}