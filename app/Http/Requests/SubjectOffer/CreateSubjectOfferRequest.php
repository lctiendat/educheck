<?php

namespace App\Http\Requests\SubjectOffer;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;

class CreateSubjectOfferRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "subject_id" => "required|exists:subjects,id",
            "classes_id" => "required|exists:classes,id",
            "semester_id" => "required|exists:semesters,id",
            "teacher_id" => "required|exists:teachers,id",
            "start_date" => "required|date|date_format:Y-m-d|after_or_equal:today",
            "end_date" => "required|date|date_format:Y-m-d|after:start_date",
        ];
    }
}
