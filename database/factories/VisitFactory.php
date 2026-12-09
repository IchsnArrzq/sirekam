<?php

namespace Database\Factories;

use App\Enums\PaymentMethod;
use App\Enums\VisitStatus;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Visit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Visit>
 */
class VisitFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'visit_number' => fake()->unique()->numerify('KJ-########-9###'),
            'patient_id' => Patient::factory(),
            'doctor_id' => Doctor::factory(),
            'polyclinic_id' => fn (array $attributes): int => Doctor::query()->findOrFail($attributes['doctor_id'])->polyclinic_id,
            'visit_date' => today()->toDateString(),
            'payment_method' => fake()->randomElement(PaymentMethod::cases()),
            'complaint' => fake()->randomElement(['Demam 3 hari', 'Batuk pilek', 'Sakit kepala', 'Nyeri ulu hati', 'Kontrol rutin']),
            'status' => VisitStatus::Waiting,
        ];
    }

    public function inProgress(): static
    {
        return $this->state(fn (): array => ['status' => VisitStatus::InProgress]);
    }

    public function completed(): static
    {
        return $this->state(fn (): array => ['status' => VisitStatus::Completed]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (): array => ['status' => VisitStatus::Cancelled]);
    }
}
