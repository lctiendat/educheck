<?php

namespace App\Enums;

enum RepeatEnum: int
{
    case NONE = 0;
    case DAILY = 1;
    case WEEKLY = 2;

    public function label(): string
    {
        return match ($this) {
            self::NONE => 'No Repeat',
            self::DAILY => 'Daily',
            self::WEEKLY => 'Weekly',
        };
    }
}
