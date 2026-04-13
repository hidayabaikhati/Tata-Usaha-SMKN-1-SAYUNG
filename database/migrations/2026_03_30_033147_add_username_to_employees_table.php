<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            // Menambahkan kolom username setelah kolom nama
            // nullable() digunakan agar data yang sudah ada tidak error saat migrasi
            $table->string('username')->unique()->after('nama')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            // Menghapus kolom jika migration di-rollback
            $table->dropColumn('username');
        });
    }
};