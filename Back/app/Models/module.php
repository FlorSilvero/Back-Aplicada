<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Searchable;

class Module extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'title',                       // Título del módulo
        'creation_date',               // Fecha de creación
        'introduction',                // NUEVO: Introducción breve para listados
        'description',                 // Descripción general del módulo
        'contenido',                   // NUEVO: Contenido detallado del módulo
        'notes',                       // Notas adicionales (opcional)
        'foto',                        // Foto/imagen del módulo (opcional)
        'topic_id',                    // Clave foránea para el tema asociado 1:M
        //REMOVIDO: 'enrollment_requirements' (no necesario en módulos)
        //REMOVIDO: 'certification_requirements' (no necesario en módulos)
    ];


    protected $casts = [
        'creation_date' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($module) {
            if (empty($module->creation_date)) {
                $module->creation_date = now();
            }
        });
    }

    /**
     * Relación M:M con autores
     */
    public function authors()
    {
        return $this->belongsToMany(Author::class, 'author_module');
    }

    /**
     * Relación M:M con materiales
     */
    public function materials()
    {
        return $this->belongsToMany(Material::class, 'material_module', 'module_id', 'material_id');
    }

    /**
     * Relación con áreas académicas 
     */
    public function academicAreas()
    {
        return $this->belongsToMany(AcademicArea::class, 'module_academic_area', 'module_id', 'academic_area_id');
    }

    // Relación 1:M con Topic: Un módulo pertenece a un tema
    public function topic()
    {
        return $this->belongsTo(Topic::class, 'topic_id'); // Relación 1:M con Tema Académico
    }

    /**
     * Relación M:M con cursos (inverse)
     */
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_module', 'module_id', 'course_id');
    }

    /**
     * Relación M:M con diplomas (inverse)
     */
    public function diplomas()
    {
        return $this->belongsToMany(Diploma::class, 'diploma_module', 'module_id', 'diploma_id');
    }

    /**
     * Relación con versiones (polimorfica)
     */
    public function versions(){
        return $this->morphMany(Version::class, 'versionable', 'entity_type', 'entity_id');
    }


    /**
     * obtener la ultima version publicada
     */
    public function latestVersion(){
        return $this->versions()
            ->where('status', 'published')
            ->latest()
            ->first();
    }

    /**
     * Scope para incluir datos de la última version
     */
    public function scopeWithLatestVersion($query) {
        $query->with(['versions' => function ($q) {
            $q->where('status', 'published')
              ->latest();
        }]);
    }

    public function getVersionByStatus($status = 'published'){
        return $this->versions()->where('status', $status)->first();
    }
}
