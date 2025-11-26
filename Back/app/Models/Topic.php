<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Topic extends Model
{
    /** @use HasFactory<\Database\Factories\TopicFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    // Relación uno a muchos: Un tema puede tener muchos diplomas
    public function diplomas()
    {
        return $this->hasMany(Diploma::class, 'topic_id');
    }

    // Relación muchos a muchos con Courses
    public function courses()
    {
        return $this->hasMany(Course::class); // Relación 1:M (un topic tiene muchos cursos)
    }

    // Relación uno a muchos: Un tema puede tener muchos módulos
    public function modules()
    {
        return $this->hasMany(Module::class, 'topic_id'); // Relación 1:M (un topic tiene muchos módulos)
    }
}
