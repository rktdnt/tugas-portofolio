-- =============================================================================
-- Skema Database Modul Pembelajaran Pemrograman Web & Portofolio
-- Mahasiswa: Raya Mahardika Ibrahim (NIM: 125103014)
-- Engine: PostgreSQL (Supabase)
-- =============================================================================

-- 1. TABEL DATA PRIBADI (tbl_data_pribadi)
CREATE TABLE IF NOT EXISTS tbl_data_pribadi (
    id SERIAL PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    tagline VARCHAR(200) NOT NULL,
    bio_ringkas TEXT,
    bio_lengkap TEXT[],
    status_kerja TEXT,
    domisili VARCHAR(100) DEFAULT 'Jakarta, DKI Jakarta, ID',
    email VARCHAR(100) DEFAULT 'rayamahardikaibrahim@gmail.com',
    github_url TEXT DEFAULT 'https://github.com/rktdnt',
    linkedin_url TEXT DEFAULT 'https://linkedin.com/in/raya-mahardika-57bb10326',
    website_url TEXT DEFAULT 'https://rypl.my.id',
    badges TEXT[],
    avatar VARCHAR(255) DEFAULT 'avatar.png',
    created_at TIMESTAMPTZ DEFAULT timezone('utc'::text, now())
);

-- Seed Data tbl_data_pribadi
INSERT INTO tbl_data_pribadi (
    id, nama, tagline, bio_ringkas, bio_lengkap, status_kerja, domisili, email, github_url, linkedin_url, website_url, badges, avatar
) VALUES (
    1,
    'Raya Mahardika Ibrahim',
    'Software Engineer • Backend Developer • AOSP Enthusiast',
    'Mahasiswa Teknik Informatika di Universitas Paramadina yang berdedikasi membangun arsitektur backend yang andal, scalable, sistem operasi Android murni (AOSP), serta ekosistem aplikasi web modern yang mengutamakan performa tinggi dan kepuasan pengguna.',
    ARRAY[
        'Halo! Saya Raya Mahardika Ibrahim, seorang pengembang perangkat lunak yang berfokus pada pengembangan backend, arsitektur data terdistribusi, serta kustomisasi sistem operasi berbasis Android Open Source Project (AOSP).',
        'Saya memiliki pengalaman aktif di lingkungan himpunan mahasiswa (HIMTI Universitas Paramadina) dalam divisi riset dan teknologi, sekaligus memegang peran sebagai Co-lead Developer di Halcyon Project yang mengelola codebase sistem operasi Android terbuka bagi komunitas.',
        'Prinsip utama saya dalam berkarya adalah mengutamakan struktur kode yang rapi, efisiensi konsumsi memori dan daya, serta skalabilitas sistem yang teruji.'
    ],
    'Terbuka untuk tawaran magang, freelance backend, dan proyek riset kolaboratif.',
    'Jakarta, DKI Jakarta, ID',
    'rayamahardikaibrahim@gmail.com',
    'https://github.com/rktdnt',
    'https://linkedin.com/in/raya-mahardika-57bb10326',
    'https://rypl.my.id',
    ARRAY['# Backend Developer', '# Software Engineer', '# Android & AOSP', '# Next.js & PostgreSQL'],
    'avatar.png'
) ON CONFLICT (id) DO NOTHING;


-- 2. TABEL PORTOFOLIO / PROYEK (tbl_portofolio)
CREATE TABLE IF NOT EXISTS tbl_portofolio (
    id SERIAL PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    singkatan VARCHAR(10) DEFAULT 'PRJ',
    kategori VARCHAR(80) NOT NULL,
    meta VARCHAR(100),
    deskripsi TEXT,
    teknologi TEXT[],
    peran VARCHAR(80),
    status VARCHAR(50) DEFAULT 'Aktif',
    link_url TEXT,
    link_text VARCHAR(100) DEFAULT 'Lihat Repo →',
    fitur_kunci TEXT[],
    tahun VARCHAR(50),
    is_featured BOOLEAN DEFAULT TRUE,
    urutan INT DEFAULT 0,
    created_at TIMESTAMPTZ DEFAULT timezone('utc'::text, now())
);

