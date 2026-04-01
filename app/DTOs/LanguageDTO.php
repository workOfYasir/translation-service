<?php

namespace App\DTOs;

use Illuminate\Http\Request;

class LanguageDTO
{
    public function __construct(
        public readonly string $code,
        public readonly string $name
    ) {}

    /**
     * Create a new LanguageDTO instance from an incoming HTTP Request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return static
     */
    public static function fromRequest(Request $request): static
    {
        return new static(
            code: $request->input('code'),
            name: $request->input('name')
        );
    }
}
