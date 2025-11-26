<?php

namespace App\Http\Requests\material;
use Illuminate\Foundation\Http\FormRequest;
use App\Http\Requests\ValidationMessages;
use App\Rules\ValidUrlRule;
use Illuminate\Validation\Validator;



class StoreMaterialRequest extends FormRequest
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
    public function rules(): array{
        return [
            'title' => 'required|string|max:150',
            'description' => 'required|string',
            'format' => 'required|string|max:100',
            'url' => ['nullable', 'max:500', new ValidUrlRule()],
        ];
    }

    //vlidator condicional para el campo resource
    public function withValidator(Validator $validator): void
    {
        $validator->sometimes('resource', [
            'required',
            'file',
            'max:51200', // 50 MB
            'mimetypes:video/mp4,video/webm'
        ], function ($input) {
            return strtolower($input->format) === 'video';
        });

        $validator->sometimes('resource', [
            'required',
            'file',
            'max:10240', // 10 MB limit for images
            'mimetypes:image/jpeg,image/png,image/gif,image/webp'
        ], function ($input) {
            return strtolower($input->format) === 'imagen';
        });
    }

    // mensajes agregados para recursos
    public function messages(): array{
        return [
            'required' => 'Por favor, complete todos los campos obligatorios.',
            'url' => 'La URL proporcionada no es válida. Verifique que el dominio sea correcto y no sea una URL de ejemplo.',
            'resource.mimetypes'     => ValidationMessages::VIDEO_FORMAT,
            'resource.max'           => ValidationMessages::FILE_MAX,
        ];
    }


    /**
     * Prepare the data for validation.
     * Normaliza la URL antes de validar (convierte el dominio a minúsculas).
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('url') && !empty($this->url)) {
            $url = $this->url;
            
            // Parsear la URL
            $parsedUrl = parse_url($url);
            
            if (isset($parsedUrl['host'])) {
                // Normalizar el dominio a minúsculas
                $normalizedHost = strtolower($parsedUrl['host']);
                
                // Reconstruir la URL con el dominio normalizado
                $scheme = $parsedUrl['scheme'] ?? 'https';
                $path = $parsedUrl['path'] ?? '';
                $query = isset($parsedUrl['query']) ? '?' . $parsedUrl['query'] : '';
                $fragment = isset($parsedUrl['fragment']) ? '#' . $parsedUrl['fragment'] : '';
                $port = isset($parsedUrl['port']) ? ':' . $parsedUrl['port'] : '';
                
                $normalizedUrl = $scheme . '://' . $normalizedHost . $port . $path . $query . $fragment;
                
                // Reemplazar la URL con la versión normalizada
                $this->merge([
                    'url' => $normalizedUrl
                ]);
            }
        }
    }
}
