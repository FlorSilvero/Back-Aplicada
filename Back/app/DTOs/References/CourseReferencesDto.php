<?php

namespace App\DTOs\References;

use App\DTOs\ReferenceDtoInterface;
use Illuminate\Support\Collection;
use App\Models\Course;

/**
 * Class CourseReferencesDto
 * 
 * DTO que encapsula la información de referencias de un Curso.
 * Contiene los diplomas que utilizan este curso.
 */

class CourseReferencesDto implements ReferenceDtoInterface, \JsonSerializable {

    public function __construct(
        private readonly int $id,        // ID del curso referenciado 
        private readonly string $title,  // Título del curso referenciado
        private readonly array $diplomas,      // Lista de diplomas que referencian el curso
        private readonly int $totalReferences    // Total de diplomas que referencian el curso
    ) {}


    // Crear DTO desde un Modelo Course
    public static function fromModel(Course $course): self {

        if (!$course instanceof Course) {
            throw new \InvalidArgumentException('Expected Course instance');
        }
        
        // Cargar diplomas con sus relaciones necesarias
        $diplomas = $course->diplomas()
            ->with(['versions' => function($query) {
                $query->whereIn('status', ['published', 'archived']);
            }])
            ->get()
            ->map(function($diploma) {
                // Obtener la versión actual del diploma
                $currentVersion = null;
                if($diploma->relationLoaded('versions') && $diploma->versions->isNotEmpty()){
                    $currentVersion = $diploma->versions->where('status', 'published')->sortByDesc('created_at')->first();
                    if (!$currentVersion) {
                        $currentVersion = $diploma->versions->sortByDesc('created_at')->first();
                    }
                }
                
                return [
                    'id' => $diploma->id,
                    'title' => $diploma->title,
                    'status' => $currentVersion ? $currentVersion->status : null,
                ];
            })
            ->toArray();

        return new self(
            id: $course->id,
            title: $course->title,
            diplomas: $diplomas,
            totalReferences: count($diplomas)
        );
    }

    // Convierte el DTO a un array estructurado
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'diplomas' => $this->diplomas,
            'total_references' => $this->totalReferences,
            'summary' => [
                'diplomas_count' => count($this->diplomas),
                'total_count' => $this->totalReferences
            ]
        ];  
    }


    public function getEntityId(): int {
        return $this->id;
    }

    public function getEntityTitle(): string {
        return $this->title;
    }

    public function getTotalReference(): int {
        return $this->totalReferences;
    }

    public function jsonSerialize(): array {
        return $this->toArray();
    }
}