<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Searchable;

class Material extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'format',
        'url',
        'resource_url',
        'status_url',
        'last_checked_at',
    ];

    protected $casts = [
        'status_url' => 'boolean',
        'last_checked_at' => 'datetime',
    ];
    /**
     * Relación M:M con módulos
     * Un material puede pertenecer a muchos módulos
     */
    public function modules()
    {
        return $this->belongsToMany(Module::class, 'material_module');
    }

    /**
     * Relación M:M con cursos
     * Un material puede pertenecer a muchos cursos
     */
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_material');
    }

    /**
     * Relación M:M con diplomas
     * Un material puede pertenecer a muchos diplomas
     */
    public function diplomas()
    {
        return $this->belongsToMany(Diploma::class, 'diploma_material');
    }
}
