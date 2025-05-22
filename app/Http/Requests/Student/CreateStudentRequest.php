<?php

namespace App\Http\Requests\Student;

use App\Http\Requests\BaseRequest;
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
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'gender' => 'required|in:0,1,2',
            'date_of_birth' => 'required|date|before:today',
            'address' => 'nullable|string|max:255',
            'phone_number' => 'nullable|string|max:15',
            'enrollment_date' => 'required|date|date_format:Y-m-d|before:today',
            'graduation_date' => 'required|date|date_format:Y-m-d|after:enrollment_date',
            'major_id' => 'required|exists:majors,id',
            'batch_id' => 'required|exists:batches,id',
            'classes_id ' => 'required|exists:classes,id',
        ];
    }
}
