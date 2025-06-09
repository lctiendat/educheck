<?php

namespace App\Http\Requests\Teacher;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;

class GiveScoreRequest extends BaseRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'attendance' => 'nullable|numeric|min:0|max:10',
            'checkpoint' => 'nullable|numeric|min:0|max:10',
            'final_exam' => 'nullable|numeric|min:0|max:10',
        ];
    }
}
