<?php

namespace App\Http\Requests\Subject;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;

class CreateSubjectRequest extends BaseRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "name" => "required|string|max:255|unique:subjects,name",
            "credit" => "nullable|integer|min:1|max:10",
            "major_id"=> "required|exists:majors,id",
        ];
    }
}
