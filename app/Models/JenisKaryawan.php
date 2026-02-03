<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisKaryawan extends Model
{
    use HasFactory;
    protected $fillable = [
        'nama_jenis',
        'lama_kerja',
        'potongan_absen_harian',
        'potongan_target_per_jam',
        'uang_lembur_harian',
        'waktu_kerja_harian',
        'deskripsi',
        'is_active',
    ];
    public function karyawans(): HasMany
    {
        return $this->hasMany(Karyawan::class);
    }
}
