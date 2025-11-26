<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Version extends Model
{
    use HasFactory;

    protected $table = 'versions';

    protected $fillable = [
        'entity_type',        // short name: 'diploma'|'course'|'module' (see morphMap)
        'entity_id',
        'parent_version_id',
        'base_version_id',
        'version_number',     // e.g. '1', '1.1', '2.0.3'
        'status',             // e.g. 'draft','published','archived'
    ];

    protected $casts = [
        'entity_id' => 'integer',
        'parent_version_id' => 'integer',
        'base_version_id' => 'integer',
    ];

    public const TYPES = ['diploma', 'course', 'module'];

    /**
     * Polymorphic relation to the owning entity (Diploma, Course, Module).
     * NOTE: the migration stores `entity_type` as short names (e.g. 'diploma').
     * To make morphTo resolve those short names to model classes, register a
     * morph map in a service provider: \Illuminate\Database\Eloquent\Relations\Relation::morphMap([...])
     *
     * Example in AppServiceProvider::boot():
     * \Illuminate\Database\Eloquent\Relations\Relation::morphMap([
     *     'diploma' => \App\Models\Diploma::class,
     *     'course'  => \App\Models\Course::class,
     *     'module'  => \App\Models\Module::class,
     * ]);
     *
     * After that, you can use $version->versionable to get the related model.
     *
     * @return MorphTo
     */
    public function versionable(): MorphTo
    {
        return $this->morphTo(null, 'entity_type', 'entity_id');
    }

    /**
     * Retorna la versión padre (un nivel arriba en la jerarquía).
     * @return BelongsTo
     */
    public function parentVersion(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_version_id');
    }

    /**
     * Retorna la versión base/raíz de la rama (el ancestro principal).
     * @return BelongsTo
     */
    public function baseVersion(): BelongsTo
    {
        return $this->belongsTo(self::class, 'base_version_id');
    }

    /**
     * Retorna versiones que tienen este registro como parent_version_id (hijos inmediatos).
     * @return HasMany
     */
    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_version_id');
    }

    /**
     * Filtra versiones que pertenecen a una entidad concreta. (type + id)
     */
    public function scopeForEntity($query, string $entityType, int $entityId)
    {
        return $query->where('entity_type', $entityType)->where('entity_id', $entityId);
    }

    /**
     * Helper to check if version is published
     */
    public function isPublished(): bool
    {
        return $this->status === 'published';
    }


    /**
     * Helper para saber si una version es base/raiz de su rama
     */
    public function isBase(): bool{
        return $this->id === $this->base_version_id;
    }

    /**
     * Scope que trae la última versión publicada de una entidad concreta
     */
    public function scopeLatestForEntity($query, string $entityType, int $entityId){
        return $query->forEntity($entityType, $entityId)
        ->where('status', 'published')
        ->orderByDesc('created_at');
    }

    /**
     * retorna todas las versiones de una entidad
     */
    public function allSiblings(){
        return self::query()
        ->forEntity($this->entity_type, $this->entity_id)
        ->orderBy('created_at', 'desc');
    }
}
