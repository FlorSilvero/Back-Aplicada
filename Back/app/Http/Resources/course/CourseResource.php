<?php

namespace App\Http\Resources\course;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource {
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array {

        // Obtengo la version del curso desde la relación versions si está cargada
        $currentVersion = null;
        if ($this->relationLoaded('versions')) {
            $currentVersion = $this->versions->where('status', 'published')->sortByDesc('created_at')->first();

            // Si no hay versión publicada, tomar la más reciente
            if (!$currentVersion) {
                $currentVersion = $this->versions->sortByDesc('created_at')->first();
            }
        }

        return [
            // ID del curso
            'id' => $this->id,
            
            // Campos de la tabla versiones
            'version_number' => $currentVersion ? $currentVersion->version_number: null, // Nro. de Version desde la tabla de versiones
            'version_status' => $currentVersion ? $currentVersion->status : null, // Estado de la version actual
            'status' => $currentVersion ? $currentVersion->status : null, // Estado del curso (desde la version actual) - Alias para compatibilidad con frontend
            
            // Campos basicos del curso
            'title' => $this->title,
            'introduction' => $this->introduction,
            'duration' => $this->duration,
            'description' => $this->description,
            'contenido' => $this->contenido,
            'notes' => $this->notes,
            
            // Requisitos
            'enrollment_requirements' => $this->enrollment_requirements,
            'certification_requirements' => $this->certification_requirements,
            
            //TimeStamps
            'creation_date' => $this->creation_date ? $this->creation_date->toDateString() : null, // Requerido en Store y Update
            'start_date' => $this->start_date ? $this->start_date->toDateString() : null,
            'created_at' => $this->created_at ? $this->created_at->toDateString() : null,
            'updated_at' => $this->updated_at ? $this->updated_at->toDateString() : null,

            // Multimedia
            'foto' => $this->foto ?? null,
            'foto_url' => $this->id ? url('/api/courses/' . $this->id . '/resource') : null,

            // Relaciones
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
                        'version' => $module->version, //agrego porq faltabann
                        'description' => $module->description,
                        'introduction' => $module->introduction, //agrego porq faltabann
                        'contenido' => $module->contenido, //agrego porq faltabann
                        'notes' => $module->notes,//agrego porq faltabann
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