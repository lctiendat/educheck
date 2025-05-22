<?php

namespace App\Helpers;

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
}
