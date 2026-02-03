<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bonus extends Model
{
    use HasFactory;

    // Pastikan nama tabel di database adalah 'bonuses' atau 'bonus'
    // Jika nama tabel Anda di database adalah 'bonuses' (plural), baris ini tidak perlu.
    // Jika nama tabel Anda di database adalah 'bonus' (singular), maka:
    protected $table = 'bonuses'; // Sesuaikan ini jika nama tabel Anda memang 'bonuses'

    protected $fillable = [
        'nama_bonus',      // Field baru
        'nominal_bonus',   // Field baru
        'desk',            // Field baru (sebelumnya 'keterangan')
    ];

    // Hapus relasi 'karyawan()' karena 'karyawan_id' tidak ada di tabel bonuses ini.
    // Jika Anda punya relasi 'gaji()' yang merujuk balik ke sini, itu masih bisa dipertahankan
    // public function gaji()
    // {
    //     return $this->hasMany(Gaji::class);
    // }
}