<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\AdminSeeder; // PENTING: Import AdminSeeder

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class, // Memastikan Admin dibuat pertama
            // Tambahkan seeder lain di sini jika ada (misal TransactionSeeder)
        ]);
    }
}
