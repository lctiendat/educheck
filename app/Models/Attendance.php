<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'student_id',
        'qr_code_id',
        'check_in_at',
        'schedule_id',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function qrCode()
    {
        return $this->belongsTo(QrCode::class);
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }
}
