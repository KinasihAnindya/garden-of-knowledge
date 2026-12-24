<?php

namespace App\Models;

use Database\Factories\SiteSettingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'key',
    'value',
])]
class SiteSetting extends Model
{
    /** @use HasFactory<SiteSettingFactory> */
    use HasFactory;

    public const ABOUT_BANNER_IMAGE_URL = 'about_banner_image_url';

    public const PROGRAMS_PAGE_TITLE = 'programs_page_title';

    public const PROGRAMS_PAGE_SUBTITLE = 'programs_page_subtitle';

    public const DEFAULT_PROGRAMS_PAGE_TITLE = 'Katalog Program';

    public const DEFAULT_PROGRAMS_PAGE_SUBTITLE = 'Pilih ruang belajar yang sesuai dengan tahap tumbuh anak. Klik kartu program untuk melihat galeri dokumentasi.';

    public static function getValue(string $key, ?string $default = null): ?string
    {
        $value = static::query()
            ->where('key', $key)
            ->value('value');

        return $value !== null && $value !== '' ? $value : $default;
    }

    public static function setValue(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value !== '' ? $value : null],
        );
    }
}
