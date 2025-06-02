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
            "from_period" => "nullable|integer|in:1,2,3,4,5,6,7,8,9,10,11,12,13,14,15",
            "to_period" => "nullable|integer|in:2,3,4,5,6,7,8,9,10,11,12,13,14,15|gte:from_period",
            "date" => "nullable|date_format:Y-m-d",
        ];
    }
}
