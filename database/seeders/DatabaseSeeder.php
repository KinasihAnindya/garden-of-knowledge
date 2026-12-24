<?php

namespace Database\Seeders;

use App\Enums\RegistrationStatus;
use App\Models\Article;
use App\Models\Book;
use App\Models\Contributor;
use App\Models\GalleryItem;
use App\Models\Program;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@gardenofknowledge.id'],
            [
                'name' => 'Admin Garden of Knowledge',
                'password' => Hash::make('password'),
            ]
        );

        $englishClub68 = Program::query()->updateOrCreate(
            ['slug' => 'english-club-6-8-tahun'],
            [
                'name' => 'English Club 6–8 tahun',
                'eyebrow' => null,
                'age_range' => '6–8 tahun',
                'summary' => 'Aktivitas bahasa Inggris melalui permainan, cerita, dan eksplorasi.',
                'description' => 'Belajar bahasa Inggris lewat bermain dan bercerita.',
                'schedule_label' => 'Sabtu · 09.00–10.00',
                'quota_label' => 'Perlu konfirmasi',
                'quota_confirmed' => false,
                'learning_methods' => 'Games, songs, storytelling, dan aktivitas kreatif.',
                'registration_url' => null,
                'card_tone' => 'sage',
                'is_featured_schedule' => true,
                'sort_order' => 1,
            ]
        );

        $englishClub912 = Program::query()->updateOrCreate(
            ['slug' => 'english-club-9-12-tahun'],
            [
                'name' => 'English Club 9–12 tahun',
                'eyebrow' => null,
                'age_range' => '9–12 tahun',
                'summary' => 'Latihan komunikasi, kosakata, dan kepercayaan diri dalam suasana suportif.',
                'description' => 'Berlatih berkomunikasi dan berani menyampaikan ide.',
                'schedule_label' => 'Minggu · 10.00–11.00',
                'quota_label' => '20 Siswa',
                'quota_confirmed' => true,
                'learning_methods' => 'Conversation practice, projects, games, dan storytelling.',
                'registration_url' => null,
                'card_tone' => 'yellow',
                'is_featured_schedule' => true,
                'sort_order' => 2,
            ]
        );

        Program::query()->updateOrCreate(
            ['slug' => 'sesi-membaca-bersama'],
            [
                'name' => 'Sesi membaca bersama',
                'eyebrow' => null,
                'age_range' => 'Semua usia',
                'summary' => 'Ruang baca terbuka dan diskusi cerita hangat bersama komunitas.',
                'description' => 'Menumbuhkan kebiasaan membaca bersama anak, keluarga, dan relawan.',
                'schedule_label' => 'Jadwal menyesuaikan',
                'quota_label' => 'Terbuka',
                'quota_confirmed' => true,
                'learning_methods' => 'Read aloud, diskusi buku, dan berbagi cerita.',
                'registration_url' => null,
                'card_tone' => 'sage',
                'is_featured_schedule' => false,
                'sort_order' => 3,
            ]
        );

        if (Article::query()->count() === 0) {
            Article::query()->create([
                'title' => 'Membaca bersama, tumbuh bersama',
                'slug' => 'membaca-bersama-tumbuh-bersama',
                'topic' => 'Literasi',
                'excerpt' => 'Membaca bukan sekadar mengenal kata. Ia membuka ruang untuk bertanya, membayangkan, dan memahami dunia.',
                'content' => "Membaca bukan sekadar mengenal kata. Ia membuka ruang untuk bertanya, membayangkan, dan memahami dunia dari sudut pandang yang berbeda.\n\nDi ruang baca komunitas, setiap cerita menjadi awal percakapan. Anak-anak belajar menyampaikan pendapat, mendengarkan teman, dan menemukan hal baru dari halaman demi halaman.",
                'author_name' => 'Tim Garden of Knowledge',
                'reading_time_minutes' => 5,
                'cover_tone' => 'sage',
                'cover_label' => 'GROW THROUGH STORIES',
                'is_published' => true,
                'published_at' => '2026-12-12 09:00:00',
            ]);

            Article::query()->create([
                'title' => 'Belajar bahasa melalui permainan',
                'slug' => 'belajar-bahasa-melalui-permainan',
                'topic' => 'Pendidikan',
                'excerpt' => 'Permainan membantu anak menyerap kosakata baru dengan rasa senang dan tanpa rasa takut salah.',
                'content' => "Permainan membuat suasana belajar bahasa Inggris terasa akrab dan menyenangkan. Ketika anak tertawa dan berinteraksi, kosakata baru lebih mudah melekat.\n\nDi kelas English Club, kami memadukan lagu, cerita interaktif, dan tantangan kelompok agar setiap anak punya ruang untuk mencoba dan percaya diri.",
                'author_name' => 'Tim Garden of Knowledge',
                'reading_time_minutes' => 4,
                'cover_tone' => 'yellow',
                'cover_label' => 'PLAY & LEARN',
                'is_published' => true,
                'published_at' => '2026-12-08 09:00:00',
            ]);

            Article::query()->create([
                'title' => 'Cerita dari ruang komunitas',
                'slug' => 'cerita-dari-ruang-komunitas',
                'topic' => 'Kegiatan',
                'excerpt' => 'Kisah sederhana dari akhir pekan di taman baca Garden of Knowledge.',
                'content' => "Setiap akhir pekan, halaman kecil di Perum Rengganis berubah menjadi ruang penuh suara cerita dan diskusi.\n\nRelawan, orang tua, dan anak-anak saling berbagi buku favorit serta merayakan rasa ingin tahu bersama.",
                'author_name' => 'Tim Garden of Knowledge',
                'reading_time_minutes' => 3,
                'cover_tone' => 'peach',
                'cover_label' => 'COMMUNITY STORIES',
                'is_published' => true,
                'published_at' => '2026-12-01 09:00:00',
            ]);
        }

        if (Book::query()->count() === 0) {
            Book::query()->insert([
                [
                    'title' => 'Petualangan di Kebun',
                    'author' => null,
                    'category' => null,
                    'status' => 'Tersedia',
                    'description' => 'Kisah penjelajahan kecil di kebun belakang rumah.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'Ensiklopedia Kecil',
                    'author' => null,
                    'category' => null,
                    'status' => 'Tersedia',
                    'description' => 'Fakta menarik untuk pembaca muda yang penuh rasa ingin tahu.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'Dunia Kata',
                    'author' => null,
                    'category' => 'Bahasa',
                    'status' => 'Dipinjam',
                    'description' => 'Pengenalan kosakata sehari-hari yang dekat dengan dunia anak.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        if (GalleryItem::query()->count() === 0) {
            GalleryItem::query()->insert([
                [
                    'program_id' => $englishClub68->id,
                    'group_title' => 'Dokumentasi kegiatan 1',
                    'title' => 'Kegiatan English Club',
                    'activity_date' => 'Tanggal kegiatan menyusul',
                    'card_tone' => 'sage',
                    'has_photo_consent' => true,
                    'sort_order' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'program_id' => $englishClub68->id,
                    'group_title' => 'Dokumentasi kegiatan 1',
                    'title' => 'Membaca bersama',
                    'activity_date' => 'Tanggal kegiatan menyusul',
                    'card_tone' => 'peach',
                    'has_photo_consent' => true,
                    'sort_order' => 2,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'program_id' => $englishClub68->id,
                    'group_title' => 'Dokumentasi kegiatan 2',
                    'title' => 'Workshop komunitas',
                    'activity_date' => 'Tanggal kegiatan menyusul',
                    'card_tone' => 'peach',
                    'has_photo_consent' => true,
                    'sort_order' => 3,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'program_id' => $englishClub68->id,
                    'group_title' => 'Dokumentasi kegiatan 2',
                    'title' => 'Kelas kreatif',
                    'activity_date' => 'Tanggal kegiatan menyusul',
                    'card_tone' => 'sage',
                    'has_photo_consent' => true,
                    'sort_order' => 4,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'program_id' => $englishClub912->id,
                    'group_title' => 'Dokumentasi kegiatan 1',
                    'title' => 'Conversation practice',
                    'activity_date' => 'Tanggal kegiatan menyusul',
                    'card_tone' => 'sage',
                    'has_photo_consent' => true,
                    'sort_order' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'program_id' => $englishClub912->id,
                    'group_title' => 'Dokumentasi kegiatan 1',
                    'title' => 'Diskusi kelompok',
                    'activity_date' => 'Tanggal kegiatan menyusul',
                    'card_tone' => 'yellow',
                    'has_photo_consent' => true,
                    'sort_order' => 2,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        if (Registration::query()->count() === 0) {
            Registration::query()->create([
                'program_id' => $englishClub68->id,
                'child_name' => 'Alya Putri',
                'parent_name' => 'Rina',
                'age_group' => '6–8 tahun',
                'data_consent' => true,
                'photo_consent' => false,
                'status' => RegistrationStatus::New,
            ]);

            Registration::query()->create([
                'program_id' => $englishClub912->id,
                'child_name' => 'Bima Pratama',
                'parent_name' => 'Dedi',
                'age_group' => '9–12 tahun',
                'data_consent' => true,
                'photo_consent' => true,
                'status' => RegistrationStatus::Confirmed,
            ]);

            Registration::query()->create([
                'program_id' => $englishClub68->id,
                'child_name' => 'Citra Aulia',
                'parent_name' => 'Maya',
                'age_group' => '6–8 tahun',
                'data_consent' => true,
                'photo_consent' => false,
                'status' => RegistrationStatus::New,
            ]);
        }

        if (Contributor::query()->count() === 0) {
            Contributor::query()->insert([
                [
                    'name' => 'Nama pendiri 1',
                    'group' => 'Three Founders',
                    'role' => 'Pendiri 1',
                    'bio' => 'Deskripsi singkat belum diisi.',
                    'card_tone' => 'sage',
                    'sort_order' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Nama pendiri 2',
                    'group' => 'Three Founders',
                    'role' => 'Pendiri 2',
                    'bio' => 'Deskripsi singkat belum diisi.',
                    'card_tone' => 'sage',
                    'sort_order' => 2,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Nama pendiri 3',
                    'group' => 'Three Founders',
                    'role' => 'Pendiri 3',
                    'bio' => 'Deskripsi singkat belum diisi.',
                    'card_tone' => 'sage',
                    'sort_order' => 3,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Nama anggota 1',
                    'group' => 'Media and Technology',
                    'role' => 'Web Developer',
                    'bio' => 'Deskripsi singkat belum diisi.',
                    'card_tone' => 'yellow',
                    'sort_order' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Nama anggota 2',
                    'group' => 'Media and Technology',
                    'role' => 'Peran belum diisi',
                    'bio' => 'Deskripsi singkat belum diisi.',
                    'card_tone' => 'yellow',
                    'sort_order' => 2,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Nama pengajar 1',
                    'group' => 'Teachers (English Club)',
                    'role' => 'Pengajar 1',
                    'bio' => 'Deskripsi singkat belum diisi.',
                    'card_tone' => 'sage',
                    'sort_order' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Nama pengajar 2',
                    'group' => 'Teachers (English Club)',
                    'role' => 'Pengajar 2',
                    'bio' => 'Deskripsi singkat belum diisi.',
                    'card_tone' => 'sage',
                    'sort_order' => 2,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }
}
