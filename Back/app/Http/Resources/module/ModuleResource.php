<?php

namespace App\Http\Resources\module; 

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ModuleResource extends JsonResource {
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array {

        // Obtener la versión MÁS RECIENTE sin filtrar por status
        // Esto asegura que módulos archivados mantengan su estado correcto
        $currentVersion = null;
        
        if($this->relationLoaded('versions') && $this->versions->isNotEmpty()){
            // Tomar la versión más reciente (la que tiene el status actual real)
            $currentVersion = $this->versions->sortByDesc('created_at')->first();
        }

        
        return [
            // CAMPOS BASICOS
            'id' => $this->id,
            //'version' => $this->version,  // Versión del campo en modules
            'version_number' => ($currentVersion && isset($currentVersion->version_number)) ? $currentVersion->version_number : null, // Versión desde tabla versions
            'version_status' => $currentVersion ? $currentVersion->status : null,
            'status' => $currentVersion ? $currentVersion->status : null, // Estado del módulo (desde la version actual) - Alias para compatibilidad con frontend
            //'creation_date' => $this->creation_date,
            
            
            //CAMPOS DE CONTENIDOS
            'title' => $this->title,
            'introduction' => $this->introduction,    //intro breve
            'contenido' => $this->contenido,         //contenido detallado
            'description' => $this->description,
            'notes' => $this->notes,
            
            //multimedia
            'foto' => $this->foto ?? null,
            'foto_url' => $this->id ? url('/api/modules/' . $this->id . '/resource') : null,

            // TimeStamps
            'created_at' => $this->created_at ? $this->created_at->toDateString() : null,
            'updated_at' => $this->updated_at ? $this->updated_at->toDateString() : null,

            //relaciones M:M (mantener como estan)
            'academic_areas' => $this->whenLoaded('academicAreas', function () {
                return $this->academicAreas->map(function ($area) {
                    return [
                        'id' => $area->id,
                        'name' => $area->name,
                    ];
                });
            }),
            'topic' => $this->whenLoaded('topic', function () {
                return $this->topic ? [
                    'id' => $this->topic->id,
                    'name' => $this->topic->name,
                ] : null;
            }),
            'authors' => $this->whenLoaded('authors', function () {
                return $this->authors->map(function ($author) {
                    return [
                        'id' => $author->id,
                        'name' => $author->name,
                        'last_name' => $author->last_name,
                        'email' => $author->email,
                    ];
                });
            }),
            'materials' => $this->whenLoaded('materials', function () {
                return $this->materials->map(function ($material) {
                    return [
                        'id' => $material->id,
                        'title' => $material->title,
                        'format' => $material->format,
                        'url' => $material->url,
                    ];
                });
            }),
        ];
    }
}