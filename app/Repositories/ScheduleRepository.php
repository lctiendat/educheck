<?php

namespace App\Repositories;

use App\Enums\LesssonPeriodEnum;
use App\Models\Schedule;
use App\Models\Student;
use App\Traits\DateTrait;
use Carbon\Carbon;

class ScheduleRepository extends BaseRepository
{
    use DateTrait;
    protected $studentModel;
    public function __construct(Schedule $model, Student $studentModel)
    {
        parent::__construct($model);
        $this->studentModel = $studentModel;
        $this->model = $model;
    }

    /**
     * Summary of checkExistingSchedule
     * @param mixed $data
     */
    public function checkExistingSchedule($data, $excludeScheduleId)
    {
        $query = $this->model
            ->where('room_id', $data->room_id)
            ->where('date', $data->date)
            ->where(function ($q) use ($data) {
                $startTime = LesssonPeriodEnum::from($data->from_period)->timeRange()[0];
                $endTime = LesssonPeriodEnum::from($data->to_period)->timeRange()[1];

                $q->where(function ($q2) use ($startTime, $endTime) {
                    $q2->where('start_time', '<', $endTime)
                        ->where('end_time', '>', $startTime);
                });
            });
        if ($excludeScheduleId) {
            $query->where('id', '!=', $excludeScheduleId);
        }
        return $query->first();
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

    /**
     * Summary of getScheduleOfStudent
     * @param mixed $studentId
     * @param mixed $fromDate
     * @param mixed $toDate
     * @return \Illuminate\Database\Eloquent\Collection<int, Schedule>
     */
    public function getScheduleOfStudent($studentId, $fromDate, $toDate)
    {
        $student = $this->studentModel::with('classes')->find($studentId);
        return $this->model::whereHas('subjectOffer', function ($query) use ($student) {
            $query->where('classes_id', $student->classes_id);
        })
            ->whereBetween('date', [$fromDate, $toDate])
            ->get();
    }

    /**
     * Summary of getPeriodAvailable
     * @param mixed $roomId
     * @param mixed $date
     */
    public function getPeriodAvailable($roomId, $date)
    {
        return $this->model::where('room_id', $roomId)
            ->where('date', $date)
            ->get();
    }

    /**
     * Summary of getTeachingToday
     * @param mixed $teacherId
     */
    public function getTeachingToday($teacherId)
    {
        return $this->model::whereHas('subjectOffer', function ($query) use ($teacherId) {
            $query->where('teacher_id', $teacherId);
        })
            ->currentDate()
            ->get();
    }
}
