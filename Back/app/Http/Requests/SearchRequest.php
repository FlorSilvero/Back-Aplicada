<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Valida las solicitudes de búsqueda.
 * Permite buscar en diplomas, cursos, módulos y materiales
 */

class SearchRequest extends FormRequest {
    public function authorize(): bool {
        return true;
    }

    public function rules(): array {
        return [
            'query' => 'nullable|string|min:2|max:255',
            'entity_type' => [
                'nullable',
                'string',
                function ($attribute, $value, $fail) {
                    if (empty($value)) return;
                    
                    $allowedTypes = ['diplomas', 'courses', 'modules', 'materials'];
                    $types = array_map('trim', explode(',', $value));
                    
                    foreach ($types as $type) {
                        if (!in_array($type, $allowedTypes)) {
                            $fail("El tipo de entidad '{$type}' no es válido. Valores permitidos: " . implode(', ', $allowedTypes));
                        }
                    }
                }
            ],
            'search_type' => 'nullable|string|in:title,full_text,combined',
            'page' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:5|max:50',
            // filtros opcionales:
            'academic_area_id' => 'nullable|integer|exists:academic_areas,id',
            'topic_id' => 'nullable|integer|exists:topics,id',
            'author_id' => 'nullable|integer|exists:authors,id',
            'status' => 'nullable|string|in:published,archived',
            'sort_by' => 'nullable|string|in:all,recent,shortest,longest',
            // Filtros de fecha:
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date'
        ];
    }

    public function messages(): array {
        return [
            'query.required' => 'El parámetro query es obligatorio.',
            // añade mensajes específicos si quieres.
        ];
    }
}