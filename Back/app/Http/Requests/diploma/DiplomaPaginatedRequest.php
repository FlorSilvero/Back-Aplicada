<?php

namespace App\Http\Requests\diploma;

use Illuminate\Foundation\Http\FormRequest;

class DiplomaPaginatedRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'search' => 'nullable|string|max:255',
            'academic_area_id' => 'nullable|integer|exists:academic_areas,id',
            'topic_id' => 'nullable|integer|exists:topics,id',
            'author_id' => 'nullable|integer|exists:authors,id',
            'creation_date' => 'nullable|date',
            'creation_date_from' => 'nullable|date',
            'creation_date_to' => 'nullable|date|after_or_equal:creation_date_from',
            'duration_min' => 'nullable|integer|min:1',
            'duration_max' => 'nullable|integer|min:1',
            'sort_by' => 'nullable|in:title,created_at,creation_date,description,duration,updated_at',
            'sort_direction' => 'nullable|in:asc,desc',
            'per_page' => 'nullable|integer|min:5|max:100',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'academic_area_id.exists' => 'El área académica seleccionada no existe.',
            'topic_id.exists' => 'El tema seleccionado no existe.',
            'author_id.exists' => 'El autor seleccionado no existe.',
            'creation_date.date' => 'La fecha de creación debe ser una fecha válida.',
            'creation_date_from.date' => 'La fecha desde debe ser una fecha válida.',
            'creation_date_to.date' => 'La fecha hasta debe ser una fecha válida.',
            'creation_date_to.after_or_equal' => 'La fecha hasta debe ser posterior o igual a la fecha desde.',
            'duration_min.min' => 'La duración mínima debe ser al menos 1.',
            'duration_max.min' => 'La duración máxima debe ser al menos 1.',
            'per_page.min' => 'El número de elementos por página debe ser al menos 5.',
            'per_page.max' => 'El número de elementos por página no puede ser mayor a 100.',
            'sort_by.in' => 'El campo de ordenamiento no es válido.',
            'sort_direction.in' => 'La dirección de ordenamiento debe ser asc o desc.',
        ];
    }
}