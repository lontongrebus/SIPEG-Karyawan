<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tunjangan extends Model
{
    use HasFactory;

    protected $table = 'tunjangans'; // Pastikan nama tabel di database adalah 'tunjangan'
    // Jika nama tabelnya 'allowances', maka ini tidak perlu.

    protected $fillable = [
        'nama_tunjangan',
        'deskripsi',
        'besar_tunjangan',
        'tipe_tunjangan',
        'is_active',
    ];

    /**
     * Get the gaji entries that are associated with this Tunjangan.
     */
    public function gaji()
    {
        return $this->hasMany(Gaji::class);
    }
}