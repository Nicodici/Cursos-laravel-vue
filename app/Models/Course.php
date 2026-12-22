<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $guarded = [];

    public function category()
    {
        // muchos cursos pertenecen a una categoria
        return $this->belongsTo(Category::class);
    }

    public function levels()
    {
        // muchos cursos pueden tener muchos niveles
        return $this->belongsToMany(Level::class);
    }
}
