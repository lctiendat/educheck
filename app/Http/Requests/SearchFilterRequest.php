<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchFilterRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'query'      => 'nullable|string|max:255',
            'filters'    => 'nullable|array',
            'sort_by'    => 'nullable|string|max:50',
            'sort_order' => 'nullable|in:asc,desc',
            'per_page'   => 'nullable|integer|min:1|max:100',
            'page'       => 'nullable|integer|min:1',
        ];
    }

    public function filters(): array
    {
        return [
            'query' => $this->input('query', ''),
            'filters' => $this->input('filters', []),
        ];
    }

    public function sort(): array
    {
        return [
            'sort_by' => $this->input('sort_by', 'created_at'),
            'sort_order' => $this->input('sort_order', 'desc'),
        ];
    }

    public function pagination(): array
    {
        return [
            'page'     => $this->input('page', 1),
            'per_page' => $this->input('per_page', 10),
        ];
    }
}
