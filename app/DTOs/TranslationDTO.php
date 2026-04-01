<?php

namespace App\DTOs;

use Illuminate\Http\Request;

class TranslationDTO
{
    public function __construct(
        public readonly ?string $key,
        public readonly ?string $value,
        public readonly ?string $locale,
        public readonly ?array $tags = null
    ) {}

    /**
     * Create a new TranslationDTO instance from an incoming HTTP Request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return static
     */
    public static function fromRequest(Request $request): static
    {
        return new static(
            key: $request->input('key'),
            value: $request->input('value'),
            locale: $request->input('locale'),
            tags: $request->input('tags', [])
        );
    }
}
