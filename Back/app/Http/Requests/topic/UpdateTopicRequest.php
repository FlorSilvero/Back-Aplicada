<?php

namespace App\Http\Requests\topic;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class UpdateTopicRequest extends FormRequest {
    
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
        // Obtener el ID del tema desde la ruta
        $topicId = $this->route('id') ?? $this->route('topic')?->id;

        return [
            'name' => [
                'required',
                'string',
                'min:3',
                'max:100',
                'regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñÜü\s]+$/u', // Solo letras, sin números
                Rule::unique('topics', 'name')->ignore($topicId),
            ],
        ];
    }

    /**
     * Prepare the data for validation.
     * Normaliza el nombre a minúsculas y elimina espacios extras.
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
            'name.required' => 'El nombre del tema es obligatorio.',
            'name.string' => 'El nombre debe ser una cadena de texto.',
            'name.min' => 'El nombre debe tener al menos 3 caracteres.',
            'name.max' => 'El nombre no puede superar los 100 caracteres.',
            'name.regex' => 'El nombre solo puede contener letras y espacios (sin números).',
            'name.unique' => 'Ya existe un tema con este nombre.',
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
     * Normaliza el nombre: convierte a minúsculas y elimina espacios extras.
     * Ejemplo: "AdMinsTración" -> "adminstración"
     */
    private function normalizeName(?string $value): string {
        if ($value === null) {
            return '';
        }

        $normalized = trim($value);
        $normalized = preg_replace('/\s+/', ' ', $normalized);
        $normalized = mb_strtolower($normalized, 'UTF-8');
        
        return $normalized;
    }
}