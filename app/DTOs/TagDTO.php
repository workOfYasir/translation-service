<?php

namespace App\DTOs;

use Illuminate\Http\Request;

class TagDTO
{
    public function __construct(
        public readonly string $name
    ) {}

    /**
     * Create a new TagDTO instance from an incoming HTTP Request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return static
     */
    public static function fromRequest(Request $request): static
    {
        return new static(
            name: $request->input('name')
        );
    }
}
