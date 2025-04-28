<?php

namespace App\Http\Requests;

class DepartmentRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            "name"=> "required|string|max:255",
        ];
    }
}
