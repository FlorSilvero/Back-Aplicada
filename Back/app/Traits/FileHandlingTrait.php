<?php

namespace App\Traits;

use App\Utils\FileUtils;

/**
 * Para manejar la subida y eliminación de archivos
 */

trait FileHandlingTrait
{
    /**
     * Maneja la subida de archivos
     */
    protected function handleFileUpload($file, string $disk = 'public', string $path = 'uploads'): ?string
    {
        return FileUtils::storeFile($file, $disk, $path);
    }

    /**
     * Maneja la eliminación de archivos
     */
    protected function handleFileDeletion(string $filePath, string $disk = 'public'): bool
    {
        return FileUtils::deleteFile($filePath, $disk);
    }
}