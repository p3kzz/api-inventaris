<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'kode_produk' => 'PRD001',
                'nama_produk' => 'Pulpen',
                'kategori' => 'ATK',
                'harga' => 3000,
                'stok' => 100,
                'deskripsi' => 'Pulpen hitam standar'
            ],
            [
                'kode_produk' => 'PRD002',
                'nama_produk' => 'Pensil',
                'kategori' => 'ATK',
                'harga' => 2000,
                'stok' => 150,
                'deskripsi' => 'Pensil kayu HB'
            ],
            [
                'kode_produk' => 'PRD003',
                'nama_produk' => 'Buku Tulis',
                'kategori' => 'ATK',
                'harga' => 5000,
                'stok' => 80,
                'deskripsi' => 'Buku tulis 38 lembar'
            ],
            [
                'kode_produk' => 'PRD004',
                'nama_produk' => 'Penghapus',
                'kategori' => 'ATK',
                'harga' => 1500,
                'stok' => 200,
                'deskripsi' => 'Penghapus karet putih'
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
