<?php

namespace App\DTOs;

final readonly class UserData
{
    public function __construct(
        public string $name,
        public string $email,
        public string $role,
        public ?string $password = null,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            email: strtolower($data['email']),
            role: $data['role'],
            password: $data['password'] ?: null,
        );
    }

    /**
     * Atribut user tanpa role; password hanya disertakan bila diisi.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
        ], fn (?string $value): bool => $value !== null);
    }
}
