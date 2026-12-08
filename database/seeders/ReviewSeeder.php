<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Review;
use App\Models\User;
use App\Models\Product;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat user dummy
        $user1 = User::firstOrCreate(['email' => 'budi@gmail.com'], ['name' => 'Budi Santoso', 'password' => bcrypt('password'), 'role' => 'user']);
        $user2 = User::firstOrCreate(['email' => 'siti@gmail.com'], ['name' => 'Siti Aminah', 'password' => bcrypt('password'), 'role' => 'user']);
        $user3 = User::firstOrCreate(['email' => 'andi@gmail.com'], ['name' => 'Andi Pratama', 'password' => bcrypt('password'), 'role' => 'user']);

        // 2. Ambil semua produk
        $products = Product::all();

        // 3. Berikan ulasan ke SETIAP produk
        foreach ($products as $product) {
            Review::create([
                'user_id' => $user1->id,
                'product_id' => $product->id,
                'rating' => rand(4, 5),
                'comment' => 'Wanginya luar biasa! Sangat tahan lama dan elegan. Cocok untuk acara formal maupun santai.',
                'image' => null
            ]);

            Review::create([
                'user_id' => $user2->id,
                'product_id' => $product->id,
                'rating' => 5,
                'comment' => 'Best seller! Aromanya bikin nagih. Botolnya juga mewah, cocok untuk koleksi. Sudah repeat order 2 kali.',
                'image' => null
            ]);

            Review::create([
                'user_id' => $user3->id,
                'product_id' => $product->id,
                'rating' => 4,
                'comment' => 'Awalnya ragu, tapi ternyata aromanya sangat berkelas. Recommended untuk pria maupun wanita.',
                'image' => null
            ]);
        }
    }
}
