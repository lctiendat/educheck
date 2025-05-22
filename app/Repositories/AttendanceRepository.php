<?php

namespace App\Repositories;

use App\Models\Attendance;
use App\Traits\DateTrait;

class AttendanceRepository extends BaseRepository
{
    use DateTrait;
    public function __construct(Attendance $model)
    {
        parent::__construct($model);
    }

    /**
     * Summary of checkAlreadyAttendance
     * @param mixed $studentId
     * @param mixed $qrCodeId
     */
    public function checkAlreadyAttendance($studentId, $qrCodeId)
    {
        return $this->model::where('student_id', $studentId)
            ->where('qr_code_id', $qrCodeId)
            ->exists();
    }

    /**
     * Summary of checkAlreadyAttendanceByDate
     * @param mixed $studentId
     * @param mixed $scheduleId
     */
    public function checkAlreadyAttendanceByDate($studentId, $scheduleId)
    {
        return $this->model::where('student_id', $studentId)
            ->where('schedule_id', $scheduleId)
            ->whereDate('check_in_at', $this->getCurrentDate())
            ->exists();
    }
}
