<?php

namespace App\Enums;

enum RegistrationStatus: string
{
    case New = 'Baru';
    case Confirmed = 'Dikonfirmasi';
    case NeedsConfirmation = 'Perlu Konfirmasi';

    public function label(): string
    {
        return $this->value;
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::New => 'bg-accent-soft text-text-primary',
            self::Confirmed => 'bg-brand-soft text-brand',
            self::NeedsConfirmation => 'bg-warm-soft text-warm',
        };
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(static fn (self $status): string => $status->value, self::cases());
    }
}
