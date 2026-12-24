<?php

namespace App\Models;

use Database\Factories\ProgramFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'slug',
    'eyebrow',
    'age_range',
    'summary',
    'description',
    'schedule_label',
    'quota_label',
    'quota_confirmed',
    'learning_methods',
    'registration_url',
    'card_tone',
    'image_url',
    'is_featured_schedule',
    'sort_order',
])]
class Program extends Model
{
    /** @use HasFactory<ProgramFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quota_confirmed' => 'boolean',
            'is_featured_schedule' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return HasMany<GalleryItem, $this>
     */
    public function galleryItems(): HasMany
    {
        return $this->hasMany(GalleryItem::class)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * @return HasMany<Registration, $this>
     */
    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function cardBgClass(): string
    {
        return match ($this->card_tone) {
            'yellow' => 'bg-accent-soft',
            'peach' => 'bg-warm-soft',
            default => 'bg-brand-soft',
        };
    }
}
