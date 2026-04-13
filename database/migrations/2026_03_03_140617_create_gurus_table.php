<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void {

        Schema::create('gurus', function (Blueprint $table) {

            $table->id();

            $table->string('nama')->index();
            $table->string('nuptk',20)->nullable()->index();
            $table->char('jk',1)->nullable();

            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();

            $table->string('nip',25)->nullable()->index();

            $table->string('status_kepegawaian')->nullable();
            $table->string('jenis_ptk')->default('Guru');

            $table->string('agama')->nullable();

            $table->string('alamat_jalan')->nullable();
            $table->string('rt',5)->nullable();
            $table->string('rw',5)->nullable();
            $table->string('nama_dusun')->nullable();
            $table->string('desa_kelurahan')->nullable();
            $table->string('kecamatan')->nullable();
            $table->string('kode_pos',10)->nullable();

            $table->string('telepon')->nullable();
            $table->string('hp')->nullable();
            $table->string('email')->nullable();

            $table->string('tugas_tambahan')->nullable();

            $table->string('sk_cpns')->nullable();
            $table->date('tanggal_cpns')->nullable();

            $table->string('sk_pengangkatan')->nullable();
            $table->date('tmt_pengangkatan')->nullable();

            $table->string('lembaga_pengangkatan')->nullable();

            $table->string('pangkat_golongan')->nullable();
            $table->string('sumber_gaji')->nullable();

            $table->date('tmt_pns')->nullable();

            $table->string('nama_ibu_kandung')->nullable();

            $table->string('status_perkawinan')->nullable();
            $table->string('nama_suami_istri')->nullable();
            $table->string('nip_suami_istri')->nullable();
            $table->string('pekerjaan_suami_istri')->nullable();

            $table->string('lisensi_kepsek')->default('Tidak');
            $table->string('diklat_kepengawasan')->default('Tidak');
            $table->string('keahlian_braille')->default('Tidak');
            $table->string('keahlian_bahasa_isyarat')->default('Tidak');

            $table->string('npwp',25)->nullable();
            $table->string('nama_wajib_pajak')->nullable();

            $table->string('kewarganegaraan')->default('ID');

            $table->string('bank')->nullable();
            $table->string('nomor_rekening')->nullable();
            $table->string('rekening_atas_nama')->nullable();

            $table->string('nik')->nullable()->index();
            $table->string('no_kk')->nullable();

            $table->string('karpeg')->nullable();
            $table->string('karis_karsu')->nullable();

            $table->string('lintang')->nullable();
            $table->string('bujur')->nullable();

            $table->string('nuks')->nullable();

            // 🔔 PENANDA DATA DUPLIKAT
            $table->boolean('is_duplicate')->default(false)->index();

            $table->timestamps();
        });

    }

    public function down(): void {
        Schema::dropIfExists('gurus');
    }

};