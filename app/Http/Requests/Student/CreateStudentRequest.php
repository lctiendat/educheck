<?php

namespace App\Http\Requests\Student;

use App\Http\Requests\BaseRequest;
use App\Rules\OnlyEmailRule;
use App\Rules\OnlyLettersAndSpacesRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateStudentRequest extends BaseRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:255', new OnlyLettersAndSpacesRule],
            'last_name' => ['required', 'string', 'max:255', new OnlyLettersAndSpacesRule],
            'email' => ['required', 'email', 'unique:users,email', new OnlyEmailRule],
            'gender' => 'required|in:0,1,2',
            'date_of_birth' => 'required|date|before:today|before:enrollment_date',
            'address' => 'nullable|string|max:255',
            'phone_number' => 'nullable|string|max:15',
            'enrollment_date' => 'required|date|date_format:Y-m-d|before:today',
            'graduation_date' => 'required|date|date_format:Y-m-d|after:enrollment_date',
            'major_id' => 'nullable|exists:majors,id',
            'batch_id' => 'nullable|exists:batches,id',
            'classes_id' => 'nullable|exists:classes,id',
        ];
    }
}
