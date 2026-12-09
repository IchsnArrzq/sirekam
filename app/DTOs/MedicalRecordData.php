<?php

namespace App\DTOs;

use Carbon\CarbonImmutable;

/**
 * Data pemeriksaan dengan format SOAP (Subjective, Objective, Assessment, Plan).
 */
final readonly class MedicalRecordData
{
    public function __construct(
        public int $visitId,
        public int $diagnosisId,
        public CarbonImmutable $examinedAt,
        public string $subjective,
        public string $plan,
        public ?string $bloodPressure = null,
        public ?int $pulse = null,
        public ?int $respiratoryRate = null,
        public ?float $temperature = null,
        public ?float $weight = null,
        public ?float $height = null,
        public ?string $objective = null,
        public ?string $assessment = null,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            visitId: (int) $data['visit_id'],
            diagnosisId: (int) $data['diagnosis_id'],
            examinedAt: CarbonImmutable::parse($data['examined_at']),
            subjective: $data['subjective'],
            plan: $data['plan'],
            bloodPressure: $data['blood_pressure'] ?: null,
            pulse: filled($data['pulse']) ? (int) $data['pulse'] : null,
            respiratoryRate: filled($data['respiratory_rate']) ? (int) $data['respiratory_rate'] : null,
            temperature: filled($data['temperature']) ? (float) $data['temperature'] : null,
            weight: filled($data['weight']) ? (float) $data['weight'] : null,
            height: filled($data['height']) ? (float) $data['height'] : null,
            objective: $data['objective'] ?: null,
            assessment: $data['assessment'] ?: null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'visit_id' => $this->visitId,
            'diagnosis_id' => $this->diagnosisId,
            'examined_at' => $this->examinedAt,
            'subjective' => $this->subjective,
            'plan' => $this->plan,
            'blood_pressure' => $this->bloodPressure,
            'pulse' => $this->pulse,
            'respiratory_rate' => $this->respiratoryRate,
            'temperature' => $this->temperature,
            'weight' => $this->weight,
            'height' => $this->height,
            'objective' => $this->objective,
            'assessment' => $this->assessment,
        ];
    }
}
