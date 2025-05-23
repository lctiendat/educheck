<?php

namespace App\Http\Resources\Teacher;

use App\Http\Resources\Department\DepartmentResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeacherResource extends JsonResource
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
            "first_name" => $this->user?->first_name,
            "last_name" => $this->user?->last_name,
            "full_name" => $this->user?->full_name,
            "email" => $this->user?->email,
            "gender" => $this->user?->gender,
            "date_of_birth" => $this->user?->date_of_birth,
            "address" => $this->user?->address,
            "phone_number" => $this->user?->phone_number,
            "department" => new DepartmentResource($this->department),
            "start_working_date" => $this->start_working_date,
            "created_at" => $this->created_at,
            "updated_at" => $this->updated_at,
        ];
    }
}
