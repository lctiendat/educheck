<?php

namespace App\Http\Requests\Teacher;

use App\Http\Requests\BaseRequest;
use App\Rules\OnlyEmailRule;
use App\Rules\OnlyLettersAndSpacesRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateTeacherRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:255', new OnlyLettersAndSpacesRule],
            'last_name' => ['required', 'string', 'max:255', new OnlyLettersAndSpacesRule],
            'email' => ['required', 'email', 'unique:users,email', new OnlyEmailRule],
            'gender' => 'required|in:0,1,2',
            'date_of_birth' => 'required|date|before:today',
            'address' => 'nullable|string|max:255',
            'phone_number' => 'nullable|string|max:15',
            'department_id' => 'nullable|exists:departments,id',
            'start_working_date' => 'required|date',
        ];
    }
}
