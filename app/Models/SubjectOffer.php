<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubjectOffer extends Model
{
    protected $fillable = [
        'subject_id',
        'classes_id',
        'semester_id',
        'teacher_id',
        'start_date',
        'end_date',
    ];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
    public function classes()
    {
        return $this->belongsTo(Classes::class);
    }
    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }
    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}
