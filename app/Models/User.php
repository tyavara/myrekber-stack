<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'balance',
        'avatar',
        'google2fa_secret',
        'google2fa_enabled_at',
        'recovery_codes',
        'security_pin', 
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'google2fa_secret',
        'recovery_codes',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'google2fa_enabled_at' => 'datetime',
            'recovery_codes' => 'array',
        ];
    }

    public function hasTwoFactorEnabled()
    {
        return !is_null($this->google2fa_secret) && !is_null($this->google2fa_enabled_at);
    }

    // --- TAMBAHKAN KODE INI DI BAGIAN BAWAH ---
    
    /**
     * Cek apakah email sudah diverifikasi.
     * Kita override agar Admin otomatis dianggap sudah verifikasi.
     */
    public function hasVerifiedEmail()
    {
        // 1. Jika Role adalah Admin, BYPASS verifikasi (return true)
        if ($this->role === 'admin') {
            return true;
        }

        // 2. Untuk User biasa, jalankan pengecekan normal (cek tanggal di database)
        return ! is_null($this->email_verified_at);
    }
}