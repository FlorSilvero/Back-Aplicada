<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Searchable;

class Diploma extends Model{
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'creation_date',                 // Fecha de creación
        'start_date',                    // Fecha de inicio

        // Campos basicos
        'title',                         // Título del diploma
        'introduction',                  // Introducción
        'duration',                      // Duración
        'description',                   // Descripción
        'contenido',                     // Contenido
        'notes',                         // Notas adicionales

        // Multimedia
        'foto',                          // Foto/imagen del diploma (opcional)

        // Requisitos
        'enrollment_requirements',       // Requisitos de inscripción
        'certification_requirements',    // Requisitos de certificación

        // Relaciones
        'topic_id',                      // Clave foránea para el tema asociado 1:M
    ];

    protected $casts = [ // <-- Es para manejar la conversión de tipos
        'creation_date' => 'date',
        'start_date' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($diploma) {
            if (empty($diploma->creation_date)) {
                $diploma->creation_date = now(); // Fecha de creación por defecto
            }
        });
    }

    public function courses() {
        return $this->belongsToMany(Course::class, 'diploma_course'); // <-- Relación M:M con Cursos
    }

    public function modules() {
        return $this->belongsToMany(Module::class, 'diploma_module'); // <-- Relación M:M con Módulos
    }

    public function materials() {
        return $this->belongsToMany(Material::class, 'diploma_material'); // <-- Relación M:M con Materiales
    }

    public function authors() {
        return $this->belongsToMany(Author::class, 'diploma_author'); // <-- Relación M:M con Autores
    }

    // Relación M:M con Áreas Académicas
    public function academicAreas() {
        return $this->belongsToMany(AcademicArea::class, 'diploma_academic_area'); // <-- Relación M:M con Áreas Académicas
    }

    // Relación 1:M con Topic: Un diploma pertenece a un tema
    public function topic() {
        return $this->belongsTo(Topic::class, 'topic_id'); // Relación 1:M con Tema Académico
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

}
