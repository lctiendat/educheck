<?php

namespace App\Http\Resources\Classes;

use App\Http\Resources\Batch\BatchResource;
use App\Http\Resources\Major\MajorResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClassesResource extends JsonResource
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
            "name" => $this->name,
            "major" => new MajorResource($this->major),
            "batch" => new BatchResource($this->batch),
            "created_at" => $this->created_at,
            "updated_at" => $this->updated_at,
        ];
    }
}
