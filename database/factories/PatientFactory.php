<?php

namespace Database\Factories;

use App\Enums\BloodType;
use App\Enums\Gender;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Patient>
 */
class PatientFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $gender = fake()->randomElement(Gender::cases());

        return [
            'medical_record_number' => fake()->unique()->numerify('RM-9#####'),
            'nik' => fake()->unique()->numerify('################'),
            'bpjs_number' => fake()->optional()->numerify('#############'),
            'name' => fake()->name($gender === Gender::Male ? 'male' : 'female'),
            'gender' => $gender,
            'birth_place' => fake()->city(),
            'birth_date' => fake()->dateTimeBetween('-80 years', '-1 year')->format('Y-m-d'),
            'blood_type' => fake()->optional()->randomElement(BloodType::cases()),
            'phone' => fake()->numerify('08##########'),
            'address' => fake()->address(),
        ];
    }
}
