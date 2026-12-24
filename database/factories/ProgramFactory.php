<?php

namespace Database\Factories;

use App\Models\Program;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Program>
 */
class ProgramFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Program '.fake()->words(2, true);

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->randomNumber(4),
            'eyebrow' => null,
            'age_range' => '6–8 tahun',
            'summary' => fake()->sentence(10),
            'description' => fake()->sentence(18),
            'schedule_label' => 'Sabtu · 09.00–10.00',
            'quota_label' => '20 Siswa',
            'quota_confirmed' => true,
            'learning_methods' => 'Games, storytelling, dan aktivitas kreatif.',
            'registration_url' => null,
            'card_tone' => fake()->randomElement(['sage', 'yellow']),
            'image_url' => null,
            'is_featured_schedule' => false,
            'sort_order' => 0,
        ];
    }
}
