<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // Wajib diubah agar bisa login
use Illuminate\Notifications\Notifiable;

class Guru extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'gurus';

    protected $fillable = [
        'nama', 'nuptk', 'jk', 'tempat_lahir', 'tanggal_lahir', 'nip',
        'status_kepegawaian', 'jenis_ptk', 'agama', 'alamat_jalan', 'rt', 'rw',
        'nama_dusun', 'desa_kelurahan', 'kecamatan', 'kode_pos', 'telepon', 'hp',
        'email', 'tugas_tambahan', 'sk_cpns', 'tanggal_cpns', 'sk_pengangkatan',
        'tmt_pengangkatan', 'lembaga_pengangkatan', 'pangkat_golongan', 'sumber_gaji',
        'tmt_pns', 'nama_ibu_kandung', 'status_perkawinan', 'nama_suami_istri',
        'nip_suami_istri', 'pekerjaan_suami_istri', 'lisensi_kepsek', 'diklat_kepengawasan',
        'keahlian_braille', 'keahlian_bahasa_isyarat', 'npwp', 'nama_wajib_pajak',
        'kewarganegaraan', 'bank', 'nomor_rekening', 'rekening_atas_nama', 'nik',
        'no_kk', 'karpeg', 'karis_karsu', 'lintang', 'bujur', 'nuks',
        
        // KOLOM PENTING UNTUK NOTIFIKASI DUPLIKAT
        'is_duplicate',
        'is_new_duplicate' 
    ];

    protected $casts = [
        'tanggal_lahir'    => 'date',
        'tanggal_cpns'     => 'date',
        'tmt_pengangkatan' => 'date',
        'tmt_pns'          => 'date',
        'is_duplicate'     => 'boolean',
        'is_new_duplicate' => 'boolean'
    ];

    /**
     * Karena Anda menggunakan login manual (loginUsingId), 
     * Laravel mungkin mencari kolom password jika menggunakan helper auth()->user().
     * Jika tabel Anda tidak punya kolom password, kita bypass dengan string kosong.
     */
    public function getAuthPassword()
    {
        return null; 
    }
}