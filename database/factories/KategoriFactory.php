<?php

namespace Database\Factories;

use App\Models\Kategori;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kategori>
 */
class KategoriFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => fake()->unique()->word(),
            'tipe' => fake()->randomElement(['pemasukan', 'pengeluaran']),
            'warna' => fake()->randomElement(['#10B981', '#0EA5E9', '#F59E0B', '#8B5CF6', '#F43F5E']),
        ];
    }
}
