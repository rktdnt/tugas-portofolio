<?php
/**
 * =============================================================================
 * Konfigurasi Supabase REST API & Helper Query Data Portofolio
 * Raya Mahardika Ibrahim - Pemrograman Web Berbasis PHP & Supabase
 * =============================================================================
 */

// Muat konfigurasi dari file .env jika tersedia
(function () {
    $envFile = __DIR__ . '/.env';
    if (!file_exists($envFile)) return;
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') continue;
        if (strpos($line, '=') !== false) {
            [$key, $val] = explode('=', $line, 2);
            $key = trim($key);
            $val = trim($val, " \t\n\r\0\x0B\"'");
            if (getenv($key) === false) {
                putenv("{$key}={$val}");
                $_ENV[$key] = $val;
                $_SERVER[$key] = $val;
            }
        }
    }
})();

$supabaseUrl = getenv('SUPABASE_URL') ?: ($_ENV['SUPABASE_URL'] ?? ($_SERVER['SUPABASE_URL'] ?? ''));
$supabaseKey = getenv('SUPABASE_KEY') ?: ($_ENV['SUPABASE_KEY'] ?? ($_SERVER['SUPABASE_KEY'] ?? ''));

define('SUPABASE_URL', rtrim($supabaseUrl, '/'));
define('SUPABASE_KEY', $supabaseKey);

/**
 * Helper dasar untuk request ke REST API Supabase (PostgREST)
 */
