<?php

namespace App\Utils;

use Illuminate\Support\Collection;

/**
 * DataPreparationUtils
 * Utilidad para preparar datos antes de crear o actualizar entidades
 */
class DataPreparationUtils
{
    /**
     * Separa los datos principales de las relaciones
     * 
     * @param array $data Datos completos del request
     * @param array $relationKeys Keys que representan relaciones (ej: ['academic_areas', 'authors'])
     * @param array $excludeKeys Keys adicionales a excluir (ej: ['foto', 'status'])
     * @return array ['entityData' => [...], 'relations' => [...]]
     */
    public static function prepareEntityData(array $data, array $relationKeys, array $excludeKeys = []): array
    {
        // Preparar relaciones con valores por defecto
        $relations = [];
        foreach ($relationKeys as $key) {
            $relations[$key] = $data[$key] ?? [];
        }

        // Combinar todas las keys a excluir
        $allExcludeKeys = array_merge($relationKeys, $excludeKeys);

        // Obtener solo los datos principales
        $entityData = collect($data)->except($allExcludeKeys)->toArray();

        return [
            'entityData' => $entityData,
            'relations' => $relations
        ];
    }

    /**
     * Maneja la conversión de topic desde array de relación a topic_id
     * 
     * @param array $entityData Datos de la entidad
     * @param array $relations Array de relaciones
     * @param string $relationKey Key en el array de relaciones (por defecto 'topics')
     * @return array entityData modificado con topic_id
     */
    public static function handleTopicRelation(array $entityData, array $relations, string $relationKey = 'topics'): array
    {
        // Si topic_id ya viene en entityData, mantenerlo (nuevo formato)
        if (array_key_exists('topic_id', $entityData)) {
            return $entityData;
        }

        // Si viene como 'topic' (singular) en entityData, mapearlo a topic_id
        if (array_key_exists('topic', $entityData)) {
            $entityData['topic_id'] = $entityData['topic'];
            unset($entityData['topic']);
            return $entityData;
        }
        
        // Si viene en el array de relaciones (formato antiguo), usarlo
        if (!empty($relations[$relationKey][0])) {
            $entityData['topic_id'] = $relations[$relationKey][0];
        }

        return $entityData;
    }

    /**
     * Maneja la limpieza de topic_id cuando viene vacío
     * 
     * @param array $entityData Datos de la entidad
     * @param array $relations Array de relaciones
     * @param string $relationKey Key en el array de relaciones (por defecto 'topics')
     * @return array entityData modificado
     */
    public static function handleTopicRelationForUpdate(array $entityData, array $relations, string $relationKey = 'topics'): array
    {
        // Si topic_id ya viene en entityData (nuevo formato), mantenerlo
        if (array_key_exists('topic_id', $entityData)) {
            return $entityData;
        }

        // Si viene como 'topic' (singular) en entityData, mapearlo a topic_id
        if (array_key_exists('topic', $entityData)) {
            $entityData['topic_id'] = $entityData['topic'];
            unset($entityData['topic']);
            return $entityData;
        }
        
        // Si viene en el array de relaciones (formato antiguo), procesarlo
        if (!empty($relations[$relationKey][0])) {
            $entityData['topic_id'] = $relations[$relationKey][0];
        } else {
            $entityData['topic_id'] = null;
        }

        return $entityData;
    }

    /**
     * Preparar datos para creación (create)
     * Incluye manejo de foto y topic_id
     * 
     * @param array $data Datos del request
     * @param array $relationKeys Keys de relaciones
     * @param bool $hasTopic Si la entidad tiene topic_id
     * @param bool $hasFile Si la entidad tiene foto
     * @return array ['entityData' => [...], 'relations' => [...]]
     */
    public static function prepareForCreate(
        array $data, 
        array $relationKeys, 
        bool $hasTopic = true,
        bool $hasFile = true
    ): array {
        $excludeKeys = ['status'];
        if ($hasFile) {
            $excludeKeys[] = 'foto';
        }

        $prepared = self::prepareEntityData($data, $relationKeys, $excludeKeys);
        
        \Log::info('🔍 DataPreparationUtils->prepareForCreate: After prepareEntityData', [
            'topic_id_in_entityData' => $prepared['entityData']['topic_id'] ?? 'NOT SET',
            'entityData_keys' => array_keys($prepared['entityData'])
        ]);

        // Manejar foto si existe
        if ($hasFile) {
            $prepared['entityData']['foto'] = FileUtils::storeFile($data['foto'] ?? null);
        }

        // Manejar topic_id si aplica
        if ($hasTopic) {
            $prepared['entityData'] = self::handleTopicRelation(
                $prepared['entityData'], 
                $prepared['relations']
            );
            
            \Log::info('🔍 DataPreparationUtils->prepareForCreate: After handleTopicRelation', [
                'topic_id' => $prepared['entityData']['topic_id'] ?? 'NOT SET'
            ]);
        }

        return $prepared;
    }

    /**
     * Preparar datos para actualización (update)
     * Similar a prepareForCreate pero no maneja foto automáticamente
     * 
     * @param array $data Datos del request
     * @param array $relationKeys Keys de relaciones
     * @param bool $hasTopic Si la entidad tiene topic_id
     * @return array ['entityData' => [...], 'relations' => [...]]
     */
    public static function prepareForUpdate(
        array $data, 
        array $relationKeys, 
        bool $hasTopic = true
    ): array {
        $excludeKeys = ['foto', 'status'];

        $prepared = self::prepareEntityData($data, $relationKeys, $excludeKeys);

        // Manejar topic_id si aplica (con limpieza)
        if ($hasTopic) {
            $prepared['entityData'] = self::handleTopicRelationForUpdate(
                $prepared['entityData'], 
                $prepared['relations']
            );
        }

        return $prepared;
    }
}
