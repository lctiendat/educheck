<?php

namespace App\Http\Resources\Score;

use App\Http\Resources\Student\StudentResource;
use App\Http\Resources\SubjectOffer\SubjectOfferResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ScoreResource extends JsonResource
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
            'student' => new StudentResource($this->student),
            'subject_offer' => new SubjectOfferResource($this->subjectOffer),
            'attendance' => $this->attendance_score,
            'checkpoint' => $this->checkpoint,
            'final_exam' => $this->final_exam,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
