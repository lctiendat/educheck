<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Schedule extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'subject_offer_id',
        'room_id',
        'start_time',
        'end_time',
        'date',
    ];

    protected $dates = ['start_time', 'end_time', 'date'];


    function getIsAttendanceAttribute()
    {
        $studentId = Auth::user()?->student?->id;
        return $this?->attendance()->where('student_id', $studentId)->exists()
        || $this?->qrCode?->attendances()->where('student_id', $studentId)->exists();
    }

    function room()
    {
        return $this->belongsTo(Room::class);
    }

    function subjectOffer()
    {
        return $this->belongsTo(SubjectOffer::class);
    }

    function qrCode()
    {
        return $this->hasOne(QrCode::class);
    }

    function attendance()
    {
        return $this->hasMany(Attendance::class);
    }
}
