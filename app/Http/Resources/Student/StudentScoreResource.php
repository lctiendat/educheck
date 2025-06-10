<?php

namespace App\Http\Resources\Student;

use App\Http\Resources\Score\ScoreShortResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentScoreResource extends JsonResource
{
    protected $subjectOffer;

    public function withSubjectOffer($subjectOffer)
    {
        $this->subjectOffer = $subjectOffer;
        return $this;
    }

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->id,
            "first_name" => $this->user->first_name,
            "last_name" => $this->user->last_name,
            "full_name" => $this->user->full_name,
            "email" => $this->user->email,
            "gender" => $this->user->gender,
            "date_of_birth" => $this->user->date_of_birth,
            "address" => $this->user->address,
            "phone_number" => $this->user->phone_number,
            "score" => new ScoreShortResource($this->getScoresBySubjectOffer($this->subjectOffer)),
            "created_at" => $this->created_at,
            "updated_at" => $this->updated_at
        ];
    }
}
