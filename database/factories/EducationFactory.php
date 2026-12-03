<?php

namespace Database\Factories;

use App\Models\Education;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Education>
 */
class EducationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'jurusan' => 'Teknik Informatika',
            'instansi' => fake()->company(),
            'periode' => '2025 - Sekarang',
            'deskripsi' => fake()->sentence(),
            'urutan' => fake()->numberBetween(1, 5),
        ];
    }
}
