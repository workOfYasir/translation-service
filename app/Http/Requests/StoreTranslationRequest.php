<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTranslationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'locale'  => 'required|string|size:2',
            'key'     => 'required|string|max:255',
            'value'   => 'required|string',
            'tags'    => 'nullable|array',
            'tags.*'  => 'string|max:50',
        ];
    }
}
