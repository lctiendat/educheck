<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Room extends Model
{
    use HasFactory;
    protected $fillable = [
        'name'
    ];

    function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}
