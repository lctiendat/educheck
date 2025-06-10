<?php

namespace App\Models;

use App\Enums\LetterScoreEnum;

class Score extends Model
{
    protected $fillable = [
        'student_id',
        'subject_offer_id',
        'attendance',
        'checkpoint',
        'final_exam',
    ];

    protected $appends = [
        'attendance_score',
        'average4',
        'average10',
        'letter_score',
    ];

    public function getAttendanceScoreAttribute()
    {
        return $this->attendance !== 0 ? $this->attendance : $this->getAttendanceScore();
    }

    public function getAttendanceScore()
    {
        $student = $this->student;
        $offer = $this->subjectOffer;

        if (!$student || !$offer) return 0;

        $schedules = $offer->schedules;

        $totalSessions = $schedules->count();
        if ($totalSessions === 0) return 0;

        $absentCount = 0;

        foreach ($schedules as $schedule) {
            $attended = $schedule->attendance->contains('student_id', $student->id)
                || $schedule->qrCode?->attendances->contains('student_id', $student->id);

            if (!$attended) {
                $absentCount++;
            }
        }

        if ($absentCount > 2) {
            return 0;
        }

        $credit = $offer->subject->credit ?? 1;
        $maxScore = 10;
        $penaltyPerAbsence = ($maxScore / $credit) / $totalSessions;
        $score = $maxScore - ($absentCount * $penaltyPerAbsence * $credit);

        return max(0, round($score, 2));
    }


    function getAverage10Attribute()
    {
        $total = $this->attendance_score + $this->checkpoint + $this->final_exam;
        return $total > 0 ? round($total / 3, 2) : 0;
    }
    function getAverage4Attribute()
    {
        return round($this->average10 / 2.5, 2);
    }

    function getLetterScoreAttribute()
    {
        return LetterScoreEnum::scoreNumberToLetter($this->average4)->value;
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function subjectOffer()
    {
        return $this->belongsTo(SubjectOffer::class);
    }
}
