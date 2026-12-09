<?php

namespace Database\Factories;

use App\Models\Diagnosis;
use App\Models\MedicalRecord;
use App\Models\Visit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MedicalRecord>
 */
class MedicalRecordFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'visit_id' => Visit::factory()->completed(),
            'diagnosis_id' => Diagnosis::factory(),
            'recorded_by' => null,
            'examined_at' => now()->subMinutes(fake()->numberBetween(5, 120)),
            'subjective' => 'Pasien mengeluh '.fake()->randomElement(['demam', 'batuk', 'pusing', 'mual']).' sejak 2 hari.',
            'blood_pressure' => fake()->numberBetween(100, 140).'/'.fake()->numberBetween(60, 90),
            'pulse' => fake()->numberBetween(60, 100),
            'respiratory_rate' => fake()->numberBetween(14, 22),
            'temperature' => fake()->randomFloat(1, 36, 38.5),
            'weight' => fake()->randomFloat(1, 10, 90),
            'height' => fake()->randomFloat(1, 80, 180),
            'objective' => 'Keadaan umum baik, kesadaran compos mentis.',
            'assessment' => null,
            'plan' => 'Terapi simptomatik, edukasi, kontrol bila keluhan menetap.',
        ];
    }
}
