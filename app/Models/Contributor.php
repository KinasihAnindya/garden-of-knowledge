<?php

namespace App\Models;

use Database\Factories\ContributorFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'group',
    'role',
    'bio',
    'photo_url',
    'card_tone',
    'sort_order',
])]
class Contributor extends Model
{
    /** @use HasFactory<ContributorFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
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
