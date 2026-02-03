<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pinjaman extends Model
{
    use HasFactory;

    protected $table = 'pinjaman';

    protected $fillable = [
        'user_id',
        'tanggal_pinjam',
        'jumlah_pinjaman',
        'jumlah_cicilan_per_bulan',
        'sisa_pinjaman',
        'keterangan',
        'status',
    ];

    /**
     * Relasi ke model User (karyawan yang mengajukan pinjaman).
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
