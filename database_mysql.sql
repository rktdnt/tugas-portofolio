-- =============================================================================
-- Skema Database MySQL / MariaDB — Portofolio Laravel 13
-- Mahasiswa: Raya Mahardika Ibrahim (NIM: 125103014)
-- =============================================================================

CREATE TABLE IF NOT EXISTS `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL UNIQUE,
    `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
    `password` VARCHAR(255) NOT NULL,
    `remember_token` VARCHAR(100) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_data_pribadi` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `nama` VARCHAR(150) NOT NULL,
    `tagline` VARCHAR(200) NOT NULL,
    `bio_ringkas` TEXT NULL,
    `bio_lengkap` JSON NULL,
    `status_kerja` TEXT NULL,
    `domisili` VARCHAR(100) NOT NULL DEFAULT 'Jakarta, DKI Jakarta, ID',
    `email` VARCHAR(100) NOT NULL DEFAULT 'rayamahardikaibrahim@gmail.com',
    `github_url` TEXT NULL,
    `linkedin_url` TEXT NULL,
    `website_url` TEXT NULL,
    `badges` JSON NULL,
    `avatar` VARCHAR(255) NOT NULL DEFAULT 'avatar.png',
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_portofolio` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `nama` VARCHAR(150) NOT NULL,
    `singkatan` VARCHAR(10) NOT NULL DEFAULT 'PRJ',
    `kategori` VARCHAR(80) NOT NULL,
    `meta` VARCHAR(100) NULL,
    `deskripsi` TEXT NULL,
    `teknologi` JSON NULL,
    `peran` VARCHAR(80) NULL,
    `status` VARCHAR(50) NOT NULL DEFAULT 'Aktif',
    `link_url` TEXT NULL,
    `link_text` VARCHAR(100) NOT NULL DEFAULT 'Lihat Repo →',
    `fitur_kunci` JSON NULL,
    `tahun` VARCHAR(50) NULL,
    `is_featured` TINYINT(1) NOT NULL DEFAULT 1,
    `urutan` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_pendidikan` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `jurusan` VARCHAR(150) NOT NULL,
    `instansi` VARCHAR(150) NOT NULL,
    `periode` VARCHAR(100) NOT NULL,
    `deskripsi` TEXT NULL,
    `urutan` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_skill` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `kategori` VARCHAR(50) NOT NULL,
    `judul` VARCHAR(100) NOT NULL,
    `detail` TEXT NOT NULL,
    `urutan` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_pengalaman` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `posisi` VARCHAR(150) NOT NULL,
    `instansi` VARCHAR(150) NOT NULL,
    `periode` VARCHAR(100) NOT NULL,
    `deskripsi` TEXT NULL,
    `urutan` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_kontak` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `nama` TEXT NOT NULL,
    `email` TEXT NOT NULL,
    `telepon` TEXT NULL,
    `kategori` VARCHAR(50) NOT NULL DEFAULT 'diskusi',
    `layanan` VARCHAR(50) NOT NULL DEFAULT 'backend',
    `pesan` TEXT NOT NULL,
    `is_read` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_data_pribadi` (`id`, `nama`, `tagline`, `bio_ringkas`, `bio_lengkap`, `status_kerja`, `domisili`, `email`, `github_url`, `linkedin_url`, `website_url`, `badges`, `avatar`)
VALUES (
    1,
    'Raya Mahardika Ibrahim',
    'Software Engineer • Backend Developer • AOSP Enthusiast',
    'Mahasiswa Teknik Informatika di Universitas Paramadina yang berdedikasi membangun arsitektur backend yang andal, scalable, sistem operasi Android murni (AOSP), serta ekosistem aplikasi web modern yang mengutamakan performa tinggi dan kepuasan pengguna.',
    JSON_ARRAY(
        'Halo! Saya Raya Mahardika Ibrahim, seorang pengembang perangkat lunak yang berfokus pada pengembangan backend, arsitektur data terdistribusi, serta kustomisasi sistem operasi berbasis Android Open Source Project (AOSP).',
        'Saya memiliki pengalaman aktif di lingkungan himpunan mahasiswa (HIMTI Universitas Paramadina) dalam divisi riset dan teknologi, sekaligus memegang peran sebagai Co-lead Developer di Halcyon Project yang mengelola codebase sistem operasi Android terbuka bagi komunitas.',
        'Prinsip utama saya dalam berkarya adalah mengutamakan struktur kode yang rapi, efisiensi konsumsi memori dan daya, serta skalabilitas sistem yang teruji.'
    ),
    'Terbuka untuk tawaran magang, freelance backend, dan proyek riset kolaboratif.',
    'Jakarta, DKI Jakarta, ID',
    'rayamahardikaibrahim@gmail.com',
    'https://github.com/rktdnt',
    'https://linkedin.com/in/raya-mahardika-57bb10326',
    'https://rypl.my.id',
    JSON_ARRAY('# Backend Developer', '# Software Engineer', '# Android & AOSP', '# Next.js & PostgreSQL'),
    'avatar.png'
) ON DUPLICATE KEY UPDATE `nama` = VALUES(`nama`);
