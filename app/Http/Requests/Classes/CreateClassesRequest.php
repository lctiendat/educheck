<?php

namespace App\Http\Requests\Classes;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;

class CreateClassesRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "name"=> "required|string|max:255|unique:classes,name",
            "major_id"=> "required|exists:majors,id",
            "batch_id"=> "required|exists:batches,id",
        ];
    }
}
