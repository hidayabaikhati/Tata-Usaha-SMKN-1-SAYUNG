<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // Wajib untuk fitur Login

class Pegawailogin extends Authenticatable
{
    use HasFactory;

    // Menentukan nama tabel secara spesifik
    protected $table = 'pegawailogins'; 

    // Mengizinkan semua kolom diisi kecuali ID
    protected $guarded = ['id'];

    // Menyembunyikan password saat data diambil (demi keamanan)
    protected $hidden = [
        'password',
    ];
}