<?php

namespace App\Utils;

/**
 * Para sincronizar las relaciones many-to-many y belongsTo
 */

class RelationUtils
{
    /**
     * Sincroniza relaciones many-to-many
     */
    public static function syncManyToMany($entity, array $relations, array $relationMap): void
    {
        foreach ($relationMap as $relationKey => $relationMethod) {
            if (isset($relations[$relationKey])) {
                if (!empty($relations[$relationKey])) {
                    $entity->$relationMethod()->sync($relations[$relationKey]);
                } else {
                    $entity->$relationMethod()->detach();
                }
            }
        }
    }

    /**
     * Sincroniza relación belongsTo
     */
    public static function syncBelongsTo($entity, string $relation, $value): void
    {
        if (!empty($value)) {
            $entity->$relation()->associate($value);
        } else {
            $entity->$relation()->dissociate();
        }
    }
}