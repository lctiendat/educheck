<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends Model
{

    protected $fillable = [
        'name'
    ];

    function majors()
    {
        return $this->hasMany(Major::class);
    }
}