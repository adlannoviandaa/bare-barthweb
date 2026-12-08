<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Membuat Akun ADMIN
        User::create([
            'name' => 'Admin BARE BARTH',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'), // Password: password123
            'role' => 'admin',
        ]);

        // 2. Membuat Akun USER BIASA
        User::create([
            'name' => 'Budi Pelanggan',
            'email' => 'user@gmail.com',
            'password' => Hash::make('password123'), // Password: password123
            'role' => 'user',
        ]);
    }
}
