<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Book;
use App\Models\Contributor;
use App\Models\Program;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_login_error_and_success_flow(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@gardenofknowledge.id',
            'password' => bcrypt('secret123'),
        ]);

        $this->post(route('admin.login.store'), [
            'email' => 'admin@gardenofknowledge.id',
            'password' => 'wrong-password',
        ])
            ->assertSessionHasErrors('email');

        $this->post(route('admin.login.store'), [
            'email' => 'admin@gardenofknowledge.id',
            'password' => 'secret123',
        ])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_can_access_dashboard_and_manage_resources(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Menu pengelolaan')
            ->assertSee('Kelola Artikel')
            ->assertSee('Kelola Buku')
            ->assertDontSee('Data Pendaftar')
            ->assertDontSee('PERLU KONFIRMASI')
            ->assertDontSee('Isi Dashboard masih perlu dikonfirmasi.');

        $this->actingAs($admin)
            ->get('/admin/pendaftar')
            ->assertNotFound();

        $this->actingAs($admin)
            ->get(route('admin.articles.create'))
            ->assertOk()
            ->assertDontSee('name="excerpt"', false)
            ->assertDontSee('name="cover_image_url"', false)
            ->assertSee('name="cover_image"', false);

        $this->actingAs($admin)->post(route('admin.articles.store'), [
            'title' => 'Artikel Uji Coba',
            'topic' => 'Literasi',
            'content' => 'Ini isi artikel uji coba.',
            'author_name' => 'Admin',
            'reading_time_minutes' => 3,
            'cover_tone' => 'sage',
            'cover_image' => UploadedFile::fake()->image('sampul.jpg', 800, 500),
            'is_published' => '1',
        ])->assertRedirect(route('admin.articles.index'));

        $this->assertDatabaseHas(Article::class, ['title' => 'Artikel Uji Coba']);

        $this->actingAs($admin)
            ->get(route('admin.books.create'))
            ->assertOk()
            ->assertDontSee('name="status"', false)
            ->assertDontSee('name="isbn"', false)
            ->assertDontSee('name="description"', false);

        $this->actingAs($admin)->post(route('admin.books.store'), [
            'title' => 'Buku Uji Coba',
            'author' => 'Penulis Uji',
            'category' => 'Cerita Anak',
        ])->assertRedirect(route('admin.books.index'));

        $this->assertDatabaseHas(Book::class, ['title' => 'Buku Uji Coba']);

        $this->actingAs($admin)->post(route('admin.programs.store'), [
            'name' => 'Kelas Cerita',
            'schedule_label' => 'Sabtu · 10.00–11.00',
            'card_tone' => 'sage',
            'sort_order' => 1,
        ])->assertRedirect(route('admin.programs.index'));

        $this->assertDatabaseHas(Program::class, ['name' => 'Kelas Cerita']);

        $this->actingAs($admin)
            ->get(route('admin.gallery.create'))
            ->assertOk()
            ->assertDontSee('name="image_url"', false)
            ->assertSee('name="image"', false);

        $this->actingAs($admin)->post(route('admin.gallery.store'), [
            'group_title' => 'Dokumentasi 1',
            'title' => 'Foto Uji',
            'card_tone' => 'yellow',
            'image' => UploadedFile::fake()->image('galeri.jpg', 800, 600),
            'sort_order' => 1,
            'has_photo_consent' => '1',
        ])->assertRedirect(route('admin.gallery.index'));
    }

    public function test_admin_can_crud_contributors_and_changes_reflect_publicly(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Kelola Pengelola');

        $this->actingAs($admin)
            ->get(route('admin.contributors.create'))
            ->assertOk()
            ->assertDontSee('name="photo_url"', false)
            ->assertSee('name="photo"', false);

        $this->actingAs($admin)->post(route('admin.contributors.store'), [
            'name' => 'Raka Santoso',
            'group' => 'Three Founders',
            'role' => 'Co-Founder',
            'bio' => 'Penggerak literasi di Jember.',
            'photo' => UploadedFile::fake()->image('raka.webp', 600, 600),
            'card_tone' => 'sage',
            'sort_order' => 1,
        ])->assertRedirect(route('admin.contributors.index'));

        $contributor = Contributor::query()->where('name', 'Raka Santoso')->firstOrFail();
        $this->assertNotNull($contributor->photo_url);
        $this->assertStringStartsWith('data:image/', $contributor->photo_url);

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Raka Santoso')
            ->assertSee('Penggerak literasi di Jember.');

        $this->get(route('contributors'))
            ->assertOk()
            ->assertSee('Raka Santoso')
            ->assertSee($contributor->photo_url, false);

        $this->actingAs($admin)
            ->get(route('admin.contributors.index', ['q' => 'Raka', 'grup' => 'Three Founders']))
            ->assertOk()
            ->assertSee('Raka Santoso');

        $this->actingAs($admin)->put(route('admin.contributors.update', $contributor), [
            'name' => 'Raka Santoso M.Pd',
            'group' => 'Teachers (English Club)',
            'role' => 'Lead Teacher',
            'bio' => 'Pengajar English Club.',
            'card_tone' => 'yellow',
            'sort_order' => 2,
        ])->assertRedirect(route('admin.contributors.index'));

        $this->assertDatabaseHas(Contributor::class, [
            'id' => $contributor->id,
            'name' => 'Raka Santoso M.Pd',
            'group' => 'Teachers (English Club)',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.contributors.destroy', $contributor))
            ->assertRedirect(route('admin.contributors.index'));

        $this->assertDatabaseMissing(Contributor::class, ['id' => $contributor->id]);
    }

    public function test_guest_cannot_access_admin_about_banner_settings(): void
    {
        $this->get(route('admin.about.edit'))
            ->assertRedirect(route('admin.login'));

        $this->put(route('admin.about.update'), [
            'banner_image_url' => 'https://example.com/banner.jpg',
        ])->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_manage_about_banner_image_via_upload_and_remove(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Kelola Tentang Kami')
            ->assertSee('Teks bawaan');

        $this->actingAs($admin)
            ->get(route('admin.about.edit'))
            ->assertOk()
            ->assertSee('Kelola Tentang Kami')
            ->assertSee('Belum ada gambar banner')
            ->assertDontSee('name="banner_image_url"', false)
            ->assertSee('name="banner_image"', false);

        $uploadedFile = UploadedFile::fake()->image('banner-tentang-kami.jpg', 1200, 400);

        $this->actingAs($admin)
            ->put(route('admin.about.update'), [
                'banner_image' => $uploadedFile,
            ])
            ->assertRedirect(route('admin.about.edit'))
            ->assertSessionHas('status', 'Gambar banner Tentang Kami berhasil diperbarui.');

        $storedUrl = SiteSetting::getValue(SiteSetting::ABOUT_BANNER_IMAGE_URL);
        $this->assertNotNull($storedUrl);
        $this->assertStringStartsWith('data:image/', $storedUrl);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Gambar aktif');

        $this->get(route('about'))
            ->assertOk()
            ->assertSee($storedUrl, false)
            ->assertDontSee('Kami menghadirkan ruang belajar yang inklusif, menyenangkan, dan dekat dengan kehidupan sehari-hari.');

        $this->actingAs($admin)
            ->put(route('admin.about.update'), [
                'remove_banner_image' => '1',
            ])
            ->assertRedirect(route('admin.about.edit'))
            ->assertSessionHas('status', 'Gambar banner Tentang Kami berhasil dihapus.');

        $this->assertNull(SiteSetting::getValue(SiteSetting::ABOUT_BANNER_IMAGE_URL));

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Ruang kecil untuk mimpi yang besar.')
            ->assertSee('Kami menghadirkan ruang belajar yang inklusif, menyenangkan, dan dekat dengan kehidupan sehari-hari.');
    }

    public function test_admin_about_banner_validation_errors(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->put(route('admin.about.update'), [
                'banner_image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors('banner_image');
    }

    public function test_admin_can_edit_about_page_texts_and_vision_mission(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->put(route('admin.about.update'), [
                'about_page_title' => 'Tentang Komunitas Kami',
                'about_page_subtitle' => 'Ruang baca terbuka untuk semua usia.',
                'about_banner_heading' => 'Membaca Bersama, Tumbuh Bersama.',
                'about_banner_subtitle' => 'Hadir setiap akhir pekan untuk anak-anak sekitar.',
                'about_direction_title' => 'Tujuan Kami',
                'about_vision_title' => 'Visi Utama',
                'about_vision_body' => 'Mewujudkan generasi gemar membaca.',
                'about_mission_title' => 'Misi Utama',
                'about_mission_body' => 'Menyediakan buku berkualitas secara gratis.',
                'about_founders_title' => 'Para Pendiri',
                'about_founders_subtitle' => 'Inisiator ruang belajar ini.',
                'about_visit_title' => 'Datang Berkunjung',
                'about_visit_subtitle' => 'Cek jadwal buka taman baca kami.',
            ])
            ->assertRedirect(route('admin.about.edit'))
            ->assertSessionHas('status', 'Konten halaman Tentang Kami berhasil diperbarui.');

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Tentang Komunitas Kami')
            ->assertSee('Ruang baca terbuka untuk semua usia.')
            ->assertSee('Membaca Bersama, Tumbuh Bersama.')
            ->assertSee('Hadir setiap akhir pekan untuk anak-anak sekitar.')
            ->assertSee('Tujuan Kami')
            ->assertSee('Visi Utama')
            ->assertSee('Mewujudkan generasi gemar membaca.')
            ->assertSee('Misi Utama')
            ->assertSee('Menyediakan buku berkualitas secara gratis.')
            ->assertSee('Para Pendiri')
            ->assertSee('Inisiator ruang belajar ini.')
            ->assertSee('Datang Berkunjung')
            ->assertSee('Cek jadwal buka taman baca kami.');
    }

    public function test_admin_can_update_programs_page_content_and_cover_image(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->put(route('admin.programs.content.update'), [
                'programs_page_title' => 'Daftar Program Belajar',
                'programs_page_subtitle' => 'Temukan kegiatan belajar seru bersama kami.',
            ])
            ->assertRedirect(route('admin.programs.index'))
            ->assertSessionHas('status', 'Konten halaman program berhasil diperbarui.');

        $this->actingAs($admin)
            ->get(route('admin.programs.create'))
            ->assertOk()
            ->assertDontSee('name="image_url"', false)
            ->assertSee('name="image"', false);

        $uploadedCover = UploadedFile::fake()->image('cover-program.jpg', 800, 500);

        $this->actingAs($admin)
            ->post(route('admin.programs.store'), [
                'name' => 'Kelas Kreatif',
                'age_range' => '7–10 tahun',
                'summary' => 'Aktivitas seni dan cerita.',
                'description' => 'Anak bereksperimen dengan warna dan cerita.',
                'learning_methods' => 'Workshop dan kolaborasi.',
                'schedule_label' => 'Sabtu · 13.00–14.30',
                'card_tone' => 'peach',
                'image' => $uploadedCover,
                'sort_order' => 1,
            ])
            ->assertRedirect(route('admin.programs.index'));

        $program = Program::query()->where('name', 'Kelas Kreatif')->firstOrFail();
        $this->assertNotNull($program->image_url);
        $this->assertStringStartsWith('data:image/', $program->image_url);

        $this->get(route('programs.index'))
            ->assertOk()
            ->assertSee('Daftar Program Belajar')
            ->assertSee('Temukan kegiatan belajar seru bersama kami.')
            ->assertSee('Kelas Kreatif')
            ->assertSee($program->image_url, false)
            ->assertSee('Kontributor')
            ->assertDontSee('>Donasi<', false);

        $this->actingAs($admin)
            ->put(route('admin.programs.update', $program), [
                'name' => 'Kelas Kreatif',
                'card_tone' => 'sage',
                'remove_image' => '1',
                'sort_order' => 1,
            ])
            ->assertRedirect(route('admin.programs.index'));

        $this->assertNull($program->fresh()->image_url);
    }

    public function test_article_content_renders_headings_bold_and_escapes_html(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->post(route('admin.articles.store'), [
            'title' => 'Mengulas Buku Anak',
            'topic' => 'Literasi',
            'content' => "# Judul Bagian\n\n## Subjudul Penting\nParagraf dengan **teks tebal** dan <script>alert(1)</script>.",
            'author_name' => 'Kak Lia',
            'reading_time_minutes' => 4,
            'cover_tone' => 'sage',
            'is_published' => '1',
        ])->assertRedirect(route('admin.articles.index'));

        $article = Article::query()->where('title', 'Mengulas Buku Anak')->firstOrFail();

        $this->get(route('articles.show', $article))
            ->assertOk()
            ->assertSee('<h1>Judul Bagian</h1>', false)
            ->assertSee('<h2>Subjudul Penting</h2>', false)
            ->assertSee('<strong>teks tebal</strong>', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }
}
