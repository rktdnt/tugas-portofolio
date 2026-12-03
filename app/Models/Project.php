<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    protected $table = 'tbl_portofolio';

    protected $fillable = [
        'nama',
        'singkatan',
        'kategori',
        'meta',
        'deskripsi',
        'teknologi',
        'peran',
        'status',
        'link_url',
        'link_text',
        'fitur_kunci',
        'tahun',
        'is_featured',
        'urutan',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'teknologi' => 'array',
            'fitur_kunci' => 'array',
            'is_featured' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('urutan')->orderBy('id');
    }

    public function isActiveStatus(): bool
    {
        $status = strtolower($this->status ?? '');

        return $status === 'aktif' || str_contains($status, 'prod');
    }
}
