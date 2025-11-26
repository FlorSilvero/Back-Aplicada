<?php

namespace App\Http\Requests\area;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class UpdateAcademicAreaRequest extends FormRequest {
    
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array {
        // Obtener el ID del área académica desde la ruta
        $areaId = $this->route('id') ?? $this->route('academic_area')?->id;

        return [
            'name' => [
                'required',
                'string',
                'min:3',
                'max:100',
                'regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñÜü\s]+$/u', // Solo letras, sin números
                Rule::unique('academic_areas', 'name')->ignore($areaId),
            ],
        ];
    }

    /**
     * Prepare the data for validation.
     * Normaliza los datos antes de validar.
     */
    protected function prepareForValidation(): void {
        $this->merge([
            'name' => $this->normalizeName($this->name ?? ''),
        ]);
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array {
        return [
            'name.required' => 'El nombre del área académica es obligatorio.',
            'name.string' => 'El nombre debe ser una cadena de texto.',
            'name.min' => 'El nombre debe tener al menos 3 caracteres.',
            'name.max' => 'El nombre no puede superar los 100 caracteres.',
            'name.regex' => 'El nombre solo puede contener letras y espacios (sin números).',
            'name.unique' => 'Ya existe un área académica con este nombre.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array {
        return [
            'name' => 'nombre del área académica',
        ];
    }

    /**
     * Handle a failed validation attempt.
     */
    protected function failedValidation(Validator $validator) {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422)
        );
    }

    // ============================================
    // MÉTODOS DE NORMALIZACIÓN
    // ============================================

    /**
     * Normaliza el nombre: elimina espacios extras y trim.
     */
    private function normalizeName(?string $value): string {
        if ($value === null) {
            return '';
        }

        $normalized = trim($value);
        $normalized = preg_replace('/\s+/', ' ', $normalized);
        
        return $normalized;
    }
}