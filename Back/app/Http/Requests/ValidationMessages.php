<?php

namespace App\Http\Requests;

class ValidationMessages
{
    // Mensajes genéricos
    public const REQUIRED  = 'El campo :attribute es obligatorio';
    public const STRING    = 'El campo :attribute debe ser texto';
    public const MAX       = 'El campo :attribute supera el máximo permitido';
    public const DATE      = 'El campo :attribute debe ser una fecha válida';
    public const URL       = 'El campo :attribute debe ser una URL válida';
    public const IMAGE     = 'El campo :attribute debe ser una imagen válida';
    public const MIMES     = 'El campo :attribute debe ser un archivo de tipo: :values';
    public const EXISTS    = 'El :attribute seleccionado no existe';
    public const ARRAY     = 'El campo :attribute debe ser un arreglo';
    public const INTEGER   = 'Cada elemento en :attribute debe ser un número entero';
    public const UNIQUE    = 'El :attribute ya existe';
    public const EMAIL     = 'El campo :attribute debe ser un correo válido'; // agregado

    // Mensajes específicos de archivo/foto
    public const FOTO_MAX  = 'La foto no debe pesar más de 10MB';

    // Mensaje de validación fallida (para failedValidation)
    public const VALIDATION_FAILED = 'Validation failed';

    // Extra suggestions
    public const MIN               = 'El campo :attribute no alcanza el mínimo requerido';
    public const BOOLEAN           = 'El campo :attribute debe ser verdadero o falso';
    public const NUMERIC           = 'El campo :attribute debe ser un número';
    public const CONFIRMED         = 'La confirmación de :attribute no coincide';
    public const ACTIVE_URL        = 'El campo :attribute no es una URL activa';
    public const IP                = 'El campo :attribute debe ser una dirección IP válida';
    public const JSON              = 'El campo :attribute debe ser un JSON válido';
    public const FILE_MAX          = 'El archivo :attribute no debe pesar más de :max kilobytes';
    public const FILE_MIN          = 'El archivo :attribute debe pesar al menos :min kilobytes';
    public const STRING_MAX        = 'El campo :attribute no debe tener más de :max caracteres';
    public const STRING_MIN        = 'El campo :attribute debe tener al menos :min caracteres';

    
    public const VIDEO_FORMAT = 'El archivo :attribute debe ser un video en formato MP4 o WebM';

    
    public const IMAGE_FORMAT = 'El archivo :attribute debe ser una imagen en formato JPG, JPEG, PNG, GIF o WEBP';

}
