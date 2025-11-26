<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SearchResultResource extends JsonResource {
    public function toArray($request): array {
        // $this puede ser un Eloquent Model OR un array (si AdvancedSearchService DB::select devuelve stdClass)
        $item = $this->resource;
        
        // Normalizar todo a array para evitar property_exists() sobre arrays o stdClass  
        if (is_object($item)) {
            // convertir objetos (stdClass / Eloquent) a array de forma segura
            $data = (array) $item;
        } elseif (is_array($item)) {
            $data = $item;
        } else {
            // valores nulos u otros tipos, convertir a array vacio
            $data = [];
        }

        $id = $data['id'] ?? null;
        $title = $data['title'] ?? null;
        $description = $data['description'] ?? null;
        $created_at = $data['created_at'] ?? null;
        $type = $data['type'] ?? null;
        $rank = $data['rank'] ?? 0;
        $extra = $data['extra'] ?? [];
        $title_priority = $data['title_priority'] ?? 3;

        return [
            'id' => $id,
            'type' => $type,
            'title' => $title,
            'description' => $description ? \Str::limit($description, 150) : null,
            'created_at' => $created_at,
            'rank' => $rank,
            'type_label' => $this->getTypeLabel($type),
            'url' => $this->buildUrl($type, $id),
            'meta' => [
                'title_priority' => $title_priority,
            ],
            // permite incluir campos específicos que hayas añadido en servicios
            'extra' => $extra,
        ];
    }

    private function getTypeLabel(?string $type): string
    {
        $labels = [
            'diploma' => 'Diploma',
            'course' => 'Curso',
            'module' => 'Módulo',
            'material' => 'Material',
        ];

        return $labels[$type] ?? ucfirst($type ?? '');
    }

    private function buildUrl(?string $type, $id): ?string
    {
        if (!$type || !$id) return null;
        $plural = $type . 's';
        return "/{$plural}/{$id}";
    }
}