<?php

namespace App\Utils;

use App\Models\AcademicArea;
use App\Models\Topic;
use App\Models\Author;
use App\Models\Module;
use App\Models\Material;

/**
 * Para obtener los datos para los formularios de creación y edición
 */

class FormDataUtils
{
    /**
     * Obtiene datos básicos para formularios
     */
    public static function getBasicFormData(): array
    {
        return [
            'academic_areas' => AcademicArea::all(['id', 'name']),
            'topics' => Topic::all(['id', 'name']),
            'authors' => Author::all(['id', 'name', 'last_name']),
            'modules' => Module::all(['id', 'title', 'description']),
            'materials' => Material::all(['id', 'title', 'format']),
        ];
    }

    /**
     * Obtiene datos para edición con selecciones actuales
     */
    public static function getEditFormData($entity, array $relationMap): array
    {
        $formData = self::getBasicFormData();
        
        $selectedData = [];
        foreach ($relationMap as $relationKey => $relationMethod) {
            $selectedData[$relationKey] = $entity->$relationMethod->pluck('id')->toArray();
        }

        return array_merge($formData, $selectedData);
    }
}