<?php

namespace App\Http\Resources\material;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\module\ModuleResource;

class MaterialResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'format' => $this->format,
            'url' => $this->url,
            'resource_url' => $this->resource_url,
            'status_url' => $this->status_url,
            'last_checked_at' => $this->last_checked_at ? $this->last_checked_at->toDateTimeString() : null,
            'resource_stream_url' => $this->id ? url('/api/materials/' . $this->id . '/resource') : null,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            
            // Relaciones solo cuando están cargadas
            'modules' => $this->when(
                $this->relationLoaded('modules'),
                ModuleResource::collection($this->whenLoaded('modules'))
            ),
            
            // Conteos cuando están disponibles
            'modules_count' => $this->whenCounted('modules'),
        ];
    }
}