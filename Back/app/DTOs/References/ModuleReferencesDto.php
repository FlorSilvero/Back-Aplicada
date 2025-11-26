<?php

namespace App\DTOs\References;

use App\DTOs\ReferenceDtoInterface;
use App\Models\Module;

/**
 * Class ModuleReferencesDto
 * 
 * DTO que encapsula la información de referencias de un Módulo.
 * Contiene los cursos y diplomas que utilizan este módulo.
 */

class ModuleReferencesDto implements ReferenceDtoInterface, \JsonSerializable {
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly array $courses,
        public readonly array $diplomas,
        public readonly int $totalReferences
    ) {}

    public static function fromModel(Module $model): self {

        if (!$model instanceof Module) {
            throw new \InvalidArgumentException('Expected Module instance');
        }

        // Obtener cursos que usan este módulo
        $courses = $model->courses()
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

        // Obtener diplomas que usan este módulo
        $diplomas = $model->diplomas()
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
            id: $model->id,
            title: $model->title,
            courses: $courses,
            diplomas: $diplomas,
            totalReferences: count($courses) + count($diplomas)
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'courses' => $this->courses,
            'diplomas' => $this->diplomas,
            'total_references' => $this->totalReferences,
            'summary' => [
                'courses_count' => count($this->courses),
                'diplomas_count' => count($this->diplomas),
                'total_count' => $this->totalReferences
            ]
        ];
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