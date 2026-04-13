<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            TenagaPendidikSeeder::class,
        ]);
        $this->call([
            GuruSeeder::class,
        ]);
         $this->call([
            PesertaDidikSeeder::class,
        ]);
    }
}