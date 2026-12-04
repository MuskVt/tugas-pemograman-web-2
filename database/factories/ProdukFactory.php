<?php

namespace Database\Factories;

use App\Models\Produk;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Produk>
 */
class ProdukFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kode_produk' => fake()->unique()->numerify('P###'),
            'nama_produk' => fake()->word(),
            'kategori' => fake()->word(),
            'harga' => fake()->numberBetween(3000, 20000),
        ];
    }
}