-- Seed Data tbl_portofolio
INSERT INTO tbl_portofolio (
    id, nama, singkatan, kategori, meta, deskripsi, teknologi, peran, status, link_url, link_text, fitur_kunci, tahun, is_featured, urutan
) VALUES
(
    1,
    'Sistem Manajemen Event HIMTI',
    'SME',
    'Web Application',
    'HIMTI Universitas Paramadina',
    'Aplikasi berbasis web untuk otomasi administrasi kegiatan himpunan, mencakup portal pendaftaran peserta, manajemen jadwal agenda, verifikasi tiket QR, dan pelaporan real-time.',
    ARRAY['Next.js', 'Tailwind', 'Neon PostgreSQL', 'Prisma ORM'],
    'Lead Fullstack',
    'Aktif',
    'https://github.com/informatics-paramadina/events-himti',
    'Buka Repositori GitHub',
    ARRAY[
        'Autentikasi role-based (Admin, Panitia, dan Peserta).',
        'Penerbitan e-tiket dengan QR Code verifikasi.',
        'Integrasi basis data serverless Neon PostgreSQL via Prisma ORM.'
    ],
    '2026 - Sekarang',
    TRUE,
    1
),
(
    2,
    'Halcyon Project (AOSP ROM)',
    'HP',
    'Mobile / Custom ROM',
    'Des 2025 - Sekarang • Co-lead',
    'Custom ROM berbasis Android Open Source Project (AOSP) yang mengedepankan performa sistem yang ringan, manajemen daya efisien, dan antarmuka bersih tanpa bloatware.',
    ARRAY['AOSP', 'Android', 'Kotlin', 'Java'],
    'Co-lead Developer',
    'Aktif',
    'https://github.com/halcyonproject',
    'Buka Organisasi GitHub',
    ARRAY[
        'Kustomisasi framework dan patch performa kernel.',
        'UI minimalis berorientasi Material You tanpa bloatware.',
        'Dukungan continuous integration (CI) build otomatis.'
    ],
    '2025 - Sekarang',
    TRUE,
    2
),
(
    3,
    'Portofolio Pribadi (rypl.my.id)',
    'RM',
    'Personal Website',
    'Okt 2026 • Frontend Dev',
    'Situs web portofolio personal responsif dengan estetika Apple Liquid Glass dan palet Android Monet Monochrome untuk memamerkan proyek, riwayat teknis, dan formulir kontak interaktif.',
    ARRAY['React', 'TypeScript', 'Vite', 'Tailwind CSS'],
    'Frontend Developer',
    'Selesai',
    'https://rypl.my.id',
    'Kunjungi Situs Web',
    ARRAY[
        'Desain Apple Liquid Glass dengan efek specular reflection.',
        'Palet warna Android Monet Monochrome responsif.',
        'Formulir interaktif terintegrasi database REST API.'
    ],
    '2026',
    TRUE,
    3
),
(
    4,
    'LKS ITNSA Jakarta Timur',
    'LKS',
    'Kompetisi Jaringan',
    'SMK BW 1',
    'Lomba Kompetensi Siswa bidang IT Network System Administration tingkat Jakarta Timur.',
    ARRAY['Debian Server', 'Cisco IOS', 'BIND', 'BGP'],
    'Peserta / Juara 4',
    'Tersertifikasi',
    '',
    'SMK BW 1',
    ARRAY[
        'Konfigurasi routing dinamis BGP dan OSPF.',
        'Implementasi server DNS, Mail, dan Web pada Debian Linux.',
        'Pengujian keamanan jaringan dan manajemen subnetting.'
    ],
    '2024',
    FALSE,
    4
) ON CONFLICT (id) DO NOTHING;


-- 3. TABEL PENDIDIKAN (tbl_pendidikan)
CREATE TABLE IF NOT EXISTS tbl_pendidikan (
    id SERIAL PRIMARY KEY,
    jurusan VARCHAR(150) NOT NULL,
    instansi VARCHAR(150) NOT NULL,
    periode VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    urutan INT DEFAULT 0,
    created_at TIMESTAMPTZ DEFAULT timezone('utc'::text, now())
);

-- Seed Data tbl_pendidikan
INSERT INTO tbl_pendidikan (id, jurusan, instansi, periode, deskripsi, urutan) VALUES
(
    1,
    'S1 Teknik Informatika',
    'Universitas Paramadina',
    '2025 - Sekarang',
    'Fokus studi pada Rekayasa Perangkat Lunak, Struktur Data & Algoritma, Basis Data, dan Arsitektur Sistem.',
    1
),
(
    2,
    'Teknik Komputer & Jaringan (TKJ)',
    'SMK Budhi Warman 1 Jakarta',
    '2022 - 2025',
    'Juara Harapan 1 LKS IT Network System Administration (ITNSA) Wilayah II Jakarta Timur dan aktif dalam klub Robotik.',
    2
) ON CONFLICT (id) DO NOTHING;


