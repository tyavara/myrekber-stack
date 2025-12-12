<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // Pastikan Model User diimpor
use Illuminate\Support\Facades\Hash; // PENTING: Hash harus diimpor

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // PENTING: Gunakan create() untuk membuat akun Admin
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@gmail.com', // Email Login Default
            'password' => Hash::make('password'), // Password Default: 'password'
            'role' => 'admin', // Role harus 'admin'
            'balance' => 0,
        ]);
        
        // --- TAMBAHKAN AKUN USER BIASA DI SINI ---
        // Karena tidak ada UserSeeder terpisah, buat user biasa di seeder ini atau langsung di DatabaseSeeder.
        User::create([
            'name' => 'Pembeli Demo',
            'email' => 'buyer@mail.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'balance' => 5000000,
        ]);
    }
}