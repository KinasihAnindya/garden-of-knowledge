-- =============================================================================
-- Garden of Knowledge — TiDB / MySQL 8.0 Schema & Dummy Data
-- =============================================================================
-- Kompatibel dengan TiDB Cloud (Serverless / Dedicated) & MySQL 8.0+
--
-- Catatan akun admin default:
--   Email    : admin@gardenofknowledge.id
--   Password : password
--   (Segera ganti password setelah login pertama di production!)
-- =============================================================================

CREATE DATABASE IF NOT EXISTS `garden_of_knowledge`
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `garden_of_knowledge`;

SET NAMES utf8mb4;
SET TIME_ZONE = '+00:00';

-- -----------------------------------------------------------------------------
-- 1. Laravel Migrations Table
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `migrations` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `migration` VARCHAR(255) NOT NULL,
    `batch` INT NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 2. Users, Password Resets, & Sessions
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
    `password` VARCHAR(255) NOT NULL,
    `remember_token` VARCHAR(100) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
    `email` VARCHAR(255) NOT NULL,
    `token` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `sessions` (
    `id` VARCHAR(255) NOT NULL,
    `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `ip_address` VARCHAR(45) NULL DEFAULT NULL,
    `user_agent` TEXT NULL,
    `payload` LONGTEXT NOT NULL,
    `last_activity` INT NOT NULL,
    PRIMARY KEY (`id`),
    KEY `sessions_user_id_index` (`user_id`),
    KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 3. Cache & Jobs (Standard Laravel Tables)
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `cache` (
    `key` VARCHAR(255) NOT NULL,
    `value` MEDIUMTEXT NOT NULL,
    `expiration` BIGINT NOT NULL,
    PRIMARY KEY (`key`),
    KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache_locks` (
    `key` VARCHAR(255) NOT NULL,
    `owner` VARCHAR(255) NOT NULL,
    `expiration` BIGINT NOT NULL,
    PRIMARY KEY (`key`),
    KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `jobs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `queue` VARCHAR(255) NOT NULL,
    `payload` LONGTEXT NOT NULL,
    `attempts` SMALLINT UNSIGNED NOT NULL,
    `reserved_at` INT UNSIGNED NULL DEFAULT NULL,
    `available_at` INT UNSIGNED NOT NULL,
    `created_at` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `job_batches` (
    `id` VARCHAR(255) NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `total_jobs` INT NOT NULL,
    `pending_jobs` INT NOT NULL,
    `failed_jobs` INT NOT NULL,
    `failed_job_ids` LONGTEXT NOT NULL,
    `options` MEDIUMTEXT NULL,
    `cancelled_at` INT NULL DEFAULT NULL,
    `created_at` INT NOT NULL,
    `finished_at` INT NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `failed_jobs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `uuid` VARCHAR(255) NOT NULL,
    `connection` VARCHAR(255) NOT NULL,
    `queue` VARCHAR(255) NOT NULL,
    `payload` LONGTEXT NOT NULL,
    `exception` LONGTEXT NOT NULL,
    `failed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
    KEY `failed_jobs_connection_queue_failed_at_index` (`connection`, `queue`, `failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 4. Application Tables
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `articles` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL,
    `topic` VARCHAR(255) NOT NULL DEFAULT 'Literasi',
    `excerpt` VARCHAR(500) NULL DEFAULT NULL,
    `content` LONGTEXT NOT NULL,
    `author_name` VARCHAR(255) NOT NULL DEFAULT 'Tim Garden of Knowledge',
    `reading_time_minutes` INT UNSIGNED NOT NULL DEFAULT 3,
    `cover_tone` VARCHAR(255) NOT NULL DEFAULT 'sage',
    `cover_label` VARCHAR(255) NOT NULL DEFAULT 'Artikel',
    `cover_image_url` VARCHAR(255) NULL DEFAULT NULL,
    `is_published` TINYINT(1) NOT NULL DEFAULT 1,
    `published_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `articles_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `books` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(255) NOT NULL,
    `author` VARCHAR(255) NULL DEFAULT NULL,
    `category` VARCHAR(255) NULL DEFAULT NULL,
    `status` VARCHAR(255) NOT NULL DEFAULT 'Tersedia',
    `description` TEXT NULL,
    `isbn` VARCHAR(255) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `programs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL,
    `eyebrow` VARCHAR(255) NULL DEFAULT NULL,
    `age_range` VARCHAR(255) NULL DEFAULT NULL,
    `summary` VARCHAR(500) NULL DEFAULT NULL,
    `description` TEXT NULL,
    `schedule_label` VARCHAR(255) NULL DEFAULT NULL,
    `quota_label` VARCHAR(255) NULL DEFAULT NULL,
    `quota_confirmed` TINYINT(1) NOT NULL DEFAULT 0,
    `learning_methods` VARCHAR(500) NULL DEFAULT NULL,
    `registration_url` VARCHAR(255) NULL DEFAULT NULL,
    `card_tone` VARCHAR(255) NOT NULL DEFAULT 'sage',
    `image_url` VARCHAR(255) NULL DEFAULT NULL,
    `is_featured_schedule` TINYINT(1) NOT NULL DEFAULT 0,
    `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `programs_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `gallery_items` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `program_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `group_title` VARCHAR(255) NOT NULL DEFAULT 'Dokumentasi kegiatan',
    `title` VARCHAR(255) NOT NULL,
    `activity_date` VARCHAR(255) NULL DEFAULT NULL,
    `image_url` VARCHAR(255) NULL DEFAULT NULL,
    `card_tone` VARCHAR(255) NOT NULL DEFAULT 'sage',
    `has_photo_consent` TINYINT(1) NOT NULL DEFAULT 0,
    `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `gallery_items_program_id_foreign` (`program_id`),
    CONSTRAINT `gallery_items_program_id_foreign`
        FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `registrations` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `program_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `child_name` VARCHAR(255) NOT NULL,
    `parent_name` VARCHAR(255) NOT NULL,
    `age_group` VARCHAR(255) NOT NULL,
    `data_consent` TINYINT(1) NOT NULL DEFAULT 0,
    `photo_consent` TINYINT(1) NOT NULL DEFAULT 0,
    `status` VARCHAR(255) NOT NULL DEFAULT 'Baru',
    `notes` TEXT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `registrations_program_id_foreign` (`program_id`),
    CONSTRAINT `registrations_program_id_foreign`
        FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `contributors` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `group` VARCHAR(255) NOT NULL,
    `role` VARCHAR(255) NULL DEFAULT NULL,
    `bio` TEXT NULL,
    `photo_url` VARCHAR(255) NULL DEFAULT NULL,
    `card_tone` VARCHAR(255) NOT NULL DEFAULT 'sage',
    `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `site_settings` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `key` VARCHAR(255) NOT NULL,
    `value` TEXT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `site_settings_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================================
-- 5. Seed Data (Dummy Data)
-- =============================================================================

-- Migrations history (agar `php artisan migrate:status` sinkron)
INSERT IGNORE INTO `migrations` (`id`, `migration`, `batch`) VALUES
    (1, '0001_01_01_000000_create_users_table', 1),
    (2, '0001_01_01_000001_create_cache_table', 1),
    (3, '0001_01_01_000002_create_jobs_table', 1),
    (4, '2026_12_22_021943_create_articles_table', 1),
    (5, '2026_12_22_021944_create_books_table', 1),
    (6, '2026_12_22_021945_create_programs_table', 1),
    (7, '2026_12_22_021946_create_gallery_items_table', 1),
    (8, '2026_12_22_021947_create_registrations_table', 1),
    (9, '2026_12_22_021948_create_contributors_table', 1),
    (10, '2026_12_24_022839_create_site_settings_table', 2);

-- Admin User (email: admin@gardenofknowledge.id | password: password)
INSERT IGNORE INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
    (1, 'Admin Garden of Knowledge', 'admin@gardenofknowledge.id', NOW(), '$2y$12$dNYeSQYBxIL91wwKTFBLFOrEKXSyx6drVLIE7pw.C0.2Y17GMHfZi', NULL, NOW(), NOW());

-- Programs
INSERT IGNORE INTO `programs` (`id`, `name`, `slug`, `eyebrow`, `age_range`, `summary`, `description`, `schedule_label`, `quota_label`, `quota_confirmed`, `learning_methods`, `registration_url`, `card_tone`, `image_url`, `is_featured_schedule`, `sort_order`, `created_at`, `updated_at`) VALUES
    (1, 'English Club 6–8 tahun', 'english-club-6-8-tahun', NULL, '6–8 tahun', 'Aktivitas bahasa Inggris melalui permainan, cerita, dan eksplorasi.', 'Belajar bahasa Inggris lewat bermain dan bercerita.', 'Sabtu · 09.00–10.00', 'Perlu konfirmasi', 0, 'Games, songs, storytelling, dan aktivitas kreatif.', NULL, 'sage', NULL, 1, 1, NOW(), NOW()),
    (2, 'English Club 9–12 tahun', 'english-club-9-12-tahun', NULL, '9–12 tahun', 'Latihan komunikasi, kosakata, dan kepercayaan diri dalam suasana suportif.', 'Berlatih berkomunikasi dan berani menyampaikan ide.', 'Minggu · 10.00–11.00', '20 Siswa', 1, 'Conversation practice, projects, games, dan storytelling.', NULL, 'yellow', NULL, 1, 2, NOW(), NOW()),
    (3, 'Sesi membaca bersama', 'sesi-membaca-bersama', NULL, 'Semua usia', 'Ruang baca terbuka dan diskusi cerita hangat bersama komunitas.', 'Menumbuhkan kebiasaan membaca bersama anak, keluarga, dan relawan.', 'Jadwal menyesuaikan', 'Terbuka', 1, 'Read aloud, diskusi buku, dan berbagi cerita.', NULL, 'sage', NULL, 0, 3, NOW(), NOW());

-- Articles
INSERT IGNORE INTO `articles` (`id`, `title`, `slug`, `topic`, `excerpt`, `content`, `author_name`, `reading_time_minutes`, `cover_tone`, `cover_label`, `cover_image_url`, `is_published`, `published_at`, `created_at`, `updated_at`) VALUES
    (1, 'Membaca bersama, tumbuh bersama', 'membaca-bersama-tumbuh-bersama', 'Literasi', 'Membaca bukan sekadar mengenal kata. Ia membuka ruang untuk bertanya, membayangkan, dan memahami dunia.', 'Membaca bukan sekadar mengenal kata. Ia membuka ruang untuk bertanya, membayangkan, dan memahami dunia dari sudut pandang yang berbeda.\n\nDi ruang baca komunitas, setiap cerita menjadi awal percakapan. Anak-anak belajar menyampaikan pendapat, mendengarkan teman, dan menemukan hal baru dari halaman demi halaman.', 'Tim Garden of Knowledge', 5, 'sage', 'GROW THROUGH STORIES', NULL, 1, '2026-12-12 09:00:00', NOW(), NOW()),
    (2, 'Belajar bahasa melalui permainan', 'belajar-bahasa-melalui-permainan', 'Pendidikan', 'Permainan membantu anak menyerap kosakata baru dengan rasa senang dan tanpa rasa takut salah.', 'Permainan membuat suasana belajar bahasa Inggris terasa akrab dan menyenangkan. Ketika anak tertawa dan berinteraksi, kosakata baru lebih mudah melekat.\n\nDi kelas English Club, kami memadukan lagu, cerita interaktif, dan tantangan kelompok agar setiap anak punya ruang untuk mencoba dan percaya diri.', 'Tim Garden of Knowledge', 4, 'yellow', 'PLAY & LEARN', NULL, 1, '2026-12-08 09:00:00', NOW(), NOW()),
    (3, 'Cerita dari ruang komunitas', 'cerita-dari-ruang-komunitas', 'Kegiatan', 'Kisah sederhana dari akhir pekan di taman baca Garden of Knowledge.', 'Setiap akhir pekan, halaman kecil di Perum Rengganis berubah menjadi ruang penuh suara cerita dan diskusi.\n\nRelawan, orang tua, dan anak-anak saling berbagi buku favorit serta merayakan rasa ingin tahu bersama.', 'Tim Garden of Knowledge', 3, 'peach', 'COMMUNITY STORIES', NULL, 1, '2026-12-01 09:00:00', NOW(), NOW());

-- Books
INSERT IGNORE INTO `books` (`id`, `title`, `author`, `category`, `status`, `description`, `isbn`, `created_at`, `updated_at`) VALUES
    (1, 'Petualangan di Kebun', NULL, NULL, 'Tersedia', 'Kisah penjelajahan kecil di kebun belakang rumah.', NULL, NOW(), NOW()),
    (2, 'Ensiklopedia Kecil', NULL, NULL, 'Tersedia', 'Fakta menarik untuk pembaca muda yang penuh rasa ingin tahu.', NULL, NOW(), NOW()),
    (3, 'Dunia Kata', NULL, 'Bahasa', 'Dipinjam', 'Pengenalan kosakata sehari-hari yang dekat dengan dunia anak.', NULL, NOW(), NOW());

-- Gallery Items
INSERT IGNORE INTO `gallery_items` (`id`, `program_id`, `group_title`, `title`, `activity_date`, `image_url`, `card_tone`, `has_photo_consent`, `sort_order`, `created_at`, `updated_at`) VALUES
    (1, 1, 'Dokumentasi kegiatan 1', 'Kegiatan English Club', 'Tanggal kegiatan menyusul', NULL, 'sage', 1, 1, NOW(), NOW()),
    (2, 1, 'Dokumentasi kegiatan 1', 'Membaca bersama', 'Tanggal kegiatan menyusul', NULL, 'peach', 1, 2, NOW(), NOW()),
    (3, 1, 'Dokumentasi kegiatan 2', 'Workshop komunitas', 'Tanggal kegiatan menyusul', NULL, 'peach', 1, 3, NOW(), NOW()),
    (4, 1, 'Dokumentasi kegiatan 2', 'Kelas kreatif', 'Tanggal kegiatan menyusul', NULL, 'sage', 1, 4, NOW(), NOW()),
    (5, 2, 'Dokumentasi kegiatan 1', 'Conversation practice', 'Tanggal kegiatan menyusul', NULL, 'sage', 1, 1, NOW(), NOW()),
    (6, 2, 'Dokumentasi kegiatan 1', 'Diskusi kelompok', 'Tanggal kegiatan menyusul', NULL, 'yellow', 1, 2, NOW(), NOW());

-- Registrations (data contoh)
INSERT IGNORE INTO `registrations` (`id`, `program_id`, `child_name`, `parent_name`, `age_group`, `data_consent`, `photo_consent`, `status`, `notes`, `created_at`, `updated_at`) VALUES
    (1, 1, 'Alya Putri', 'Rina', '6–8 tahun', 1, 0, 'Baru', NULL, NOW(), NOW()),
    (2, 2, 'Bima Pratama', 'Dedi', '9–12 tahun', 1, 1, 'Dikonfirmasi', NULL, NOW(), NOW()),
    (3, 1, 'Citra Aulia', 'Maya', '6–8 tahun', 1, 0, 'Baru', NULL, NOW(), NOW());

-- Contributors
INSERT IGNORE INTO `contributors` (`id`, `name`, `group`, `role`, `bio`, `photo_url`, `card_tone`, `sort_order`, `created_at`, `updated_at`) VALUES
    (1, 'Nama pendiri 1', 'Three Founders', 'Pendiri 1', 'Deskripsi singkat belum diisi.', NULL, 'sage', 1, NOW(), NOW()),
    (2, 'Nama pendiri 2', 'Three Founders', 'Pendiri 2', 'Deskripsi singkat belum diisi.', NULL, 'sage', 2, NOW(), NOW()),
    (3, 'Nama pendiri 3', 'Three Founders', 'Pendiri 3', 'Deskripsi singkat belum diisi.', NULL, 'sage', 3, NOW(), NOW()),
    (4, 'Nama anggota 1', 'Media and Technology', 'Web Developer', 'Deskripsi singkat belum diisi.', NULL, 'yellow', 1, NOW(), NOW()),
    (5, 'Nama anggota 2', 'Media and Technology', 'Peran belum diisi', 'Deskripsi singkat belum diisi.', NULL, 'yellow', 2, NOW(), NOW()),
    (6, 'Nama pengajar 1', 'Teachers (English Club)', 'Pengajar 1', 'Deskripsi singkat belum diisi.', NULL, 'sage', 1, NOW(), NOW()),
    (7, 'Nama pengajar 2', 'Teachers (English Club)', 'Pengajar 2', 'Deskripsi singkat belum diisi.', NULL, 'sage', 2, NOW(), NOW());

-- Site Settings (Default konten header halaman Program)
INSERT IGNORE INTO `site_settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES
    (1, 'programs_page_title', 'Katalog Program', NOW(), NOW()),
    (2, 'programs_page_subtitle', 'Pilih ruang belajar yang sesuai dengan tahap tumbuh anak. Klik kartu program untuk melihat galeri dokumentasi.', NOW(), NOW());
