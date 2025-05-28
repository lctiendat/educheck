<?php

namespace App\Http\Requests\Schedule;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;

class GetPeriodsAvailableRequest extends BaseRequest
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
            "date" => "required|date_format:Y-m-d|after_or_equal:today",
        ];
    }
}
