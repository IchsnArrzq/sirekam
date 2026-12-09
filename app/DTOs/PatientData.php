<?php

namespace App\DTOs;

use App\Enums\BloodType;
use App\Enums\Gender;
use Carbon\CarbonImmutable;

final readonly class PatientData
{
    public function __construct(
        public string $name,
        public Gender $gender,
        public CarbonImmutable $birthDate,
        public ?string $nik = null,
        public ?string $bpjsNumber = null,
        public ?string $birthPlace = null,
        public ?BloodType $bloodType = null,
        public ?string $phone = null,
        public ?string $address = null,
    ) {}

    /**
     * @param  array<string, mixed>  $data  Data tervalidasi dengan key snake_case.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            gender: Gender::from($data['gender']),
            birthDate: CarbonImmutable::parse($data['birth_date']),
            nik: $data['nik'] ?: null,
            bpjsNumber: $data['bpjs_number'] ?: null,
            birthPlace: $data['birth_place'] ?: null,
            bloodType: BloodType::tryFrom((string) $data['blood_type']),
            phone: $data['phone'] ?: null,
            address: $data['address'] ?: null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'gender' => $this->gender,
            'birth_date' => $this->birthDate->toDateString(),
            'nik' => $this->nik,
            'bpjs_number' => $this->bpjsNumber,
            'birth_place' => $this->birthPlace,
            'blood_type' => $this->bloodType,
            'phone' => $this->phone,
            'address' => $this->address,
        ];
    }
}
