<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terkait dengan model ini.
     * * @var string
     */
    protected $table = 'notifikasis';

    /**
     * Atribut yang dapat diisi secara massal (Mass Assignable).
     * Ini penting agar fungsi Notifikasi::create() di Controller tidak error.
     *
     * @var array
     */
    protected $fillable = [
        'judul',
        'pesan',
        'is_read',
    ];

    /**
     * Casting atribut is_read menjadi boolean secara otomatis.
     *
     * @var array
     */
    protected $casts = [
        'is_read' => 'boolean',
    ];
}