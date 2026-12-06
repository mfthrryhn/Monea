<?php

namespace Database\Factories;

use App\Models\Kategori;
use App\Models\Transaksi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaksi>
 */
class TransaksiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kategori_id' => Kategori::factory(),
            'tipe' => 'pengeluaran',
            'jumlah' => fake()->numberBetween(10, 1000) * 1000,
            'keterangan' => fake()->sentence(3),
            'tanggal' => fake()->dateTimeBetween('-6 months', 'now'),
        ];
    }
}
