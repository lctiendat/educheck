<?php

namespace App\Models;

class Score extends Model
{
    protected $fillable = [
        'student_id',
        'subject_offer_id',
        'attendance',
        'checkpoint',
        'final_exam',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function subjectOffer()
    {
        return $this->belongsTo(SubjectOffer::class);
    }
}
