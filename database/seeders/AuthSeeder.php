<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // Penting untuk mengenkripsi password
use App\Models\User; // Pastikan Anda mengimpor model User
use Illuminate\Support\Str;

class AuthSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus data lama jika ingin seeder selalu bersih (opsional)
        // User::truncate(); // Gunakan ini jika Anda ingin menghapus semua data user yang ada sebelum seeding

        // Administrator Utama
        // 1. Super Administrator (Hak Akses Tertinggi)
        User::create([
            'name' => 'Super Administrator',
            'email' => 'superadmin@example.com',
            'email_verified_at' => now(),
            'role' => 'super_admin', // Digunakan untuk hak akses penuh
            'password' => Hash::make('password'),
            'remember_token' => Str::random(10),
        ]);

        // 2. Administrator Biasa (Manajer Sistem, CRUD)
        User::create([
            'name' => 'Admin Sistem',
            'email' => 'admin@example.com',
            'email_verified_at' => now(),
            'role' => 'admin', // Digunakan untuk hak akses CRUD normal
            'password' => Hash::make('password'),
            'remember_token' => Str::random(10),
        ]);


    }
}