<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BonusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        DB::table('bonuses')->insert([
            [
                'nama_bonus' => 'Bonus Akhir Tahun',
                'nominal_bonus' => 2500000,
                'desk' => 'Bonus tahunan yang diberikan di akhir tahun.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_bonus' => 'Bonus Kinerja Kuartal',
                'nominal_bonus' => 1000000,
                'desk' => 'Bonus yang diberikan setiap kuartal berdasarkan performa individu.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_bonus' => 'Bonus Penjualan',
                'nominal_bonus' => 1500000,
                'desk' => 'Bonus yang diberikan untuk tim penjualan jika target tercapai.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}