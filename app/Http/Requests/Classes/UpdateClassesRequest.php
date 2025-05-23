<?php

namespace App\Http\Requests\Classes;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;

class UpdateClassesRequest extends BaseRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "name" => "nullable|string|max:255|unique:classes,name," . $this->route('class')->id,
            "major_id" => "nullable|exists:majors,id",
            "batch_id" => "nullable|exists:batches,id",
        ];
    }
}
