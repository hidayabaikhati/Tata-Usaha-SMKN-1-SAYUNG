<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // Wajib diubah agar bisa login
use Illuminate\Notifications\Notifiable;

class TenagaPendidik extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'tenaga_pendidiks';
    
    /**
     * Menggunakan guarded kosong berarti semua kolom diizinkan untuk mass-assignment.
     * Pastikan ini sesuai dengan kebutuhan keamanan Anda.
     */
    protected $guarded = []; 

    /**
     * Cast attributes ke tipe data yang sesuai.
     */
    protected $casts = [
        'tanggal_lahir'    => 'date',
        'tanggal_cpns'     => 'date',
        'tmt_pengangkatan' => 'date',
        'tmt_pns'          => 'date',
        'is_duplicate'     => 'boolean',
        'is_new_duplicate' => 'boolean'
    ];

    /**
     * Karena login pegawai menggunakan 5 digit NUPTK sebagai password (bukan bcrypt),
     * kita override fungsi ini agar Laravel tidak mencari kolom 'password' standar.
     */
    public function getAuthPassword()
    {
        // Mengembalikan null karena kita menggunakan metode loginUsingId() 
        // di AuthController dengan verifikasi manual NUPTK.
        return null;
    }
}