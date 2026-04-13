<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah ke tabel gurus
        Schema::table('gurus', function (Blueprint $table) {
            if (!Schema::hasColumn('gurus', 'is_new_duplicate')) {
                $table->boolean('is_new_duplicate')->default(false)->after('nama');
            }
        });

        // Tambah ke tabel tenaga_pendidiks
        Schema::table('tenaga_pendidiks', function (Blueprint $table) {
            if (!Schema::hasColumn('tenaga_pendidiks', 'is_new_duplicate')) {
                $table->boolean('is_new_duplicate')->default(false)->after('nama');
            }
        });
    }

    public function down(): void
    {
        Schema::table('gurus', function (Blueprint $table) {
            $table->dropColumn('is_new_duplicate');
        });
        Schema::table('tenaga_pendidiks', function (Blueprint $table) {
            $table->dropColumn('is_new_duplicate');
        });
    }
};