<?php

namespace App\DTOs;

use Illuminate\Support\Str;

final readonly class RoleData
{
    /**
     * @param  list<string>  $permissions
     */
    public function __construct(
        public string $name,
        public array $permissions = [],
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: Str::slug($data['name']),
            permissions: array_values($data['permissions'] ?? []),
        );
    }
}
