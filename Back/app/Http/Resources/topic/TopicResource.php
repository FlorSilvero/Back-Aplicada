<?php

namespace App\Http\Resources\Topic;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Resource para transformar modelos Topic a respuestas JSON consistentes
 */
class TopicResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $isForFilters = $request->has('for_filters') && $request->get('for_filters');
        $includeTimestamps = $request->routeIs('topics.show') || !$isForFilters;

        $data = [
            'id' => $this->id,
            'name' => $this->name,
        ];

        // Include timestamps for detailed views
        if ($includeTimestamps) {
            $data['created_at'] = $this->created_at;
            $data['updated_at'] = $this->updated_at;
        }

        // ALWAYS include relationship counts (si están disponibles con withCount)
        if (isset($this->diplomas_count)) {
            $data['diplomas_count'] = $this->diplomas_count ?? 0;
        }
        if (isset($this->courses_count)) {
            $data['courses_count'] = $this->courses_count ?? 0;
        }
        if (isset($this->modules_count)) {
            $data['modules_count'] = $this->modules_count ?? 0;
        }

        return $data;
    }
}

