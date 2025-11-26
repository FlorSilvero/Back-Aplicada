<?php

namespace App\Http\Requests\diploma;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDiplomaRequest extends FormRequest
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
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Fechas
            'start_date' => 'nullable|date',

            // Campos básicos
            'title' => 'required|string|min:1|max:150',
            'description' => 'required|string|min:1|max:1000',
            'introduction' => 'required|string|min:1|max:1000',
            'contenido' => 'required|string|min:1|max:1000',
            'duration' => 'required|string|min:1|max:20',
            'notes' => 'nullable|string|max:1000',

            // Requisitos opcionales
            'enrollment_requirements' => 'nullable|string|max:1000',
            'certification_requirements' => 'nullable|string|max:1000',

            // Estado
            'status' => 'required|string|in:published,archived',
            
            // Multimedia
            'foto' => 'nullable|file|max:10000|mimes:jpeg,png,jpg',

            // Relaciones
            'academic_areas' => 'required|array',
            'academic_areas.*' => 'exists:academic_areas,id',
            'topic' => 'required|exists:topics,id',
            'authors' => 'required|array',
            'authors.*' => 'exists:authors,id',

            'courses' => 'nullable|array',
            'courses.*' => 'exists:courses,id',

            'modules' => 'nullable|array',
            'modules.*' => 'exists:modules,id',

            'materials' => 'nullable|array',
            'materials.*' => 'exists:materials,id',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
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

            'start_date.date' => 'La fecha de inicio no tiene un formato válido.',

            'title.required' => 'El título es obligatorio.',
            'title.max' => 'El título no puede superar los 150 caracteres.',

            'description.required' => 'La descripción es obligatoria.',
            'introduction.required' => 'La introducción es obligatoria.',
            'contenido.required' => 'El contenido es obligatorio.',
            'duration.required' => 'La duración es obligatoria.',
            'duration.max' => 'La duración no puede superar los 20 caracteres.',

            'notes.max' => 'Las notas no pueden superar los 1000 caracteres.',

            'enrollment_requirements.max' => 'Los requisitos de inscripción no pueden superar los 1000 caracteres.',
            'certification_requirements.max' => 'Los requisitos de certificación no pueden superar los 1000 caracteres.',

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

            'courses.array' => 'El campo de cursos debe ser una lista.',
            'courses.*.exists' => 'Alguno de los cursos seleccionados no existe.',

            'modules.array' => 'El campo de módulos debe ser una lista.',
            'modules.*.exists' => 'Alguno de los módulos seleccionados no existe.',

            'materials.array' => 'El campo de materiales debe ser una lista.',
            'materials.*.exists' => 'Alguno de los materiales seleccionados no existe.',
        ];
    }
}
