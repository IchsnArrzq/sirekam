<?php

namespace App\DTOs;

final readonly class DoctorData
{
    public function __construct(
        public int $polyclinicId,
        public string $name,
        public string $licenseNumber,
        public ?string $specialization = null,
        public ?string $phone = null,
        public bool $isActive = true,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            polyclinicId: (int) $data['polyclinic_id'],
            name: $data['name'],
            licenseNumber: $data['license_number'],
            specialization: $data['specialization'] ?: null,
            phone: $data['phone'] ?: null,
            isActive: (bool) $data['is_active'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'polyclinic_id' => $this->polyclinicId,
            'name' => $this->name,
            'license_number' => $this->licenseNumber,
            'specialization' => $this->specialization,
            'phone' => $this->phone,
            'is_active' => $this->isActive,
        ];
    }
}
