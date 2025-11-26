<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use HasFactory;

    // Campos que se pueden asignar en masa
    protected $fillable = [
        'name',
        'last_name',
        'dni',
        'email',
        'specialty',
    ];

    /**
     * Relación M:M con diplomas
     * Un autor puede estar asociado a muchos diplomas
     */
    public function diplomas()
    {
        return $this->belongsToMany(Diploma::class, 'diploma_author');
    }

    /**
     * Relación M:M con cursos
     * Un autor puede estar asociado a muchos cursos
     */
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_author');
    }

    /**
     * Relación M:M con módulos
     * Un autor puede estar asociado a muchos módulos
     */
    public function modules()
    {
        return $this->belongsToMany(Module::class, 'author_module');
    }
}
