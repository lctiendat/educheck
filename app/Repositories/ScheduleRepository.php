<?php

namespace App\Repositories;

use App\Enums\LesssonPeriodEnum;
use App\Models\Schedule;
use Carbon\Carbon;

class ScheduleRepository extends BaseRepository
{
    public function __construct(Schedule $model)
    {
        parent::__construct($model);
    }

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
}
