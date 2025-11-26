<?php
namespace App\Utils;
use Illuminate\Support\Facades\Storage;



/**
 * FileUtils
 * Se utiliza para el manejo de archivos
 */

class FileUtils
{
    /**
     * Almacena un archivo y retorna la ruta
     */
    public static function storeFile($file, string $disk = 'public', string $path = 'uploads'): ?string
    {
        if (!$file) {
            return null;
        }

        if (is_object($file) && method_exists($file, 'store')) {
            return $file->store($path, $disk);
        }

        return $file; // Es una cadena (como en tests)
    }

    /**
     * Elimina un archivo si existe
     */
    public static function deleteFile(?string $filePath, string $disk = 'public'): bool
    {
        if (empty($filePath)) {
            return false;
        }

        if (Storage::disk($disk)->exists($filePath)) {
            return Storage::disk($disk)->delete($filePath);
        }

        return true;
    }

    /**
     * Verifica si un archivo existe
     */
    public static function fileExists(?string $filePath, string $disk = 'public'): bool
    {
        return !empty($filePath) && Storage::disk($disk)->exists($filePath);
    }

    /**
     * Copia un archivo existente a una nueva ubicación
     * Útil para clonar diplomas/materiales con la misma foto
     * 
     * @param string $sourcePath Ruta del archivo origen
     * @param string $disk Disco de almacenamiento
     * @param string $destinationPath Carpeta destino (ej: 'diplomas')
     * @return string|null Nueva ruta del archivo copiado o null si falla
     */
    public static function copyFile(string $sourcePath, string $disk = 'local', string $destinationPath = 'diplomas'): ?string
    {
        if (empty($sourcePath) || !Storage::disk($disk)->exists($sourcePath)) {
            return null;
        }

        // Obtener información del archivo original
        $extension = pathinfo($sourcePath, PATHINFO_EXTENSION);
        $newFileName = uniqid() . '.' . $extension;
        $newPath = $destinationPath . '/' . $newFileName;

        // Copiar el archivo
        if (Storage::disk($disk)->copy($sourcePath, $newPath)) {
            return $newPath;
        }

        return null;
    }
}