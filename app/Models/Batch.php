<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;

class Batch extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'name'
    ];

    function classes()
    {
        return $this->hasMany(Classes::class);
    }
    
    function students()
    {
        return $this->hasMany(Student::class);
    }

    function semesters()
    {
        return $this->hasMany(Semester::class);
    }
}
