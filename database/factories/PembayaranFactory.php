<?php

namespace Database\Factories;

use App\Models\Pembayaran;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pembayaran>
 */
class PembayaranFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $jumlah = $this->faker->numberBetween(500000, 2000000);
        return [
            'no_invoice' => $this->faker->unique()->numerify('INV-#####'),
            'kontrak_id' => \App\Models\Kontrak::factory(),
            'penghuni_id' => function (array $attributes) {
                return \App\Models\Kontrak::find($attributes['kontrak_id'])->penghuni_id;
            },
            'kamar_id' => function (array $attributes) {
                return \App\Models\Kontrak::find($attributes['kontrak_id'])->kamar_id;
            },
            'bulan' => $this->faker->numberBetween(1, 12),
            'tahun' => 2026,
            'jumlah_bayar' => $jumlah,
            'denda' => 0,
            'total_bayar' => $jumlah,
            'tanggal_bayar' => $this->faker->date(),
            'tanggal_jatuh_tempo' => $this->faker->date(),
            'status' => $this->faker->randomElement(['lunas', 'belum_lunas']),
            'metode_pembayaran' => $this->faker->randomElement(['tunai', 'transfer']),
            'keterangan' => $this->faker->sentence(),
        ];
    }
}
