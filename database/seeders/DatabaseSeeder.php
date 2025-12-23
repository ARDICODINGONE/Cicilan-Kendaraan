<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@cicilan.com',
            'password' => bcrypt('password123'),
            'hak_akses' => 'admin',
        ]);

        // Create Petugas Users
        User::create([
            'name' => 'Petugas 1',
            'email' => 'petugas1@cicilan.com',
            'password' => bcrypt('password123'),
            'hak_akses' => 'petugas',
        ]);
    }
}
