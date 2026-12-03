<?php

namespace Database\Factories;

use App\Models\Profile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Profile>
 */
class ProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => fake()->name(),
            'tagline' => 'Software Engineer • Backend Developer',
            'bio_ringkas' => fake()->paragraph(),
            'bio_lengkap' => [fake()->paragraph(), fake()->paragraph()],
            'status_kerja' => 'Terbuka untuk peluang kolaborasi.',
            'domisili' => 'Jakarta, ID',
            'email' => fake()->safeEmail(),
            'github_url' => 'https://github.com/'.fake()->userName(),
            'linkedin_url' => 'https://linkedin.com/in/'.fake()->userName(),
            'website_url' => fake()->url(),
            'badges' => ['# Backend Developer', '# Laravel'],
            'avatar' => 'avatar.png',
        ];
    }
}
