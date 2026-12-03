<?php

namespace Database\Factories;

use App\Models\ContactMessage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContactMessage>
 */
class ContactMessageFactory extends Factory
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
            'email' => fake()->safeEmail(),
            'telepon' => fake()->phoneNumber(),
            'kategori' => fake()->randomElement(['proyek', 'karir', 'diskusi']),
            'layanan' => fake()->randomElement(['backend', 'database', 'aosp', 'web', 'lainnya']),
            'pesan' => fake()->paragraph(),
            'is_read' => false,
        ];
    }
}
