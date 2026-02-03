<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalPenggajian extends Model
{
    use HasFactory;

    protected $table = 'jadwal_penggajian';

    protected $fillable = [
        'tanggal_potong_gaji',
        'tanggal_pembayaran_gaji',
        'catatan',
    ];

    // Nonaktifkan timestamps jika Anda hanya ingin menyimpan konfigurasi statis
    // public $timestamps = false;
}
