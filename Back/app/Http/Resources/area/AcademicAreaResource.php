<?php

namespace App\Http\Resources\area;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AcademicAreaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $isForFilters = $request->has('for_filters') && $request->get('for_filters');
        $includeTimestamps = $request->routeIs('academic-areas.show') || !$isForFilters;

        $data = [
            'id' => $this->id,
            'name' => $this->name,
        ];

        // Include timestamps for detailed views
        if ($includeTimestamps) {
            $data['created_at'] = $this->created_at;
            $data['updated_at'] = $this->updated_at;
        }

        // ALWAYS include relationship counts (desde withCount en el servicio)
        // Usar ?? 0 para asegurar que siempre haya un valor num\u00e9rico
        $data['diplomas_count'] = $this->diplomas_count ?? 0;
        $data['courses_count'] = $this->courses_count ?? 0;
        $data['modules_count'] = $this->modules_count ?? 0;

        return $data;
    }
}