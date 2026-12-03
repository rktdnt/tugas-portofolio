<?php

namespace Database\Seeders;

use App\Models\ContactMessage;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PortfolioSeeder extends Seeder
{
    /**
     * Seed the portfolio tables with the initial dataset.
     */
    public function run(): void
    {
        Profile::query()->updateOrCreate(
            ['id' => 1],
            [
                'nama' => 'Raya Mahardika Ibrahim',
                'tagline' => 'Software Engineer • Backend Developer • AOSP Enthusiast',
                'bio_ringkas' => 'Mahasiswa Teknik Informatika di Universitas Paramadina yang berdedikasi membangun arsitektur backend yang andal, scalable, sistem operasi Android murni (AOSP), serta ekosistem aplikasi web modern yang mengutamakan performa tinggi dan kepuasan pengguna.',
                'bio_lengkap' => [
                    'Halo! Saya Raya Mahardika Ibrahim, seorang pengembang perangkat lunak yang berfokus pada pengembangan backend, arsitektur data terdistribusi, serta kustomisasi sistem operasi berbasis Android Open Source Project (AOSP).',
                    'Saya memiliki pengalaman aktif di lingkungan himpunan mahasiswa (HIMTI Universitas Paramadina) dalam divisi riset dan teknologi, sekaligus memegang peran sebagai Co-lead Developer di Halcyon Project yang mengelola codebase sistem operasi Android terbuka bagi komunitas.',
                    'Prinsip utama saya dalam berkarya adalah mengutamakan struktur kode yang rapi, efisiensi konsumsi memori dan daya, serta skalabilitas sistem yang teruji.',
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
                    '# Next.js & PostgreSQL',
                ],
                'avatar' => 'avatar.png',
            ]
        );

        $projects = [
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
                    'Integrasi basis data serverless Neon PostgreSQL via Prisma ORM.',
                ],
                'tahun' => '2026 - Sekarang',
                'is_featured' => true,
                'urutan' => 1,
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
                    'Dukungan continuous integration (CI) build otomatis.',
                ],
                'tahun' => '2025 - Sekarang',
                'is_featured' => true,
                'urutan' => 2,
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
                    'Formulir interaktif terintegrasi database REST API.',
                ],
                'tahun' => '2026',
                'is_featured' => true,
                'urutan' => 3,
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
                    'Pengujian keamanan jaringan dan manajemen subnetting.',
                ],
                'tahun' => '2024',
                'is_featured' => false,
                'urutan' => 4,
            ],
        ];

        foreach ($projects as $project) {
            Project::query()->updateOrCreate(['id' => $project['id']], $project);
        }

        $educations = [
            [
                'id' => 1,
                'jurusan' => 'S1 Teknik Informatika',
                'instansi' => 'Universitas Paramadina',
                'periode' => '2025 - Sekarang',
                'deskripsi' => 'Fokus studi pada Rekayasa Perangkat Lunak, Struktur Data & Algoritma, Basis Data, dan Arsitektur Sistem.',
                'urutan' => 1,
            ],
            [
                'id' => 2,
                'jurusan' => 'Teknik Komputer & Jaringan (TKJ)',
                'instansi' => 'SMK Budhi Warman 1 Jakarta',
                'periode' => '2022 - 2025',
                'deskripsi' => 'Juara Harapan 1 LKS IT Network System Administration (ITNSA) Wilayah II Jakarta Timur dan aktif dalam klub Robotik.',
                'urutan' => 2,
            ],
        ];

        foreach ($educations as $education) {
            Education::query()->updateOrCreate(['id' => $education['id']], $education);
        }

        $skills = [
            ['id' => 1, 'kategori' => 'spesialisasi', 'judul' => 'Backend', 'detail' => 'Node.js, Express, REST APIs, Prisma ORM', 'urutan' => 1],
            ['id' => 2, 'kategori' => 'spesialisasi', 'judul' => 'Database', 'detail' => 'PostgreSQL, Neon Serverless DB, MySQL', 'urutan' => 2],
            ['id' => 3, 'kategori' => 'spesialisasi', 'judul' => 'Mobile / OS', 'detail' => 'AOSP (Android Open Source Project), Java, Kotlin', 'urutan' => 3],
            ['id' => 4, 'kategori' => 'spesialisasi', 'judul' => 'Frontend & Tools', 'detail' => 'React.js, Next.js, Tailwind CSS, Git, Linux', 'urutan' => 4],
            ['id' => 5, 'kategori' => 'metodologi', 'judul' => 'Riset & Spesifikasi', 'detail' => 'Menentukan arsitektur data dan alur logika sebelum penulisan kode.', 'urutan' => 1],
            ['id' => 6, 'kategori' => 'metodologi', 'judul' => 'Pengembangan Kode', 'detail' => 'Menulis kode modular dengan prinsip Clean Architecture.', 'urutan' => 2],
            ['id' => 7, 'kategori' => 'metodologi', 'judul' => 'Review & Testing', 'detail' => 'Menjalankan uji performa dan peer code review via pull request.', 'urutan' => 3],
            ['id' => 8, 'kategori' => 'metodologi', 'judul' => 'Deployment', 'detail' => 'Menerapkan continuous integration (CI) menuju cloud platform.', 'urutan' => 4],
        ];

        foreach ($skills as $skill) {
            Skill::query()->updateOrCreate(['id' => $skill['id']], $skill);
        }

        $experiences = [
            [
                'id' => 1,
                'posisi' => 'Research and Technology Department',
                'instansi' => 'HIMTI Universitas Paramadina',
                'periode' => 'Feb 2026 - Sekarang',
                'deskripsi' => 'Mengelola infrastruktur teknologi himpunan, database terpusat, server acara, dan platform web internal.',
                'urutan' => 1,
            ],
            [
                'id' => 2,
                'posisi' => 'Co-lead Developer',
                'instansi' => 'Halcyon Project',
                'periode' => 'Des 2025 - Sekarang',
                'deskripsi' => 'Mengembangkan source code inti ROM Android, mengarahkan review commit komunitas, dan mengoptimalkan kernel patch.',
                'urutan' => 2,
            ],
        ];

        foreach ($experiences as $experience) {
            Experience::query()->updateOrCreate(['id' => $experience['id']], $experience);
        }

        User::query()->updateOrCreate(
            ['email' => 'admin@rypl.my.id'],
            [
                'name' => 'Raya Mahardika Ibrahim',
                'password' => Hash::make('password123'),
            ]
        );

        $messages = [
            [
                'id' => 1,
                'nama' => 'Budi Santoso',
                'email' => 'budi.santoso@example.com',
                'telepon' => '+62 812-3456-7890',
                'kategori' => 'proyek',
                'layanan' => 'backend',
                'pesan' => 'Halo Raya, kami membutuhkan backend developer untuk membangun REST API sistem manajemen event kampus.',
                'is_read' => false,
            ],
            [
                'id' => 2,
                'nama' => 'Rina Wijaya',
                'email' => 'rina.wijaya@example.com',
                'telepon' => null,
                'kategori' => 'diskusi',
                'layanan' => 'aosp',
                'pesan' => 'Menarik sekali proyek Halcyon Project AOSP-nya. Boleh diskusi terkait optimasi kernel dan CI build?',
                'is_read' => true,
            ],
        ];

        foreach ($messages as $message) {
            ContactMessage::query()->updateOrCreate(['id' => $message['id']], $message);
        }
    }
}
