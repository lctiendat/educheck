<?php

namespace App\Http\Resources\SubjectOffer;

use App\Http\Resources\Classes\ClassesResource;
use App\Http\Resources\Schedule\ScheduleResource;
use App\Http\Resources\Semester\SemesterResource;
use App\Http\Resources\Subject\SubjectResource;
use App\Http\Resources\Teacher\TeacherResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ScheduleSubjectOfferResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'subject' => new SubjectResource($this->subject),
            'classes' => new ClassesResource($this->classes),
            'semester' => new SemesterResource($this->semester),
            'teacher' => new TeacherResource($this->teacher),
            'schedules' => ScheduleResource::collection($this->schedules),
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
