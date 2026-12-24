<?php

namespace Database\Factories;

use App\Models\GalleryItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GalleryItem>
 */
class GalleryItemFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'program_id' => null,
            'group_title' => 'Dokumentasi kegiatan 1',
            'title' => fake()->sentence(3),
            'activity_date' => 'Tanggal kegiatan menyusul',
            'image_url' => null,
            'card_tone' => fake()->randomElement(['sage', 'yellow', 'peach']),
            'has_photo_consent' => true,
            'sort_order' => 0,
        ];
    }
}
