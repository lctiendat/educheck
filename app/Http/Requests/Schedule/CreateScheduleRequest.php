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
            "from_period" => "required|integer|in:1,2,3,4,5,6,7,8,9,10",
            "to_period" => "required|integer|in:2,3,4,5,6,7,8,9,10|gt:from_period",
            "start_date" => "nullable|date_format:Y-m-d|after_or_equal:today",
            "end_date" => "nullable|date_format:Y-m-d|after:start_date",
            "weekday" => "nullable|in:0,1,2,3,4,5,6",
            "repeat" => "nullable|in:0,1,2",
            "date" => "nullable|date_format:Y-m-d|after_or_equal:today",
        ];
    }
}
