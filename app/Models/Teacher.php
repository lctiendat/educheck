<?php

namespace App\Models;

use App\Enums\RoleEnum;
use Illuminate\Database\Eloquent\SoftDeletes;

class Teacher extends Model
{
    use SoftDeletes;
    protected $table = "teachers";
    protected $fillable = [
        'user_id',
        'department_id',
        'start_working_date',
    ];

    protected $casts = [
        'start_working_date' => 'date',
    ];

    protected static function booted()
    {
        parent::booted();

        static::created(function ($model) {
            $model->user->role = RoleEnum::TEACHER;
            $model->user->save();
        });
    }

    function toSearchableArray()
    {
        $array = $this->toArray();
        unset($array['user']['address']);
        return array_merge(
            $array,
            [
                'full_name' => $this->user->full_name,
                'email' => $this->user->email,
            ]
        );
    }

    function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    function subjectOffers()
    {
        return $this->hasMany(SubjectOffer::class);
    }
}
