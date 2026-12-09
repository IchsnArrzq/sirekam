<?php

namespace App\DTOs;

use App\Enums\PaymentMethod;
use Carbon\CarbonImmutable;

final readonly class VisitData
{
    public function __construct(
        public int $patientId,
        public int $polyclinicId,
        public int $doctorId,
        public CarbonImmutable $visitDate,
        public PaymentMethod $paymentMethod,
        public ?string $complaint = null,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            patientId: (int) $data['patient_id'],
            polyclinicId: (int) $data['polyclinic_id'],
            doctorId: (int) $data['doctor_id'],
            visitDate: CarbonImmutable::parse($data['visit_date']),
            paymentMethod: PaymentMethod::from($data['payment_method']),
            complaint: $data['complaint'] ?: null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'patient_id' => $this->patientId,
            'polyclinic_id' => $this->polyclinicId,
            'doctor_id' => $this->doctorId,
            'visit_date' => $this->visitDate->toDateString(),
            'payment_method' => $this->paymentMethod,
            'complaint' => $this->complaint,
        ];
    }
}
