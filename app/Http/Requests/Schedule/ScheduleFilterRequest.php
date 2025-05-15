<?php

namespace App\Http\Requests\Schedule;

use App\Http\Requests\BaseRequest;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class ScheduleFilterRequest extends BaseRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "from_date" => "nullable|date_format:Y-m-d",
            "to_date" => "nullable|date_format:Y-m-d|after:from_date",
        ];
    }

    public function from_date()
    {
        return [
            "from_date" => $this->input("from_date", Carbon::now()->startOfWeek()->format("Y-m-d")),
        ];
    }

    public function to_date()
    {
        return [
            "to_date" => $this->input("to_date", Carbon::now()->endOfWeek(Carbon::SATURDAY)->format("Y-m-d")),
        ];
    }
}
