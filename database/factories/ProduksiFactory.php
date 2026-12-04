<?php

namespace Database\Factories;

use App\Models\Produk;
use App\Models\Produksi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Produksi>
 */
class ProduksiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kode_produksi' => '#' . fake()->unique()->numerify('######'),

            'tanggal_produksi' => $this->faker->dateTimeBetween('-7 days', 'now')->format('Y-m-d'),            
            'jumlah_produksi' => fake()->numberBetween(10, 100),
            'shift' => fake()->randomElement([
                'Pagi',
                'Siang',
                'Malam',
                ]),
            'status' => fake()->randomElement([
                'Selesai',
                'Dalam Proses',
                'Tertunda',
                ]),
            'catatan_produksi' => fake()->randomElement([
                'Produksi berjalan normal',
                'Terdapat keterlambatan produksi',
                'Mesin sedang dalam perawatan (maintenance)',
                ]),
            'kode_produk' => Produk::inRandomOrder()->value('kode_produk'),
            
        ];
    }
}
