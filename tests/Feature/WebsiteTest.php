<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Book;
use App\Models\Contributor;
use App\Models\GalleryItem;
use App\Models\Program;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebsiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_with_hero_schedule_and_latest_articles(): void
    {
        Program::factory()->create([
            'name' => 'English Club 6–8 tahun',
            'eyebrow' => 'EARLY LEARNERS',
            'schedule_label' => 'Sabtu · 09.00–10.00',
            'is_featured_schedule' => true,
            'sort_order' => 1,
        ]);
        Program::factory()->create([
            'name' => 'English Club 9–12 tahun',
            'eyebrow' => 'YOUNG LEARNERS',
            'schedule_label' => 'Minggu · 10.00–11.00',
            'is_featured_schedule' => true,
            'sort_order' => 2,
        ]);
        Article::factory()->count(3)->create(['is_published' => true]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Belajar, bertumbuh, dan berbagi bersama.');
        $response->assertSee('Jadwal Kelas English Club');
        $response->assertSee('English Club 6–8 tahun');
        $response->assertSee('Sabtu · 09.00–10.00');
        $response->assertSee('English Club 9–12 tahun');
        $response->assertSee('Minggu · 10.00–11.00');
        $response->assertSee('Artikel terbaru');
        $response->assertSee('images/hero-garden.webp', false);
        $response->assertSee('images/logo-mark.svg', false);
        $response->assertDontSee('EARLY LEARNERS');
        $response->assertDontSee('YOUNG LEARNERS');
    }

    public function test_about_page_renders_vision_mission_and_founders(): void
    {
        Contributor::factory()->count(3)->create([
            'group' => 'Three Founders',
        ]);

        $response = $this->get(route('about'));

        $response->assertOk();
        $response->assertSee('Tentang Garden of Knowledge');
        $response->assertSee('Ruang kecil untuk mimpi yang besar.');
        $response->assertSee('Visi');
        $response->assertSee('Misi');
        $response->assertSee('The Founders');
        $response->assertSee('Informasi Kunjungan');
        $response->assertSee(route('visit.info'), false);
    }

    public function test_programs_catalog_and_detail_with_gallery_and_empty_state(): void
    {
        $programWithGallery = Program::factory()->create([
            'name' => 'English Club 6–8 tahun',
            'slug' => 'english-club-6-8-tahun',
            'eyebrow' => 'EARLY LEARNERS',
            'summary' => 'Aktivitas bahasa Inggris melalui permainan dan cerita.',
            'description' => 'Belajar bahasa Inggris lewat bermain dan bercerita.',
            'is_featured_schedule' => true,
        ]);
        GalleryItem::factory()->create([
            'program_id' => $programWithGallery->id,
            'group_title' => 'Dokumentasi kegiatan 1',
            'title' => 'Sesi bercerita seru',
            'has_photo_consent' => true,
        ]);
        GalleryItem::factory()->create([
            'program_id' => $programWithGallery->id,
            'group_title' => 'Dokumentasi tanpa izin',
            'title' => 'Foto rahasia',
            'has_photo_consent' => false,
        ]);

        $programWithoutGallery = Program::factory()->create([
            'name' => 'English Club 9–12 tahun',
            'slug' => 'english-club-9-12-tahun',
            'summary' => 'Latihan komunikasi dan kepercayaan diri.',
            'is_featured_schedule' => true,
        ]);

        $this->get(route('programs.index'))
            ->assertOk()
            ->assertSee('Katalog Program')
            ->assertSee('English Club 6–8 tahun')
            ->assertSee('English Club 9–12 tahun')
            ->assertSee('Aktivitas bahasa Inggris melalui permainan dan cerita.')
            ->assertSee('Belajar bahasa Inggris lewat bermain dan bercerita.')
            ->assertSee('Sesi bercerita seru')
            ->assertSee('program-gallery-modal', false)
            ->assertDontSee('Lihat Detail')
            ->assertDontSee('EARLY LEARNERS')
            ->assertDontSee('Foto rahasia');

        $this->get(route('programs.show', $programWithGallery))
            ->assertOk()
            ->assertSee('Dokumentasi kegiatan 1')
            ->assertDontSee('EARLY LEARNERS');

        $this->get(route('programs.show', $programWithoutGallery))
            ->assertOk()
            ->assertSee('Belum ada foto untuk ditampilkan');
    }

    public function test_books_catalog_search_and_empty_state(): void
    {
        Book::factory()->create([
            'title' => 'Petualangan di Kebun',
            'author' => null,
            'category' => 'Cerita Anak',
        ]);

        $this->get(route('books.index'))
            ->assertOk()
            ->assertSee('Katalog Buku')
            ->assertSee('Petualangan di Kebun')
            ->assertSee('Penulis belum dicantumkan');

        $this->get(route('books.index', ['q' => 'tidak-ada-buku']))
            ->assertOk()
            ->assertSee('Belum ada buku yang cocok');
    }

    public function test_visit_info_page_renders(): void
    {
        $this->get(route('visit.info'))
            ->assertOk()
            ->assertSee('Informasi Kunjungan')
            ->assertSee('https://maps.app.goo.gl/fBN51GNNteSTqvGz7', false)
            ->assertSee('maps.google.com/maps?q=-8.1582913,113.7401831', false)
            ->assertSee('Buka Google Maps');
    }

    public function test_articles_list_search_empty_state_and_detail(): void
    {
        $article = Article::factory()->create([
            'title' => 'Membaca bersama, tumbuh bersama',
            'slug' => 'membaca-bersama-tumbuh-bersama',
            'topic' => 'Literasi',
            'is_published' => true,
        ]);

        $this->get(route('articles.index'))
            ->assertOk()
            ->assertSee('Membaca bersama, tumbuh bersama');

        $this->get(route('articles.index', ['topik' => 'Ulasan Buku']))
            ->assertOk()
            ->assertSee('Artikel belum ditemukan');

        $this->get(route('articles.show', $article))
            ->assertOk()
            ->assertSee('Membaca bersama, tumbuh bersama');
    }

    public function test_contributors_and_404_pages_render(): void
    {
        Contributor::factory()->create(['group' => 'Three Founders', 'name' => 'Nama pendiri 1']);
        Contributor::factory()->create(['group' => 'Media and Technology', 'name' => 'Nama anggota 1']);
        Contributor::factory()->create(['group' => 'Teachers (English Club)', 'name' => 'Nama pengajar 1']);

        $this->get(route('contributors'))
            ->assertOk()
            ->assertSee('Kontributor')
            ->assertSee('Nama pendiri 1')
            ->assertSee('Nama anggota 1')
            ->assertSee('Nama pengajar 1')
            ->assertSee('https://wa.me/6281212467029', false)
            ->assertSee('WhatsApp: +62 812-1246-7029')
            ->assertSee('Hubungi via WhatsApp')
            ->assertDontSee('mailto:', false);

        $this->get(route('donations'))->assertOk();

        $this->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman tidak ditemukan')
            ->assertSee('Kembali ke Beranda');
    }

    public function test_articles_index_paginates_six_per_page_and_home_shows_three_latest(): void
    {
        foreach (range(1, 8) as $i) {
            Article::factory()->create([
                'title' => sprintf('Artikel Uji %02d', $i),
                'slug' => sprintf('artikel-uji-%02d', $i),
                'is_published' => true,
                'published_at' => now()->subDays(10 - $i),
            ]);
        }

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Artikel Uji 08')
            ->assertSee('Artikel Uji 07')
            ->assertSee('Artikel Uji 06')
            ->assertDontSee('Artikel Uji 05');

        $this->get(route('articles.index'))
            ->assertOk()
            ->assertSee('Artikel Uji 08')
            ->assertSee('Artikel Uji 03')
            ->assertDontSee('Artikel Uji 02')
            ->assertSee('?page=2', false);

        $this->get(route('articles.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Artikel Uji 02')
            ->assertSee('Artikel Uji 01')
            ->assertDontSee('Artikel Uji 08');
    }
}
