<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Major extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'department_id',
    ];

    function department()
    {
        return $this->belongsTo(Department::class);
    }

    function subjects()
    {
        return $this->hasMany(Subject::class);
    }
}
