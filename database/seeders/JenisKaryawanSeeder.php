<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\JenisKaryawan;
use Illuminate\Support\Facades\DB;

class JenisKaryawanSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('jenis_karyawans')->insert([
            [
                'nama_jenis' => 'Karyawan Tetap',
                'lama_kerja' => 365,
                'potongan_absen_harian' => 100000,
                'potongan_target_per_jam' => 50000,
                'uang_lembur_harian' => 150000,
                'waktu_kerja_harian' => 8,
                'deskripsi' => 'Karyawan tetap dengan kontrak tahunan dan fasilitas penuh',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_jenis' => 'Karyawan Kontrak',
                'lama_kerja' => 180,
                'potongan_absen_harian' => 75000,
                'potongan_target_per_jam' => 30000,
                'uang_lembur_harian' => 100000,
                'waktu_kerja_harian' => 8,
                'deskripsi' => 'Karyawan kontrak dengan perjanjian kerja tertentu',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_jenis' => 'Karyawan Harian',
                'lama_kerja' => 30,
                'potongan_absen_harian' => 50000,
                'potongan_target_per_jam' => 20000,
                'uang_lembur_harian' => 50000,
                'waktu_kerja_harian' => 6,
                'deskripsi' => 'Karyawan harian dengan upah berdasarkan kehadiran',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

    }
}
