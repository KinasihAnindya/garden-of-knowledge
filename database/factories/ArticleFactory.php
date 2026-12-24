<?php

namespace Database\Factories;

use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(4);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->randomNumber(4),
            'topic' => fake()->randomElement(['Literasi', 'Pendidikan', 'Kegiatan', 'Ulasan Buku']),
            'excerpt' => fake()->sentence(12),
            'content' => fake()->paragraphs(3, true),
            'author_name' => 'Tim Garden of Knowledge',
            'reading_time_minutes' => fake()->numberBetween(3, 8),
            'cover_tone' => fake()->randomElement(['sage', 'yellow', 'peach']),
            'cover_label' => 'Artikel',
            'cover_image_url' => null,
            'is_published' => true,
            'published_at' => now()->subDays(fake()->numberBetween(1, 30)),
        ];
    }
}
