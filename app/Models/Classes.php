<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;

class Classes extends Model
{
    protected $fillable = [
        "name",
        "major_id",
        "batch_id"
    ];

    function major()
    {
        return $this->belongsTo(Major::class);
    }

    function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    function students()
    {
        return $this->hasMany(Student::class);
    }

    function subjectOffers()
    {
        return $this->hasMany(SubjectOffer::class);
    }
}
