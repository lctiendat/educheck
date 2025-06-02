<?php

namespace App\Enums;

enum LesssonPeriodEnum: int
{
    case PERIOD_1 = 1;
    case PERIOD_2 = 2;
    case PERIOD_3 = 3;
    case PERIOD_4 = 4;
    case PERIOD_5 = 5;
    case PERIOD_6 = 6;
    case PERIOD_7 = 7;
    case PERIOD_8 = 8;
    case PERIOD_9 = 9;
    case PERIOD_10 = 10;
    case PERIOD_11 = 11;
    case PERIOD_12 = 12;
    case PERIOD_13 = 13;
    case PERIOD_14 = 14;
    case PERIOD_15 = 15;

    public function timeRange(): array
    {
        return match ($this) {
            self::PERIOD_1 => ['07:00', '07:45'],
            self::PERIOD_2 => ['07:55', '08:40'],
            self::PERIOD_3 => ['08:55', '09:40'],
            self::PERIOD_4 => ['09:50', '10:35'],
            self::PERIOD_5 => ['10:45', '11:30'],
            self::PERIOD_6 => ['13:00', '13:45'],
            self::PERIOD_7 => ['14:00', '14:45'],
            self::PERIOD_8 => ['14:55', '15:40'],
            self::PERIOD_9 => ['15:50', '16:35'],
            self::PERIOD_10 => ['16:45', '17:30'],
            self::PERIOD_11 => ['18:00', '18:45'],
            self::PERIOD_12 => ['19:00', '19:45'],
            self::PERIOD_13 => ['19:55', '20:40'],
            self::PERIOD_14 => ['20:50', '21:35'],
            self::PERIOD_15 => ['21:45', '22:30'],
        };
    }
}
