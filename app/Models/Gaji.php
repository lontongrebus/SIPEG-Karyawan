<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gaji extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'karyawan_id',
        'periode_gaji',
        'tanggal_pembayaran',
        'gaji_pokok',
        'tunjangan_id',
        'jasa_medis_id',
        'total_gaji',
    ];

    /**
     * Get the karyawan that owns the Gaji.
     */
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'karyawan_id', 'id');
    }

    /**
     * Get the tunjangan associated with the Gaji.
     */
    public function tunjangan()
    {
        return $this->belongsTo(Tunjangan::class, 'tunjangan_id', 'id');
    }

    public function tunjangans()
    {
        return $this->belongsToMany(Tunjangan::class, 'gaji_tunjangan', 'gaji_id', 'tunjangan_id')
            ->withTimestamps();
    }

    /**
     * Get the jasa_medis associated with the Gaji.
     */
    public function jasaMedis()
    {
        return $this->belongsTo(JasaMedis::class, 'jasa_medis_id', 'id');
    }
}