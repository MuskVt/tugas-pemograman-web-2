<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         // untuk membuat isi produk yang akan di cetak di factory
        Produk::factory()->createMany([
            [
                // baris 1
                'id_produk' => 'P001',
                'nama_produk' => 'Air mineral',
                'kategori' => 'Minuman',
                'harga' => 5000,
            ],

            [   
                // baris 2
                'id_produk' => 'P002',
                'nama_produk' => 'Mi instan',
                'kategori' => 'Makanan',
                'harga' => 3500,
            ],

            [
                // baris 3
                'id_produk' => 'P003',
                'nama_produk' => 'Sabun mandi',
                'kategori' => 'Perawatan tubuh',
                'harga' => 8000,
            ],

            [
                // baris 4
                'id_produk' => 'P004',
                'nama_produk' => 'Minyak goreng',
                'kategori' => 'Bahan pokok',
                'harga' => 18000,
            ],

            [
                // baris 5
                'id_produk' => 'P005',
                'nama_produk' => 'Susu kemasan',
                'kategori' => 'Minuman',
                'harga' => 7000,
            ],
        ]);
    }
}
