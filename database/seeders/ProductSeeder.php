<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'DEEP CANOPY', 'price' => 1200000,
            'description' => 'Mineral density meets structured wood.',
            'category' => 'woody', 'theme' => 'teal', 'number' => '001', 'stock' => 10, 'gender' => 'men'
        ]);

        Product::create([
            'name' => 'AMBER BARK', 'price' => 1350000,
            'description' => 'Warm amber notes dissolve into clarity.',
            'category' => 'amber', 'theme' => 'amber', 'number' => '002', 'stock' => 5, 'gender' => 'women'
        ]);

        Product::create([
            'name' => 'OBSIDIAN ROOT', 'price' => 1500000,
            'description' => 'Deep mineral darkness meets green luminosity.',
            'category' => 'woody', 'theme' => 'obsidian', 'number' => '003', 'stock' => 0, 'gender' => 'unisex'
        ]);

        // Tambahkan 10 produk lainnya di sini (salin dari pesan sebelumnya)
    }
}
