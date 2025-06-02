<?php

namespace App\Http\Resources\Schedule;

use App\Http\Resources\Room\RoomResource;
use App\Http\Resources\Subject\SubjectResource;
use App\Http\Resources\Teacher\TeacherResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ScheduleDetailResource extends JsonResource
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
            'room' => new RoomResource($this->room),
            'subject' => new SubjectResource($this->subjectOffer->subject),
            'teacher' => new TeacherResource($this->subjectOffer->teacher),
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'is_attendance' => $this->is_attendance,
            'date' => $this->date,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
