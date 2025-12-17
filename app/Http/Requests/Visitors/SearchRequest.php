<?php

namespace App\Http\Requests\Visitors;

use Illuminate\Foundation\Http\FormRequest;

class SearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Update if you add authorization
    }

    public function rules(): array
    {
        return [
            'search' => 'nullable|string|max:255',
            'radius_km' => 'nullable|numeric|min:1|max:100',
        ];
    }
}
