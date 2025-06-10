<?php

namespace App\Models;

use App\Enums\RoleEnum;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Query\Builder;

class Student extends Model
{
    use SoftDeletes;
    protected $fillable = [
        "enrollment_date",
        "graduation_date",
        "major_id",
        "user_id",
        "status",
        "classes_id",
    ];

    protected $dates = ["enrollment_date", "graduation_date"];

    protected static function booted()
    {
        parent::booted();

        static::created(function ($model) {
            $model->user->role = RoleEnum::STUDENT;
            $model->user->save();
        });
    }

    public function hasAttendedSchedule(Schedule $schedule): bool
    {
        return $schedule->attendance->contains('student_id', $this->id)
            || $schedule->qrCode?->attendances->contains('student_id', $this->id);
    }


    function toSearchableArray()
    {
        $lastName = explode(' ', $this->user->full_name);
        $array = $this->toArray();
        unset($array['user']['address']);
        return array_merge(
            $array,
            [
                'has_class' => $this->classes_id !== null,
                'full_name' => $this->user->full_name,
                'email' => $this->user->email,
                'name' => end($lastName),
            ]
        );
    }

    function user()
    {
        return $this->belongsTo(User::class);
    }
    function major()
    {
        return $this->belongsTo(Major::class);
    }
    function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    function classes()
    {
        return $this->belongsTo(Classes::class);
    }

    function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    function scores()
    {
        return $this->hasMany(Score::class);
    }

    function getScoresBySubjectOffer(SubjectOffer $subjectOffer)
    {
        return $this->scores()->where('subject_offer_id', $subjectOffer->id)->first();
    }
}
