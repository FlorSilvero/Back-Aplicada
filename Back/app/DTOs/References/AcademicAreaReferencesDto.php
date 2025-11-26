<?php

namespace App\DTOs\References;

use App\DTOs\ReferenceDtoInterface;
use Illuminate\Support\Collection;
use App\Models\AcademicArea;

/**
 * Class AcademicAreaReferencesDto
 * 
 * DTO que encapsula la información de referencias de un AcademicArea.
 * Contiene los diplomas, cursos y módulos que utilizan esta área académica.
 */

class AcademicAreaReferencesDto implements ReferenceDtoInterface, \JsonSerializable {
    public function __construct(
        private readonly int $id,
        private readonly string $title,
        private readonly array $diplomas,
        private readonly array $courses,
        private readonly array $modules,
        private readonly int $totalReferences
    ) {}

    // Crear un DTO desde el Modelo de AcademicArea
    public static function fromModel(AcademicArea $academicArea): self {

        if (!$academicArea instanceof AcademicArea) {
            throw new \InvalidArgumentException('Expected AcademicArea instance');
        }

        // Obtener diplomas que usan esta área académica
        $diplomas = $academicArea->diplomas()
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

        // Obtener cursos que usan esta área académica  
        $courses = $academicArea->courses()
            ->with(['versions' => function($query) {
                $query->whereIn('status', ['published', 'archived']);
            }])
            ->get()
            ->map(function($course) {
                // Obtener la versión actual del curso
                $currentVersion = null;
                if($course->relationLoaded('versions') && $course->versions->isNotEmpty()){
                    $currentVersion = $course->versions->where('status', 'published')->sortByDesc('created_at')->first();
                    if (!$currentVersion) {
                        $currentVersion = $course->versions->sortByDesc('created_at')->first();
                    }
                }
                
                return [
                    'id' => $course->id,
                    'title' => $course->title,
                    'status' => $currentVersion ? $currentVersion->status : null,
                ];
            })
            ->toArray();

        // Obtener módulos que usan esta área académica
        $modules = $academicArea->modules()
            ->with(['versions' => function($query) {
                $query->whereIn('status', ['published', 'archived']);
            }])
            ->get()
            ->map(function($module) {
                // Obtener la versión actual del módulo
                $currentVersion = null;
                if($module->relationLoaded('versions') && $module->versions->isNotEmpty()){
                    $currentVersion = $module->versions->where('status', 'published')->sortByDesc('created_at')->first();
                    if (!$currentVersion) {
                        $currentVersion = $module->versions->sortByDesc('created_at')->first();
                    }
                }
                
                return [
                    'id' => $module->id,
                    'title' => $module->title,
                    'status' => $currentVersion ? $currentVersion->status : null,
                ];
            })
            ->toArray();

        return new self(
            id: $academicArea->id,
            title: $academicArea->name,
            diplomas: $diplomas,
            courses: $courses,
            modules: $modules,
            totalReferences: count($diplomas) + count($courses) + count($modules)
        );
    }

    // Convertir el DTO a un array
    public function toArray(): array {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'diplomas' => $this->diplomas,
            'courses' => $this->courses,
            'modules' => $this->modules,
            'total_references' => $this->totalReferences,
            'summary' => [
                'diplomas_count' => count($this->diplomas),
                'courses_count' => count($this->courses),
                'modules_count' => count($this->modules),
                'total_count' => $this->totalReferences
            ]
        ];
    }

    // Mapear las entidades que hacen referencia al área académica
    private function mapEntities(Collection $entities): array {
        return $entities->map(function ($entity) {
            return [
                'id' => $entity->id,
                'title' => $entity->title,
            ];
        })->toArray();
    }

    public function getEntityId(): int
    {
        return $this->id;
    }

    public function getEntityTitle(): string
    {
        return $this->title;
    }

    public function getTotalReference(): int
    {
        return $this->totalReferences;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}