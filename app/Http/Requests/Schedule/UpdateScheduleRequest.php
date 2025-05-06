<?php

namespace App\Http\Requests\Schedule;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;

class UpdateScheduleRequest extends BaseRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "room_id" => "nullable|exists:rooms,id",
            "teacher_id" => "nullable|exists:teachers,id",
            "subject_id" => "nullable|exists:subjects,id",
            "start_time" => "nullable|date_format:H:i",
            "end_time" => "nullable|date_format:H:i|after:start_time",
            "date" => "nullable|date_format:Y-m-d",
        ];
    }
}
