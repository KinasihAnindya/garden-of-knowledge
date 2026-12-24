<?php

namespace App\Models;

use Database\Factories\ArticleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title',
    'slug',
    'topic',
    'excerpt',
    'content',
    'author_name',
    'reading_time_minutes',
    'cover_tone',
    'cover_label',
    'cover_image_url',
    'is_published',
    'published_at',
])]
class Article extends Model
{
    /** @use HasFactory<ArticleFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'reading_time_minutes' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function coverBgClass(): string
    {
        return match ($this->cover_tone) {
            'yellow' => 'bg-accent-soft',
            'peach' => 'bg-warm-soft',
            default => 'bg-brand-soft',
        };
    }

    public function formattedPublishedDate(): string
    {
        if ($this->published_at === null) {
            return '';
        }

        return $this->published_at->locale('id')->translatedFormat('d F Y');
    }
}
