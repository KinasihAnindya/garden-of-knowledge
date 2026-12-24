<?php

namespace Database\Factories;

use App\Enums\RegistrationStatus;
use App\Models\Registration;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Registration>
 */
class RegistrationFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'program_id' => null,
            'child_name' => fake()->firstName().' '.fake()->lastName(),
            'parent_name' => fake()->firstName(),
            'age_group' => fake()->randomElement(['6–8 tahun', '9–12 tahun']),
            'data_consent' => true,
            'photo_consent' => fake()->boolean(),
            'status' => RegistrationStatus::New,
            'notes' => null,
        ];
    }
}
