<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTranslationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'locale'  => 'sometimes|string|size:2',
            'key'     => 'sometimes|string|max:255',
            'value'   => 'sometimes|string',
            'tags'    => 'nullable|array',
            'tags.*'  => 'string|max:50',
        ];
    }
}
