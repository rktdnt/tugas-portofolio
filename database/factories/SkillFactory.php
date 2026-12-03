<?php

namespace Database\Factories;

use App\Models\Skill;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Skill>
 */
class SkillFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kategori' => fake()->randomElement(['spesialisasi', 'metodologi']),
            'judul' => fake()->word(),
            'detail' => fake()->sentence(),
            'urutan' => fake()->numberBetween(1, 10),
        ];
    }
}
