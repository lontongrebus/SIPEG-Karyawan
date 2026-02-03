<?php

namespace App\Models;

use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash; // Pastikan ini tetap ada

class User extends Authenticatable implements CanResetPassword
{
    use HasFactory, Notifiable;

    // Konstanta Role, sesuai dengan yang kita definisikan sebelumnya
    const ROLE_SUPER_ADMIN = 'super_admin';
    const ROLE_ADMIN = 'admin';
    const ROLE_PIMPINAN = 'pimpinan';
    const ROLE_USER = 'karyawan';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'foto',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // =======================================================
    // PERBAIKAN: RELASI KE MODEL KARYAWAN (ASUMSI user_id di tabel karyawans)
    // =======================================================
    public function karyawan()
    {
        // Asumsi: tabel karyawans memiliki foreign key 'user_id'
        return $this->hasOne(Karyawan::class, 'user_id', 'id');
    }

    // Method helper yang sudah ada tetap

    public function isSuperAdmin()
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }
    public function isAdmin()
    {
        return $this->role === self::ROLE_ADMIN;
    }
    public function isPimpinan()
    {
        return $this->role === self::ROLE_PIMPINAN;
    }
    public function isKaryawan()
    {
        return $this->role === self::ROLE_USER;
    }
}
