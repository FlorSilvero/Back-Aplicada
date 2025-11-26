<?php

namespace App\Http\Resources\diploma;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DiplomaResource extends JsonResource {
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array {

        // Obtener la version actual del diploma desde la tabla versions
        $currentVersion = null;
        if($this->relationLoaded('versions') && $this->versions->isNotEmpty()){
            // Buscar primero una versión publicada
            $currentVersion = $this->versions->where('status', 'published')->sortByDesc('created_at')->first();
            
            // Si no hay versión publicada, tomar la más reciente
            if (!$currentVersion) {
                $currentVersion = $this->versions->sortByDesc('created_at')->first();
            }
        }

        return [
            // ID del diploma    
            'id' => $this->id,

            // Información sobre la version
            'version_number' => $currentVersion ? $currentVersion->version_number: null, // Nro. de Version desde la tabla de versiones
            'version_status' => $currentVersion ? $currentVersion->status : null, // Estado de la version actual
            'status' => $currentVersion ? $currentVersion->status : null, // Estado del diploma (desde la version actual)
            
            // CAMPOS BASICOS DEL DIPLOMA
            'title' => $this->title,
            'introduction' => $this->introduction,
            'duration' => $this->duration,
            'description' => $this->description,
            'contenido' => $this->contenido,
            'notes' => $this->notes ?? null,
            
            // REQUISITOS
            'enrollment_requirements' => $this->enrollment_requirements ?? null,
            'certification_requirements' => $this->certification_requirements ?? null,
            
            // TimeStamps
            'creation_date' => $this->creation_date ? $this->creation_date->toDateString() : null, // Agregado: requerido en Store
            'start_date' => $this->start_date ? $this->start_date->toDateString() : null,
            'created_at' => $this->created_at ? $this->created_at->toDateString() : null,
            'updated_at' => $this->updated_at ? $this->updated_at->toDateString() : null,
            
            // MULTIMEDIA
            'foto' => $this->foto ?? null,
            'foto_url' => $this->id ? url('/api/diplomas/' . $this->id . '/resource') : null,

            // RELACIONES
            'topic' => $this->whenLoaded('topic', function () {
                return $this->topic ? [
                    'id' => $this->topic->id,
                    'name' => $this->topic->name,
                ] : null;
            }),

            'academic_areas' => $this->whenLoaded('academicAreas', function () {
                return $this->academicAreas->map(function ($area) {
                    return [
                        'id' => $area->id,
                        'name' => $area->name,
                    ];
                });
            }) ?? [],

            'authors' => $this->whenLoaded('authors', function () {
                return $this->authors->map(function ($author) {
                    return [
                        'id' => $author->id,
                        'name' => $author->name,
                        'last_name' => $author->last_name,
                    ];
                });
            }) ?? [],

            'courses' => $this->whenLoaded('courses', function () {
                return $this->courses->map(function ($course) {
                    // Obtener la versión actual del curso
                    $currentCourseVersion = null;
                    if($course->relationLoaded('versions') && $course->versions->isNotEmpty()){
                        $currentCourseVersion = $course->versions->where('status', 'published')->sortByDesc('created_at')->first();
                        if (!$currentCourseVersion) {
                            $currentCourseVersion = $course->versions->sortByDesc('created_at')->first();
                        }
                    }
                    
                    return [
                        'id' => $course->id,
                        'title' => $course->title,
                        'description' => $course->description,
                        'status' => $currentCourseVersion ? $currentCourseVersion->status : null,
                    ];
                });
            }) ?? [],

            'modules' => $this->whenLoaded('modules', function () {
                return $this->modules->map(function ($module) {
                    // Obtener la versión actual del módulo
                    $currentModuleVersion = null;
                    if($module->relationLoaded('versions') && $module->versions->isNotEmpty()){
                        $currentModuleVersion = $module->versions->where('status', 'published')->sortByDesc('created_at')->first();
                        if (!$currentModuleVersion) {
                            $currentModuleVersion = $module->versions->sortByDesc('created_at')->first();
                        }
                    }
                    
                    return [
                        'id' => $module->id,
                        'title' => $module->title,
                        'description' => $module->description,
                        'status' => $currentModuleVersion ? $currentModuleVersion->status : null,
                    ];
                });
            }) ?? [],

            'materials' => $this->whenLoaded('materials', function () {
                return $this->materials->map(function ($material) {
                    return [
                        'id' => $material->id,
                        'title' => $material->title,
                        'format' => $material->format,
                        'url' => $material->url,
                    ];
                });
            }) ?? [],

        ];
    }
}
