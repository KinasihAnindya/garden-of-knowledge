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

    public const ABOUT_PAGE_TITLE = 'about_page_title';

    public const ABOUT_PAGE_SUBTITLE = 'about_page_subtitle';

    public const ABOUT_BANNER_HEADING = 'about_banner_heading';

    public const ABOUT_BANNER_SUBTITLE = 'about_banner_subtitle';

    public const ABOUT_DIRECTION_TITLE = 'about_direction_title';

    public const ABOUT_VISION_TITLE = 'about_vision_title';

    public const ABOUT_VISION_BODY = 'about_vision_body';

    public const ABOUT_MISSION_TITLE = 'about_mission_title';

    public const ABOUT_MISSION_BODY = 'about_mission_body';

    public const ABOUT_FOUNDERS_TITLE = 'about_founders_title';

    public const ABOUT_FOUNDERS_SUBTITLE = 'about_founders_subtitle';

    public const ABOUT_VISIT_TITLE = 'about_visit_title';

    public const ABOUT_VISIT_SUBTITLE = 'about_visit_subtitle';

    public const PROGRAMS_PAGE_TITLE = 'programs_page_title';

    public const PROGRAMS_PAGE_SUBTITLE = 'programs_page_subtitle';

    public const DEFAULT_PROGRAMS_PAGE_TITLE = 'Katalog Program';

    public const DEFAULT_PROGRAMS_PAGE_SUBTITLE = 'Pilih ruang belajar yang sesuai dengan tahap tumbuh anak. Klik kartu program untuk melihat galeri dokumentasi.';

    /**
     * @return array<string, string>
     */
    public static function aboutDefaults(): array
    {
        return [
            self::ABOUT_PAGE_TITLE => 'Tentang Garden of Knowledge',
            self::ABOUT_PAGE_SUBTITLE => 'Komunitas literasi berbasis taman baca yang tumbuh bersama masyarakat.',
            self::ABOUT_BANNER_HEADING => 'Ruang kecil untuk mimpi yang besar.',
            self::ABOUT_BANNER_SUBTITLE => 'Kami menghadirkan ruang belajar yang inklusif, menyenangkan, dan dekat dengan kehidupan sehari-hari.',
            self::ABOUT_DIRECTION_TITLE => 'Arah kami',
            self::ABOUT_VISION_TITLE => 'Visi',
            self::ABOUT_VISION_BODY => 'Menumbuhkan budaya literasi dan pembelajaran sepanjang hayat.',
            self::ABOUT_MISSION_TITLE => 'Misi',
            self::ABOUT_MISSION_BODY => 'Membuka akses belajar, membangun komunitas, dan merawat rasa ingin tahu.',
            self::ABOUT_FOUNDERS_TITLE => 'The Founders',
            self::ABOUT_FOUNDERS_SUBTITLE => 'Tiga pendiri dengan semangat kolaborasi dan pendidikan.',
            self::ABOUT_VISIT_TITLE => 'Informasi Kunjungan',
            self::ABOUT_VISIT_SUBTITLE => 'Lihat lokasi, jam kunjungan, peta, dan ketentuan peminjaman buku.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function aboutContent(): array
    {
        $defaults = self::aboutDefaults();
        $stored = static::query()
            ->whereIn('key', array_keys($defaults))
            ->pluck('value', 'key')
            ->all();

        $resolved = [];

        foreach ($defaults as $key => $default) {
            $value = $stored[$key] ?? null;
            $resolved[$key] = ($value !== null && $value !== '') ? $value : $default;
        }

        return $resolved;
    }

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
