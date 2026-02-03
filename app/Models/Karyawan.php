<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nip',
        'nama',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'gaji_pokok_bulanan',
        'terhitung_mulai_dinas',
        'masa_berlaku_str',
        'masa_berlaku_sip',
        'jenis_karyawan_id',
        'foto',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function gaji()
    {
        return $this->hasMany(Gaji::class);
    }
    public function jenisKaryawan()
    {
        return $this->belongsTo(JenisKaryawan::class);
    }
}