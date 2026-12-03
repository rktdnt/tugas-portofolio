<?php

namespace App\Models;

use Database\Factories\ProfileFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    /** @use HasFactory<ProfileFactory> */
    use HasFactory;

    protected $table = 'tbl_data_pribadi';

    protected $fillable = [
        'nama',
        'tagline',
        'bio_ringkas',
        'bio_lengkap',
        'status_kerja',
        'domisili',
        'email',
        'github_url',
        'linkedin_url',
        'website_url',
        'badges',
        'avatar',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'bio_lengkap' => 'array',
            'badges' => 'array',
        ];
    }

    /**
     * Retrieve the primary profile record or a sensible default instance.
     */
    public static function current(): self
    {
        return self::query()->first() ?? new self([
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
                '# Laravel & PostgreSQL',
            ],
            'avatar' => 'avatar.png',
        ]);
    }
}
