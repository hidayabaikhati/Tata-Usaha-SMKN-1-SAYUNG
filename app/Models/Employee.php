<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Employee extends Authenticatable
{
    use Notifiable;

    // 1. NAMA TABEL HARUS BENAR SESUAI DATABASE
    protected $table = 'pegawailogins';

    // 2. KOLOM YANG ADA DI TABEL ANDA
    protected $fillable = [
        'nama',
        'username',
        'password'
    ];

    // 3. SEMBUNYIKAN PASSWORD SAAT DATA DIAMBIL (Keamanan)
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // 4. BERITAHU LARAVEL BAHWA LOGIN MEMAKAI 'username' (Bukan email)
    public function getAuthIdentifierName()
    {
        return 'username';
    }
}