<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TunjanganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        DB::table('tunjangans')->insert([
            [
                'nama_tunjangan' => 'Tunjangan Transportasi',
                'tipe_tunjangan' => 'Tetap',
                'besar_tunjangan' => 200000,
                'deskripsi' => 'Tunjangan bulanan untuk biaya transportasi karyawan.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_tunjangan' => 'Tunjangan Makan',
                'tipe_tunjangan' => 'Tetap',
                'besar_tunjangan' => 100000,
                'deskripsi' => 'Tunjangan bulanan untuk biaya makan karyawan.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_tunjangan' => 'Tunjangan Jabatan',
                'tipe_tunjangan' => 'Variabel',
                'besar_tunjangan' => 300000,
                'deskripsi' => 'Tunjangan yang diberikan berdasarkan jabatan karyawan.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}