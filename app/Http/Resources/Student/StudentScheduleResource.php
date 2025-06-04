<?php

namespace App\Http\Resources\Student;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentScheduleResource extends JsonResource
{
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
            "status" => $this->status,
            "has_attended" => $this->has_attended ?? null,
            "created_at" => $this->created_at,
            "updated_at" => $this->updated_at,
        ];
    }
}
