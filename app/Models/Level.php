<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Level extends Model
{
    protected $guarded = [];

    public function courses()
    {
        //muchos niveles pueden tener muchos cursos
        return $this->belongsToMany(Course::class);
    }
}
