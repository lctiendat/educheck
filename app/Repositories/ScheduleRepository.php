<?php

namespace App\Repositories;

use App\Enums\LesssonPeriodEnum;
use App\Models\Schedule;
use App\Models\Student;
use Carbon\Carbon;

class ScheduleRepository extends BaseRepository
{
    public function __construct(Schedule $model)
    {
        parent::__construct($model);
    }

    /**
     * Summary of checkExistingSchedule
     * @param mixed $data
     */
    public function checkExistingSchedule($data)
    {
        $startTime = Carbon::createFromFormat('H:i', LesssonPeriodEnum::from($data['from_period'])->timeRange()[0]);
        $endTime = Carbon::createFromFormat('H:i', LesssonPeriodEnum::from($data['to_period'])->timeRange()[1]);

        return $this->model::where('room_id', $data['room_id'])
            ->where('date', $data['date'])
            ->get()
            ->filter(function ($schedule) use ($startTime, $endTime) {
                $existingStart = Carbon::createFromFormat('H:i:s', $schedule->start_time);
                $existingEnd = Carbon::createFromFormat('H:i:s', $schedule->end_time);
                return $startTime < $existingEnd && $endTime > $existingStart;
            })
            ->isNotEmpty();
    }

    /**
     * Summary of getScheduleOfTeacher
     * @param mixed $teacherId
     * @param mixed $fromDate
     * @param mixed $toDate
     */
    public function getScheduleOfTeacher($teacherId, $fromDate, $toDate)
    {
        return $this->model::whereHas('subjectOffer', function ($query) use ($teacherId) {
            $query->where('teacher_id', $teacherId);
        })
            ->whereBetween('date', [$fromDate, $toDate])
            ->get();
    }

    public function getScheduleOfStudent($studentId, $fromDate, $toDate)
    {
        $student = Student::with('classes')->find($studentId);
        return Schedule::whereHas('subjectOffer', function ($query) use ($student) {
            $query->where('classes_id', $student->classes_id);
        })
            ->whereBetween('date', [$fromDate, $toDate])
            ->get();
    }
}
