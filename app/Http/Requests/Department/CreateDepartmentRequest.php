<?php

namespace App\Http\Requests\Department;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;

class CreateDepartmentRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            "name" => "required|string|max:255|unique:departments,name",
        ];
    }
}
