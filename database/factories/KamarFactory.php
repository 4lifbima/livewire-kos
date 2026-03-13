<?php

namespace Database\Factories;

use App\Models\Kamar;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kamar>
 */
class KamarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nomor_kamar' => $this->faker->unique()->bothify('K-###'),
            'tipe' => $this->faker->randomElement(['Standar', 'VIP', 'Keluarga']),
            'harga_per_bulan' => $this->faker->numberBetween(500000, 2000000),
            'status' => $this->faker->randomElement(['tersedia', 'terisi', 'perbaikan']),
            'fasilitas' => $this->faker->sentence(),
            'kapasitas' => $this->faker->numberBetween(1, 2),
            'deskripsi' => $this->faker->paragraph(),
        ];
    }
}
