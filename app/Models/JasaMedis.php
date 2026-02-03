<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JasaMedis extends Model
{
    use HasFactory;

    protected $table = 'jasa_medis';

    // Kolom yang dapat diisi secara massal
    protected $fillable = [
        'nama_jasa_medis',
        'total_jasa_medis',
        'deskripsi',
    ];

    /**
     * Definisikan relasi: Satu Jasa Medis dimiliki oleh satu Karyawan.
     */
}