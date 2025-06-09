<?php

namespace App\Enums;

enum LetterScoreEnum: string
{
    case A = 'A';
    case B = 'B';
    case C = 'C';
    case D = 'D';
    case F = 'F';

    public static function scoreNumberToLetter(int $score): self
    {
        return match (true) {
            $score >= 9 => self::A,
            $score >= 8 => self::B,
            $score >= 7  => self::C,
            $score >= 6 => self::D,
            default => self::F,
        };
    }
}