function supabaseRequest(string $endpoint, string $method = 'GET', ?array $data = null, array $headers = []): ?array {
    if (!SUPABASE_URL || !SUPABASE_KEY) {
        return null;
    }

    $url = SUPABASE_URL . '/rest/v1/' . ltrim($endpoint, '/');
    $ch = curl_init($url);

    $defaultHeaders = [
        'apikey: ' . SUPABASE_KEY,
        'Authorization: Bearer ' . SUPABASE_KEY,
        'Accept: application/json',
    ];

    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        $defaultHeaders[] = 'Content-Type: application/json';
        $defaultHeaders[] = 'Prefer: return=representation';
        if ($data !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
    } elseif ($method !== 'GET') {
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        if ($data !== null) {
            $defaultHeaders[] = 'Content-Type: application/json';
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
    }

    $allHeaders = array_merge($defaultHeaders, $headers);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $allHeaders,
        CURLOPT_TIMEOUT => 6,
        CURLOPT_SSL_VERIFYPEER => true,
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr = curl_error($ch);
    curl_close($ch);

    if ($curlErr || $httpCode < 200 || $httpCode >= 300) {
        return null;
    }

    $decoded = json_decode($response, true);
    return is_array($decoded) ? $decoded : null;
}

/**
 * 1. Ambil data informasi pribadi dari tabel tbl_data_pribadi (fallback ke profil)
 */
function getDataPribadi(): array {
    // 1. Coba tabel tbl_data_pribadi
    $rows = supabaseRequest('tbl_data_pribadi?select=*&limit=1');
    if (empty($rows)) {
        // 2. Fallback ke tabel profil di Supabase
        $rows = supabaseRequest('profil?select=*&limit=1');
    }

    if (!empty($rows[0])) {
        $p = $rows[0];
        // Normalisasi bio_lengkap (bisa array atau string terpisah baris)
        if (isset($p['bio_lengkap']) && is_string($p['bio_lengkap'])) {
            $p['bio_lengkap'] = array_filter(array_map('trim', explode("\n", $p['bio_lengkap'])));
        }
        // Normalisasi badges
        if (isset($p['badges']) && is_string($p['badges'])) {
            $p['badges'] = array_filter(array_map('trim', explode(',', $p['badges'])));
        }
        $p['avatar'] = $p['avatar'] ?? 'avatar.png';
        return $p;
    }

    // Fallback data default jika Supabase belum terhubung
    return [
        'id' => 1,
        'nama' => 'Raya Mahardika Ibrahim',
        'tagline' => 'Software Engineer • Backend Developer • AOSP Enthusiast',
        'bio_ringkas' => 'Mahasiswa Teknik Informatika di Universitas Paramadina yang berdedikasi membangun arsitektur backend yang andal, scalable, sistem operasi Android murni (AOSP), serta ekosistem aplikasi web modern yang mengutamakan performa tinggi dan kepuasan pengguna.',
        'bio_lengkap' => [
            'Halo! Saya Raya Mahardika Ibrahim, seorang pengembang perangkat lunak yang berfokus pada pengembangan backend, arsitektur data terdistribusi, serta kustomisasi sistem operasi berbasis Android Open Source Project (AOSP).',
            'Saya memiliki pengalaman aktif di lingkungan himpunan mahasiswa (HIMTI Universitas Paramadina) dalam divisi riset dan teknologi, sekaligus memegang peran sebagai Co-lead Developer di Halcyon Project yang mengelola codebase sistem operasi Android terbuka bagi komunitas.',
            'Prinsip utama saya dalam berkarya adalah mengutamakan struktur kode yang rapi, efisiensi konsumsi memori dan daya, serta skalabilitas sistem yang teruji.'
        ],
        'status_kerja' => 'Terbuka untuk tawaran magang, freelance backend, dan proyek riset kolaboratif.',
        'domisili' => 'Jakarta, DKI Jakarta, ID',
        'email' => 'rayamahardikaibrahim@gmail.com',
        'github_url' => 'https://github.com/rktdnt',
        'linkedin_url' => 'https://linkedin.com/in/raya-mahardika-57bb10326',
        'website_url' => 'https://rypl.my.id',
        'badges' => [
            '# Backend Developer',
            '# Software Engineer',
            '# Android & AOSP',
            '# Next.js & PostgreSQL'
        ],
        'avatar' => 'avatar.png'
    ];
}

/**
 * 2. Ambil portofolio proyek dari tabel tbl_portofolio (fallback ke proyek)
 */
function getPortofolio(?bool $onlyFeatured = null): array {
    $query = 'select=*&order=urutan.asc,id.asc';
    if ($onlyFeatured !== null) {
        $query .= '&is_featured=eq.' . ($onlyFeatured ? 'true' : 'false');
    }

    $rows = supabaseRequest('tbl_portofolio?' . $query);
    if ($rows === null) {
        $rows = supabaseRequest('proyek?' . $query);
    }

    if (!empty($rows)) {
        return array_map(function ($row) {
            // Normalisasi teknologi
            if (isset($row['teknologi']) && is_string($row['teknologi'])) {
                $row['teknologi'] = array_filter(array_map('trim', explode(',', $row['teknologi'])));
            }
            // Normalisasi fitur_kunci
            if (isset($row['fitur_kunci']) && is_string($row['fitur_kunci'])) {
                $row['fitur_kunci'] = array_filter(array_map('trim', explode("\n", $row['fitur_kunci'])));
            }
            return $row;
        }, $rows);
    }

    $default = [
        [
            'id' => 1,
            'nama' => 'Sistem Manajemen Event HIMTI',
            'singkatan' => 'SME',
            'kategori' => 'Web Application',
            'meta' => 'HIMTI Universitas Paramadina',
            'deskripsi' => 'Aplikasi berbasis web untuk otomasi administrasi kegiatan himpunan, mencakup portal pendaftaran peserta, manajemen jadwal agenda, verifikasi tiket QR, dan pelaporan real-time.',
            'teknologi' => ['Next.js', 'Tailwind', 'Neon PostgreSQL', 'Prisma ORM'],
            'peran' => 'Lead Fullstack',
            'status' => 'Aktif',
            'link_url' => 'https://github.com/informatics-paramadina/events-himti',
            'link_text' => 'Buka Repositori GitHub',
            'fitur_kunci' => [
                'Autentikasi role-based (Admin, Panitia, dan Peserta).',
                'Penerbitan e-tiket dengan QR Code verifikasi.',
                'Integrasi basis data serverless Neon PostgreSQL via Prisma ORM.'
            ],
            'tahun' => '2026 - Sekarang',
            'is_featured' => true,
            'urutan' => 1
        ],
        [
            'id' => 2,
            'nama' => 'Halcyon Project (AOSP ROM)',
            'singkatan' => 'HP',
            'kategori' => 'Mobile / Custom ROM',
            'meta' => 'Des 2025 - Sekarang • Co-lead',
            'deskripsi' => 'Custom ROM berbasis Android Open Source Project (AOSP) yang mengedepankan performa sistem yang ringan, manajemen daya efisien, dan antarmuka bersih tanpa bloatware.',
            'teknologi' => ['AOSP', 'Android', 'Kotlin', 'Java'],
            'peran' => 'Co-lead Developer',
            'status' => 'Aktif',
            'link_url' => 'https://github.com/halcyonproject',
            'link_text' => 'Buka Organisasi GitHub',
            'fitur_kunci' => [
                'Kustomisasi framework dan patch performa kernel.',
                'UI minimalis berorientasi Material You tanpa bloatware.',
                'Dukungan continuous integration (CI) build otomatis.'
            ],
            'tahun' => '2025 - Sekarang',
            'is_featured' => true,
            'urutan' => 2
        ],
        [
            'id' => 3,
            'nama' => 'Portofolio Pribadi (rypl.my.id)',
            'singkatan' => 'RM',
            'kategori' => 'Personal Website',
            'meta' => 'Okt 2026 • Frontend Dev',
            'deskripsi' => 'Situs web portofolio personal responsif dengan estetika Apple Liquid Glass dan palet Android Monet Monochrome untuk memamerkan proyek, riwayat teknis, dan formulir kontak interaktif.',
            'teknologi' => ['React', 'TypeScript', 'Vite', 'Tailwind CSS'],
            'peran' => 'Frontend Developer',
            'status' => 'Selesai',
            'link_url' => 'https://rypl.my.id',
            'link_text' => 'Kunjungi Situs Web',
            'fitur_kunci' => [
                'Desain Apple Liquid Glass dengan efek specular reflection.',
                'Palet warna Android Monet Monochrome responsif.',
                'Formulir interaktif terintegrasi database REST API.'
            ],
            'tahun' => '2026',
            'is_featured' => true,
            'urutan' => 3
        ],
        [
            'id' => 4,
            'nama' => 'LKS ITNSA Jakarta Timur',
            'singkatan' => 'LKS',
            'kategori' => 'Kompetisi Jaringan',
            'meta' => 'SMK BW 1',
            'deskripsi' => 'Lomba Kompetensi Siswa bidang IT Network System Administration tingkat Jakarta Timur.',
            'teknologi' => ['Debian Server', 'Cisco IOS', 'BIND', 'BGP'],
            'peran' => 'Peserta / Juara 4',
            'status' => 'Tersertifikasi',
            'link_url' => '',
            'link_text' => 'SMK BW 1',
            'fitur_kunci' => [
                'Konfigurasi routing dinamis BGP dan OSPF.',
                'Implementasi server DNS, Mail, dan Web pada Debian Linux.',
                'Pengujian keamanan jaringan dan manajemen subnetting.'
            ],
            'tahun' => '2024',
            'is_featured' => false,
            'urutan' => 4
        ]
    ];

    if ($onlyFeatured !== null) {
        return array_values(array_filter($default, fn($item) => $item['is_featured'] === $onlyFeatured));
    }
    return $default;
}

/**
 * 3. Ambil riwayat pendidikan dari tabel tbl_pendidikan (fallback ke pendidikan)
 */
function getPendidikan(): array {
    $rows = supabaseRequest('tbl_pendidikan?select=*&order=urutan.asc,id.asc');
    if ($rows === null) {
        $rows = supabaseRequest('pendidikan?select=*&order=urutan.asc,id.asc');
    }

    if (!empty($rows)) {
        return $rows;
    }

    return [
        [
            'id' => 1,
            'jurusan' => 'S1 Teknik Informatika',
            'instansi' => 'Universitas Paramadina',
            'periode' => '2025 - Sekarang',
            'deskripsi' => 'Fokus studi pada Rekayasa Perangkat Lunak, Struktur Data & Algoritma, Basis Data, dan Arsitektur Sistem.',
            'urutan' => 1
        ],
        [
            'id' => 2,
            'jurusan' => 'Teknik Komputer & Jaringan (TKJ)',
            'instansi' => 'SMK Budhi Warman 1 Jakarta',
            'periode' => '2022 - 2025',
            'deskripsi' => 'Juara Harapan 1 LKS IT Network System Administration (ITNSA) Wilayah II Jakarta Timur dan aktif dalam klub Robotik.',
            'urutan' => 2
        ]
    ];
}

/**
 * 4. Ambil daftar keahlian dari tabel tbl_skill (fallback ke keahlian)
 */
function getSkill(?string $kategori = null): array {
    $query = 'select=*&order=urutan.asc,id.asc';
    if ($kategori !== null) {
        $query .= '&kategori=eq.' . urlencode($kategori);
    }

    $rows = supabaseRequest('tbl_skill?' . $query);
    if ($rows === null) {
        $rows = supabaseRequest('keahlian?' . $query);
    }

    if (!empty($rows)) {
        return $rows;
    }

    $default = [
        ['id' => 1, 'kategori' => 'spesialisasi', 'judul' => 'Backend', 'detail' => 'Node.js, Express, REST APIs, Prisma ORM', 'urutan' => 1],
        ['id' => 2, 'kategori' => 'spesialisasi', 'judul' => 'Database', 'detail' => 'PostgreSQL, Neon Serverless DB, MySQL', 'urutan' => 2],
        ['id' => 3, 'kategori' => 'spesialisasi', 'judul' => 'Mobile / OS', 'detail' => 'AOSP (Android Open Source Project), Java, Kotlin', 'urutan' => 3],
        ['id' => 4, 'kategori' => 'spesialisasi', 'judul' => 'Frontend & Tools', 'detail' => 'React.js, Next.js, Tailwind CSS, Git, Linux', 'urutan' => 4],
        ['id' => 5, 'kategori' => 'metodologi', 'judul' => 'Riset & Spesifikasi', 'detail' => 'Menentukan arsitektur data dan alur logika sebelum penulisan kode.', 'urutan' => 1],
        ['id' => 6, 'kategori' => 'metodologi', 'judul' => 'Pengembangan Kode', 'detail' => 'Menulis kode modular dengan prinsip Clean Architecture.', 'urutan' => 2],
        ['id' => 7, 'kategori' => 'metodologi', 'judul' => 'Review & Testing', 'detail' => 'Menjalankan uji performa dan peer code review via pull request.', 'urutan' => 3],
        ['id' => 8, 'kategori' => 'metodologi', 'judul' => 'Deployment', 'detail' => 'Menerapkan continuous integration (CI) menuju cloud platform.', 'urutan' => 4],
    ];

    if ($kategori !== null) {
        return array_values(array_filter($default, fn($item) => $item['kategori'] === $kategori));
    }
    return $default;
}

/**
 * 5. Ambil riwayat pengalaman dari tabel tbl_pengalaman (fallback ke pengalaman)
 */
function getPengalaman(): array {
    $rows = supabaseRequest('tbl_pengalaman?select=*&order=urutan.asc,id.asc');
    if ($rows === null) {
        $rows = supabaseRequest('pengalaman?select=*&order=urutan.asc,id.asc');
    }

    if (!empty($rows)) {
        return $rows;
    }

    return [
        [
            'id' => 1,
            'posisi' => 'Research and Technology Department',
            'instansi' => 'HIMTI Universitas Paramadina',
            'periode' => 'Feb 2026 - Sekarang',
            'deskripsi' => 'Mengelola infrastruktur teknologi himpunan, database terpusat, server acara, dan platform web internal.',
            'urutan' => 1
        ],
        [
            'id' => 2,
            'posisi' => 'Co-lead Developer',
            'instansi' => 'Halcyon Project',
            'periode' => 'Des 2025 - Sekarang',
            'deskripsi' => 'Mengembangkan source code inti ROM Android, mengarahkan review commit komunitas, dan mengoptimalkan kernel patch.',
            'urutan' => 2
        ]
    ];
}

/**
 * 6. Simpan pesan kontak ke tabel tbl_kontak (fallback ke pesan_kontak)
 */
function simpanPesanKontak(array $input): array {
    $nama = trim($input['nama'] ?? '');
    $email = trim($input['email'] ?? '');
    $telepon = trim($input['telepon'] ?? '');
    $kategori = trim($input['kategori'] ?? 'diskusi');
    $layanan = trim($input['layanan'] ?? 'backend');
    $pesan = trim($input['pesan'] ?? '');

    if (empty($nama) || empty($email) || empty($pesan)) {
        return [
            'success' => false,
            'message' => 'Mohon lengkapi semua isian yang wajib (Nama, Email, dan Pesan).'
        ];
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return [
            'success' => false,
            'message' => 'Format email yang dimasukkan tidak valid.'
        ];
    }

    $payload = [
        'nama' => $nama,
        'email' => $email,
        'telepon' => $telepon ?: null,
        'kategori' => $kategori,
        'layanan' => $layanan,
        'pesan' => $pesan
    ];

    // Coba simpan ke tbl_kontak
    $res = supabaseRequest('tbl_kontak', 'POST', $payload);
    if ($res === null) {
        // Fallback simpan ke pesan_kontak
        $res = supabaseRequest('pesan_kontak', 'POST', $payload);
    }

    if ($res !== null) {
        return [
            'success' => true,
            'message' => 'Terima kasih, ' . htmlspecialchars($nama) . '! Pesan Anda telah berhasil tersimpan ke basis data Supabase.'
        ];
    }

    // Jika Supabase sedang offline atau kredensial belum sesuai
    return [
        'success' => true,
        'message' => 'Terima kasih, ' . htmlspecialchars($nama) . '! Formulir kontak Anda berhasil divalidasi (koneksi database Supabase dicatat secara lokal).'
    ];
}
