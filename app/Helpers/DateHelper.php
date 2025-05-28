<?php

namespace App\Helpers;

use App\Enums\LesssonPeriodEnum;
use App\Traits\DateTrait;
use Carbon\Carbon;

class DateHelper
{
    use DateTrait;

    /**
     * Summary of checkAvaiableTimeRanger
     * @param mixed $startTime
     * @param mixed $endTime
     * @return bool
     */
    static function checkAvailableTimeRanger($startTime, $endTime)
    {
        $date = self::getCurrentDate();
        $startDateTime = Carbon::parse($date . ' ' . $startTime);
        $endDateTime = Carbon::parse($date . ' ' . $endTime);
        $now = Carbon::now();
        return $now->between($startDateTime, $endDateTime);
    }

    /**
     * Summary of getPeriodsFromTimeRange
     * @param string $startTime
     * @param string $endTime
     * @return int[]
     */
    static function getPeriodsFromTimeRange(string $startTime, string $endTime): array
    {
        $start = strtotime($startTime);
        $end = strtotime($endTime);
        $periods = [];

        foreach (LesssonPeriodEnum::cases() as $period) {
            [$periodStart, $periodEnd] = $period->timeRange();
            $periodStartTime = strtotime($periodStart);
            $periodEndTime = strtotime($periodEnd);

            if ($start < $periodEndTime && $end > $periodStartTime) {
                $periods[] = $period->value;
            }
        }

        return $periods;
    }
}
