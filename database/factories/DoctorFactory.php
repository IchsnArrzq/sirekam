<?php

namespace Database\Factories;

use App\Models\Doctor;
use App\Models\Polyclinic;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Doctor>
 */
class DoctorFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'polyclinic_id' => Polyclinic::factory(),
            'name' => 'dr. '.fake()->name(),
            'license_number' => fake()->unique()->bothify('SIP-####/###/##'),
            'specialization' => null,
            'phone' => fake()->numerify('08##########'),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (): array => ['is_active' => false]);
    }
}
