<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Searchable;

class Course extends Model{
    /** @use HasFactory<\Database\Factories\CourseFactory> */
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'creation_date',             // Fecha de creación
        'start_date',                 // Fecha de inicio

        'title',                     // Título del curso
        'introduction',              // NUEVO: Introducción breve para listados
        'duration',                  // Duración del curso
        'description',               // Descripción
        'contenido',                 // NUEVO: Contenido detallado del curso
        'notes',                     // Notas adicionales
        
        'foto',                      // Foto del curso (opcional)
        
        'enrollment_requirements',   // Requisitos de inscripción
        
        'certification_requirements',// Requisitos de certificación
        'topic_id'                   // Clave foránea para el tema asociado
    ];

    protected $casts = [ // <-- Es para manejar la conversión de tipos
        'creation_date' => 'date',
        'start_date' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($course) {
            if (empty($course->creation_date)) {
                $course->creation_date = now();
            }
        });
    }

    public function modules()
    {
        return $this->belongsToMany(Module::class, 'course_module');
    }

    public function materials()
    {
        return $this->belongsToMany(Material::class, 'course_material');
    }

    public function authors()
    {
        return $this->belongsToMany(Author::class, 'course_author');
    }

    public function academicAreas()
    {
        return $this->belongsToMany(AcademicArea::class, 'course_academic_area'); // <-- Relación M:M con Áreas Académicas
    }

    // Relación 1:M con Topic
    
    public function topic(){

        return $this->belongsTo(Topic::class); // Relación 1:M (un curso pertenece a un único topic)
    }
    

    // Relación M:M con Diploma (un curso puede estar en varios diplomas)
    public function diplomas()
    {
        return $this->belongsToMany(Diploma::class, 'diploma_course');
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
