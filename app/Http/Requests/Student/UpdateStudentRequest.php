<?php

namespace App\Http\Requests\Student;

use App\Http\Requests\BaseRequest;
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
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:users,email,' . $this->route('student')->user->id,
            'gender' => 'nullable|in:0,1,2',
            'date_of_birth' => 'nullable|date|before:today',
            'address' => 'nullable|string|max:255',
            'phone_number' => 'nullable|string|max:15',
            'enrollment_date' => 'nullable|date|before:today',
            'graduation_date' => 'nullable|date|after:enrollment_date',
            'status' => 'nullable|in:0,1,2,3,4',
            'major_id' => 'nullable|exists:majors,id',
            'batch_id' => 'nullable|exists:batches,id',
            'classes_id' => 'nullable|exists:classes,id',
        ];
    }
}
