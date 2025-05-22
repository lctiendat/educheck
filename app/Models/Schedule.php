<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;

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
