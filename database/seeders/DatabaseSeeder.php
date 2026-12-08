<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ReviewSeeder::class,
            // Jika Anda punya ProductSeeder, tambahkan juga di sini
            // ProductSeeder::class,
        ]);
    }
}
