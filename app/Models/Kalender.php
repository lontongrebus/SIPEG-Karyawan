<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kalender extends Model
{
    use HasFactory;

    protected $table = 'kalender';

    protected $fillable = [
        'tanggal',
        'nama_event',
        'tipe',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];
}
