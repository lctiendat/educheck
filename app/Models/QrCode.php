<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrCode extends Model
{
    protected $fillable = [
        'schedule_id',
        'date',
        'code',
        'expired_at',
        'status',
    ];

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
