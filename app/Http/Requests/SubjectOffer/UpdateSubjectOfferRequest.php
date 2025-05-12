<?php

namespace App\Http\Requests\SubjectOffer;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSubjectOfferRequest extends BaseRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "subject_id" => "nullable|exists:subjects,id",
            "classes_id" => "nullable|exists:classes,id",
            "semester_id" => "nullable|exists:semesters,id",
            "teacher_id" => "nullable|exists:teachers,id",
            "start_date" => "nullable|date|date_format:Y-m-d|after_or_equal:today",
            "end_date" => "nullable|date|date_format:Y-m-d|after:start_date",
        ];
    }
}
