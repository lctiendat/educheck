<?php

namespace App\Http\Requests\Schedule;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;

class CreateScheduleRequest extends BaseRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "room_id" => "required|exists:rooms,id",
            "teacher_id" => "required|exists:teachers,id",
            "subject_id" => "required|exists:subjects,id",
            "start_time" => "required|date_format:H:i",
            "end_time" => "required|date_format:H:i|after:start_time",
            "date" => "required|date_format:Y-m-d",
        ];
    }
}
