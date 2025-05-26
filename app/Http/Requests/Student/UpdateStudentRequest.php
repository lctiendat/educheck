<?php

namespace App\Http\Requests\Student;

use App\Http\Requests\BaseRequest;
use App\Rules\OnlyEmailRule;
use App\Rules\OnlyLettersAndSpacesRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateStudentRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['nullable', 'string', 'max:255', new OnlyLettersAndSpacesRule],
            'last_name' => ['nullable', 'string', 'max:255', new OnlyLettersAndSpacesRule],
            'email' => [
                'nullable',
                'email',
                'unique:users,email,' . $this->route('student')->user->id,
                new OnlyEmailRule
            ],
            'gender' => 'nullable|in:0,1,2',
            'date_of_birth' => 'nullable|date|before:today',
            'address' => 'nullable|string|max:255',
            'phone_number' => 'nullable|string|max:15',
            'enrollment_date' => 'nullable|date|before:today',
            'graduation_date' => 'nullable|date|after:enrollment_date',
            'status' => 'nullable|in:0,1,2,3,4',
            'major_id' => 'nullable|exists:majors,id',
            'classes_id' => 'nullable|exists:classes,id',
        ];
    }
}
