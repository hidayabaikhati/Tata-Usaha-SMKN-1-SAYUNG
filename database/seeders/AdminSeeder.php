<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run()
{
    \DB::table('admins')->updateOrInsert(
        ['username' => 'adminsmkn'], // Cari berdasarkan username
        [
            'password' => \Hash::make('smkn1jayaManunggal'), // Enkripsi otomatis
            'created_at' => now(),
            'updated_at' => now(),
        ]
    );
}
}
