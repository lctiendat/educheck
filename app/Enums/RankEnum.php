<?php

namespace App\Enums;

enum RankEnum: string
{
    case BAD = 'BAD';
    case AVERAGE = 'AVERAGE';
    case GOOD = 'GOOD';
    case EXCELLENT = 'EXCELLENT';

    public static function getRankByScore(int $score): self
    {
        return match (true) {
            $score >= 9 => self::EXCELLENT,
            $score >= 8 => self::GOOD,
            $score >= 7  => self::AVERAGE,
            $score >= 6 => self::BAD,
            default => self::BAD,
        };
    }
}
