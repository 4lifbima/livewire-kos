<?php

namespace Database\Factories;

use App\Models\Kontrak;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kontrak>
 */
class KontrakFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'penghuni_id' => \App\Models\Penghuni::factory(),
            'kamar_id' => \App\Models\Kamar::factory(),
            'tanggal_mulai' => $this->faker->date(),
            'tanggal_selesai' => $this->faker->dateTimeBetween('now', '+1 year')->format('Y-m-d'),
            'harga_sepakatan' => $this->faker->numberBetween(500000, 2000000),
            'deposit' => $this->faker->numberBetween(100000, 500000),
            'status' => $this->faker->randomElement(['aktif', 'expired', 'perpanjangan']),
            'catatan' => $this->faker->sentence(),
        ];
    }
}
