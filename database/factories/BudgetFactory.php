<?php

namespace Database\Factories;

use App\Models\Budget;
use App\Models\Kategori;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Budget>
 */
class BudgetFactory extends Factory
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
            'bulan' => now()->month,
            'tahun' => now()->year,
            'jumlah' => fake()->numberBetween(500, 2000) * 1000,
        ];
    }
}
