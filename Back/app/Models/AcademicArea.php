<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicArea extends Model
{
    /** @use HasFactory<\Database\Factories\AcademicAreaFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    // Relación muchos a muchos con Diplomas
    public function diplomas()
    {
        return $this->belongsToMany(Diploma::class, 'diploma_academic_area'); // <-- Relación M:M con Diplomas
    }

    // Relación muchos a muchos con Courses
    public function courses()
    {
        return $this->belongsToMany(course::class, 'course_academic_area');
    }

    // Relación muchos a muchos con Modules
    public function modules()
    {
        return $this->belongsToMany(module::class, 'module_academic_area');
    }
}