-- 4. TABEL SKILL / KEAHLIAN (tbl_skill)
CREATE TABLE IF NOT EXISTS tbl_skill (
    id SERIAL PRIMARY KEY,
    kategori VARCHAR(50) NOT NULL,
    judul VARCHAR(100) NOT NULL,
    detail TEXT NOT NULL,
    urutan INT DEFAULT 0,
    created_at TIMESTAMPTZ DEFAULT timezone('utc'::text, now())
);

-- Seed Data tbl_skill
INSERT INTO tbl_skill (id, kategori, judul, detail, urutan) VALUES
(1, 'spesialisasi', 'Backend', 'Node.js, Express, REST APIs, Prisma ORM', 1),
(2, 'spesialisasi', 'Database', 'PostgreSQL, Neon Serverless DB, MySQL', 2),
(3, 'spesialisasi', 'Mobile / OS', 'AOSP (Android Open Source Project), Java, Kotlin', 3),
(4, 'spesialisasi', 'Frontend & Tools', 'React.js, Next.js, Tailwind CSS, Git, Linux', 4),
(5, 'metodologi', 'Riset & Spesifikasi', 'Menentukan arsitektur data dan alur logika sebelum penulisan kode.', 1),
(6, 'metodologi', 'Pengembangan Kode', 'Menulis kode modular dengan prinsip Clean Architecture.', 2),
(7, 'metodologi', 'Review & Testing', 'Menjalankan uji performa dan peer code review via pull request.', 3),
(8, 'metodologi', 'Deployment', 'Menerapkan continuous integration (CI) menuju cloud platform.', 4)
ON CONFLICT (id) DO NOTHING;


-- 5. TABEL PENGALAMAN (tbl_pengalaman)
CREATE TABLE IF NOT EXISTS tbl_pengalaman (
    id SERIAL PRIMARY KEY,
    posisi VARCHAR(150) NOT NULL,
    instansi VARCHAR(150) NOT NULL,
    periode VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    urutan INT DEFAULT 0,
    created_at TIMESTAMPTZ DEFAULT timezone('utc'::text, now())
);

-- Seed Data tbl_pengalaman
INSERT INTO tbl_pengalaman (id, posisi, instansi, periode, deskripsi, urutan) VALUES
(
    1,
    'Research and Technology Department',
    'HIMTI Universitas Paramadina',
    'Feb 2026 - Sekarang',
    'Mengelola infrastruktur teknologi himpunan, database terpusat, server acara, dan platform web internal.',
    1
),
(
    2,
    'Co-lead Developer',
    'Halcyon Project',
    'Des 2025 - Sekarang',
    'Mengembangkan source code inti ROM Android, mengarahkan review commit komunitas, dan mengoptimalkan kernel patch.',
    2
) ON CONFLICT (id) DO NOTHING;


-- 6. TABEL KONTAK / PESAN MASUK (tbl_kontak)
CREATE TABLE IF NOT EXISTS tbl_kontak (
    id BIGSERIAL PRIMARY KEY,
    nama TEXT NOT NULL,
    email TEXT NOT NULL,
    telepon TEXT,
    kategori TEXT DEFAULT 'diskusi',
    layanan TEXT DEFAULT 'backend',
    pesan TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMPTZ DEFAULT timezone('utc'::text, now()),
    updated_at TIMESTAMPTZ DEFAULT timezone('utc'::text, now())
);

-- =============================================================================
-- HAK AKSES SUPABASE (Nonaktifkan RLS agar dapat diakses publik via REST API)
-- =============================================================================
ALTER TABLE tbl_data_pribadi DISABLE ROW LEVEL SECURITY;
ALTER TABLE tbl_portofolio DISABLE ROW LEVEL SECURITY;
ALTER TABLE tbl_pendidikan DISABLE ROW LEVEL SECURITY;
ALTER TABLE tbl_skill DISABLE ROW LEVEL SECURITY;
ALTER TABLE tbl_pengalaman DISABLE ROW LEVEL SECURITY;
ALTER TABLE tbl_kontak DISABLE ROW LEVEL SECURITY;
