<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KaryawanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        DB::table('karyawans')->insert([
            [
                'nip' => 'NIP-001-2024',
                'nama' => 'Nayla Tsabitah',
                'jenis_kelamin' => 'Perempuan',
                'tempat_lahir' => 'Pekanbaru',
                'tanggal_lahir' => '1995-05-15',
                'jenis_karyawan_id' => 1,
                'gaji_pokok_bulanan' => 4500000,
                'terhitung_mulai_dinas' => '2022-01-10',
                'masa_berlaku_str' => '2026-01-10',
                'masa_berlaku_sip' => '2026-01-10',
                'foto' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}