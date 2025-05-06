<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'room_id',
        'teacher_id',
        'subject_id',
        'start_time',
        'end_time',
        'date'
    ];

    protected $dates = ['start_time', 'end_time', 'date'];

    protected $casts = [
        'date' => 'date:Y-m-d',
    ];
    
    function room()
    {
        return $this->belongsTo(Room::class);
    }

    function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
