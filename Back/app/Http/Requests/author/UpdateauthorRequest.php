<?php

namespace App\Http\Requests\author;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class UpdateAuthorRequest extends FormRequest {
    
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
        // Obtener el ID del autor desde la ruta
        $authorId = $this->route('id') ?? $this->route('author')?->id;

        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:60',
                'regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñÜü\s]+$/u' // Solo letras, sin números
            ],
            
            'last_name' => [
                'required',
                'string',
                'min:2',
                'max:60',
                'regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñÜü\s]+$/u' // Solo letras, sin números
            ],
            
            'dni' => [
                'required',
                'string',
                'regex:/^[0-9]+$/',
                'min:7',
                'max:20',
                Rule::unique('authors', 'dni')->ignore($authorId)
            ],
            
            'email' => [
                'required',
                'string',
                'max:100',
                Rule::unique('authors', 'email')->ignore($authorId),
                'regex:/^[^\s@]+@[^\s@]+\.[^\s@]+$/',
                fn($attribute, $value, $fail) => $this->validateEmailSpaces($value, $fail),
                fn($attribute, $value, $fail) => $this->validateEmailConsecutiveDots($value, $fail),
                fn($attribute, $value, $fail) => $this->validateEmailDomain($value, $fail),
                fn($attribute, $value, $fail) => $this->validateEmailLocalPart($value, $fail),
            ],
            
            'specialty' => [
                'nullable',
                'string',
                'max:100',
                fn($attribute, $value, $fail) => $this->validateSpecialtyMinLength($value, $fail),
                fn($attribute, $value, $fail) => $this->validateSpecialtyContent($value, $fail),
            ]
        ];
    }

    /**
     * Prepare the data for validation.
     * Normaliza los datos antes de validar.
     */
    protected function prepareForValidation(): void {
        $this->merge([
            'name' => $this->normalizeName($this->name ?? ''),
            'last_name' => $this->normalizeName($this->last_name ?? ''),
            'dni' => $this->dni ? preg_replace('/\D/', '', $this->dni) : '',
            'email' => trim($this->email ?? ''),
            'specialty' => $this->normalizeSpecialty($this->specialty ?? '')
        ]);
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array {
        return [
            // Name
            'name.required' => 'El nombre es obligatorio.',
            'name.regex' => 'El nombre solo puede contener letras y espacios (sin números).',
            'name.min' => 'El nombre debe tener al menos 2 caracteres.',
            'name.max' => 'El nombre no puede superar los 60 caracteres.',
            
            // Last name
            'last_name.required' => 'El apellido es obligatorio.',
            'last_name.regex' => 'El apellido solo puede contener letras y espacios (sin números).',
            'last_name.min' => 'El apellido debe tener al menos 2 caracteres.',
            'last_name.max' => 'El apellido no puede superar los 60 caracteres.',
            
            // DNI
            'dni.required' => 'El DNI es obligatorio.',
            'dni.regex' => 'El DNI solo puede contener números.',
            'dni.min' => 'El DNI debe tener al menos 7 dígitos.',
            'dni.max' => 'El DNI no puede superar los 20 caracteres.',
            'dni.unique' => 'Este DNI ya está registrado.',
            
            // Email
            'email.required' => 'El email es obligatorio.',
            'email.email' => 'El email debe ser una dirección válida.',
            'email.max' => 'El email no puede superar los 100 caracteres.',
            'email.unique' => 'Este email ya está registrado.',
            'email.regex' => 'El formato del email no es válido.',
            
            // Specialty
            'specialty.max' => 'La especialidad no puede superar los 100 caracteres.',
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
     * Normaliza nombres y apellidos: capitaliza cada palabra.
     */
    private function normalizeName(string $value): string {
        $value = trim($value);
        $value = preg_replace('/\s+/', ' ', $value);
        return mb_convert_case($value, MB_CASE_TITLE, "UTF-8");
    }

    /**
     * Normaliza la especialidad: elimina espacios extras.
     */
    private function normalizeSpecialty(string $value): string {
        return trim(preg_replace('/\s+/', ' ', $value));
    }

    // ============================================
    // VALIDACIONES PERSONALIZADAS DE EMAIL
    // ============================================

    /**
     * Valida que el email no contenga espacios.
     */
    private function validateEmailSpaces(string $value, $fail): void {
        if (strpos($value, ' ') !== false) {
            $fail("El email no puede contener espacios.");
        }
    }

    /**
     * Valida que el email no contenga puntos consecutivos.
     */
    private function validateEmailConsecutiveDots(string $value, $fail): void {
        if (strpos($value, '..') !== false) {
            $fail("El email no puede contener puntos consecutivos.");
        }
    }

    /**
     * Valida que el dominio del email tenga un TLD válido (>=2 caracteres).
     */
    private function validateEmailDomain(string $value, $fail): void {
        $parts = explode('@', $value);
        if (count($parts) !== 2) {
            $fail("El email debe ser válido.");
            return;
        }
        
        $domainParts = explode('.', $parts[1]);
        if (count($domainParts) < 2 || strlen(end($domainParts)) < 2) {
            $fail("El dominio del email es inválido.");
        }
    }

    /**
     * Valida que la parte local del email solo contenga caracteres permitidos.
     */
    private function validateEmailLocalPart(string $value, $fail): void {
        $local = explode('@', $value)[0];
        if (!preg_match('/^[a-zA-Z0-9._%+-]+$/', $local)) {
            $fail("La parte local del email contiene caracteres no permitidos.");
        }
    }

    // ============================================
    // VALIDACIONES PERSONALIZADAS DE SPECIALTY
    // ============================================

    /**
     * Valida que la especialidad tenga al menos 3 caracteres si se proporciona.
     */
    private function validateSpecialtyMinLength(?string $value, $fail): void {
        if ($value !== null && trim($value) !== '' && strlen(trim($value)) < 3) {
            $fail("La especialidad debe tener al menos 3 caracteres si se proporciona.");
        }
    }

    /**
     * Valida que la especialidad no sea solo símbolos o espacios.
     */
    private function validateSpecialtyContent(?string $value, $fail): void {
        if ($value !== null && $value !== '' && !preg_match('/[A-Za-zÁÉÍÓÚáéíóúÑñ]/u', $value)) {
            $fail("La especialidad no puede ser solo símbolos o espacios.");
        }
    }
}