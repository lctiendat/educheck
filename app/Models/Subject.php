<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;

class Subject extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'name',
        'credit',
        'major_id',
    ];

    function major()
    {
        return $this->belongsTo(Major::class, 'major_id');
    }

    function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}
