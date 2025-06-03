<?php

namespace App\Models;

use App\Traits\DateTrait;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Schedule extends Model
{
    use SoftDeletes, DateTrait;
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

    function getAvailableCurrentTimeAttribute()
    {
        return $this->where('date', $this->getCurrentDate())
            ->whereTime('start_time', '<=', $this->getCurrentTime())
            ->whereTime('end_time', '>=', $this->getCurrentTime())
            ->exists();
    }

    function scopeCurrentDate($query)
    {
        return $query->where('date', $this->getCurrentDate());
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
