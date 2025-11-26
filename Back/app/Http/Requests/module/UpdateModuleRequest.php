<?php

namespace App\Http\Requests\module;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdatemoduleRequest extends FormRequest {
    public function authorize(): bool {
        return true;
    }

    public function rules(): array {
        // acepta {id} en ruta
        $id = (int) ($this->route('id') ?? $this->route('module')?->id);

        return [
            // Fechas
            'creation_date' => 'required|date',
            
            //campos basicos requeridos
            'title' => 'required|string|min:1|max:150',
            'description' => 'required|string|min:1|max:1000',
            'introduction' => 'required|string|min:1|max:1000',
            'contenido' => 'required|string|min:1|max:1000',
            'notes' => 'nullable|string|max:1000',

            // Estado
            'status' => 'required|string|in:published,archived',

            // Multimedia
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:10240', // 10MB max
            
            // Relaciones
            'academic_areas' => 'required|array',
            'academic_areas.*' => 'exists:academic_areas,id',
            'topic' => 'required|exists:topics,id',
            'authors' => 'required|array',
            'authors.*' => 'exists:authors,id',

            'materials' => 'nullable|array',
            'materials.*' => 'exists:materials,id',
        ];
    }

    public function messages(): array {
        return [
            // Reglas genéricas
            'required' => 'El campo :attribute es obligatorio.',
            'string' => 'El campo :attribute debe ser un texto válido.',
            'date' => 'El campo :attribute debe ser una fecha válida.',
            'array' => 'El campo :attribute debe ser una lista.',
            'exists' => 'Alguno de los elementos enviados en :attribute no existe.',
            'max' => 'El campo :attribute no puede superar los :max caracteres.',
            'min' => 'El campo :attribute debe tener al menos :min caracteres.',

            // Específicos (cuando conviene ser explícito)
            'creation_date.required' => 'La fecha de creación es obligatoria.',
            'creation_date.date' => 'La fecha de creación no tiene un formato válido.',

            'title.required' => 'El título es obligatorio.',
            'title.max' => 'El título no puede superar los 150 caracteres.',

            'description.required' => 'La descripción es obligatoria.',
            'introduction.required' => 'La introducción es obligatoria.',
            'contenido.required' => 'El contenido es obligatorio.',

            'notes.max' => 'Las notas no pueden superar los 1000 caracteres.',

            'status.required' => 'El estado es obligatorio.',
            'status.in' => 'El estado debe ser "published" o "archived".',

            // Multimedia
            'foto.file' => 'La foto debe ser un archivo válido.',
            'foto.max' => 'La foto no debe pesar más de 10MB.',
            'foto.mimes' => 'La foto debe ser jpeg, png o jpg.',

            // Relaciones
            'academic_areas.required' => 'Debés seleccionar al menos un área académica.',
            'academic_areas.array' => 'El campo de áreas académicas debe ser una lista.',
            'academic_areas.*.exists' => 'Alguna de las áreas académicas seleccionadas no existe.',

            'topic.required' => 'Debés seleccionar un tópico.',
            'topic.exists' => 'El tópico seleccionado no existe.',

            'authors.required' => 'Debés seleccionar al menos un autor.',
            'authors.array' => 'El campo de autores debe ser una lista.',
            'authors.*.exists' => 'Algún autor seleccionado no existe.',

            'materials.array' => 'El campo de materiales debe ser una lista.',
            'materials.*.exists' => 'Alguno de los materiales seleccionados no existe.',
        ];
    }
}