<?php

namespace App\Traits;

use Carbon\Carbon;
use Carbon\CarbonPeriod;

trait DateTrait
{

    /**
     * Summary of getDateExcludeSunday
     * @param mixed $startDate
     * @param mixed $endDate
     * @return array
     */
    static function getDateExcludeSunday($startDate, $endDate)
    {
        $dates = [];
        $startDate = Carbon::createFromFormat('Y-m-d', $startDate);
        $endDate = Carbon::createFromFormat('Y-m-d', $endDate);

        $period = CarbonPeriod::create($startDate, $endDate);

        foreach ($period as $date) {
            if ($date->dayOfWeek !== Carbon::SUNDAY) {
                $dates[] = $date->format('Y-m-d');
            }
        }
        return $dates;
    }

    /**
     * Summary of getSpecificWeekdaysBetween
     * @param mixed $start
     * @param mixed $end
     * @param mixed $weekday
     * @return string[]
     */
    static function getSpecificWeekdaysBetween($start, $end, $weekday)
    {
        $startDate = Carbon::createFromFormat('Y-m-d', $start);
        $endDate = Carbon::createFromFormat('Y-m-d', $end);
        while ($startDate->dayOfWeek !== $weekday && $startDate->lte($endDate)) {
            $startDate->addDay();
        }
        $dates = [];
        while ($startDate->lte($endDate)) {
            $dates[] = $startDate->copy()->format('Y-m-d');
            $startDate->addWeek();
        }
        return $dates;
    }

    static function getCurrentDate()
    {
        return Carbon::now()->format('Y-m-d');
    }
    static function getCurrentDateTime()
    {
        return Carbon::now()->format('Y-m-d H:i:s');
    }

    static function getCurrentTime()
    {
        return Carbon::now()->format('H:i:s');
    }
}
