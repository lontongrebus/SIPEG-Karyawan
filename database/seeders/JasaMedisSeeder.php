<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JasaMedisSeeder extends Seeder
{
    /**
     * Jalankan seeder database.
     * @return void
     */
    public function run(): void
    {
        DB::table('jasa_medis')->insert([
            [
                'nama_jasa_medis' => 'JM Dokter Spesialis Bedah',
                'total_jasa_medis' => 8500000.00,
                'deskripsi' => 'Tarif jasa medis per bulan untuk Dokter Spesialis Bedah.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_jasa_medis' => 'JM Dokter Umum',
                'total_jasa_medis' => 4500000.00,
                'deskripsi' => 'Tarif jasa medis per bulan untuk Dokter Umum.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_jasa_medis' => 'JM Perawat Senior',
                'total_jasa_medis' => 1500000.00,
                'deskripsi' => 'Tarif jasa medis per bulan untuk Perawat Senior.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_jasa_medis' => 'JM Staf Administrasi Klinis',
                'total_jasa_medis' => 500000.00,
                'deskripsi' => 'Tarif jasa medis per bulan untuk Staf Administrasi yang terlibat langsung.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Masukkan data ke tabel 'jasa_medis'
    }
}