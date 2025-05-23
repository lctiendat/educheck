<?php

namespace App\Http\Resources\Student;

use App\Http\Resources\Batch\BatchResource;
use App\Http\Resources\Classes\ClassesResource;
use App\Http\Resources\Major\MajorResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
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
            "enrollment_date" => $this->enrollment_date,
            "graduation_date" => $this->graduation_date,
            "status" => $this->status,
            "major" => new MajorResource($this->major),
            "batch" => new BatchResource($this->batch),
            "classroom" => new ClassesResource($this->classes),
            "created_at" => $this->created_at,
            "updated_at" => $this->updated_at,
        ];
    }
}
