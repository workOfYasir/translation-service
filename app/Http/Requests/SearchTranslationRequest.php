<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchTranslationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'key'    => 'nullable|string',
            'value'  => 'nullable|string',
            'locale' => 'nullable|string|size:2',
            'tags'   => 'nullable', // Can be string (comma separated) or array
            'per_page' => 'nullable|integer|min:1|max:100',
        ];
    }
}
