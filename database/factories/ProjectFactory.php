<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => fake()->words(3, true),
            'singkatan' => strtoupper(fake()->lexify('???')),
            'kategori' => 'Web Application',
            'meta' => '2026 • Fullstack',
            'deskripsi' => fake()->paragraph(),
            'teknologi' => ['Laravel', 'Tailwind CSS', 'PostgreSQL'],
            'peran' => 'Lead Developer',
            'status' => 'Aktif',
            'link_url' => fake()->url(),
            'link_text' => 'Lihat Repo →',
            'fitur_kunci' => [fake()->sentence(), fake()->sentence()],
            'tahun' => '2026',
            'is_featured' => true,
            'urutan' => fake()->numberBetween(1, 10),
        ];
    }
}
