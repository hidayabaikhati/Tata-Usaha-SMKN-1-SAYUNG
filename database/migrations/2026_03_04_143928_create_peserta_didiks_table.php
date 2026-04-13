<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peserta_didiks', function (Blueprint $table) {

            $table->id();

            // DATA SISWA
            $table->string('nama');
            $table->string('nipd')->nullable();
            $table->string('jk',1)->nullable();
            $table->string('nisn')->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('nik')->nullable();
            $table->string('agama')->nullable();

            // ALAMAT
            $table->text('alamat')->nullable();
            $table->string('rt')->nullable();
            $table->string('rw')->nullable();
            $table->string('dusun')->nullable();
            $table->string('kelurahan')->nullable();
            $table->string('kecamatan')->nullable();
            $table->string('kode_pos')->nullable();

            // DATA TAMBAHAN
            $table->string('jenis_tinggal')->nullable();
            $table->string('alat_transportasi')->nullable();
            $table->string('telepon')->nullable();
            $table->string('hp')->nullable();
            $table->string('email')->nullable();
            $table->string('skhun')->nullable();

            // KPS
            $table->string('penerima_kps')->nullable();
            $table->string('no_kps')->nullable();

            // ======================
            // DATA AYAH
            // ======================
            $table->string('nama_ayah')->nullable();
            $table->string('tahun_lahir_ayah')->nullable();
            $table->string('pendidikan_ayah')->nullable();
            $table->string('pekerjaan_ayah')->nullable();
            $table->string('penghasilan_ayah')->nullable();
            $table->string('nik_ayah')->nullable();

            // ======================
            // DATA IBU
            // ======================
            $table->string('nama_ibu')->nullable();
            $table->string('tahun_lahir_ibu')->nullable();
            $table->string('pendidikan_ibu')->nullable();
            $table->string('pekerjaan_ibu')->nullable();
            $table->string('penghasilan_ibu')->nullable();
            $table->string('nik_ibu')->nullable();

            // ======================
            // DATA WALI
            // ======================
            $table->string('nama_wali')->nullable();
            $table->string('tahun_lahir_wali')->nullable();
            $table->string('pendidikan_wali')->nullable();
            $table->string('pekerjaan_wali')->nullable();
            $table->string('penghasilan_wali')->nullable();
            $table->string('nik_wali')->nullable();

            // DATA SEKOLAH
            $table->string('rombel_saat_ini')->nullable();
            $table->string('no_peserta_un')->nullable();
            $table->string('no_seri_ijazah')->nullable();

            // KIP
            $table->string('penerima_kip')->nullable();
            $table->string('nomor_kip')->nullable();
            $table->string('nama_di_kip')->nullable();
            $table->string('nomor_kks')->nullable();

            // AKTA
            $table->string('no_registrasi_akta_lahir')->nullable();

            // BANK
            $table->string('bank')->nullable();
            $table->string('nomor_rekening_bank')->nullable();
            $table->string('rekening_atas_nama')->nullable();

            // PIP
            $table->string('layak_pip')->nullable();
            $table->text('alasan_layak_pip')->nullable();

            // TAMBAHAN
            $table->string('kebutuhan_khusus')->nullable();
            $table->string('sekolah_asal')->nullable();
            $table->string('anak_ke')->nullable();

            // KOORDINAT
            $table->string('lintang')->nullable();
            $table->string('bujur')->nullable();

            // KK
            $table->string('no_kk')->nullable();

            // FISIK
            $table->string('berat_badan')->nullable();
            $table->string('tinggi_badan')->nullable();
            $table->string('lingkar_kepala')->nullable();

            // SAUDARA
            $table->string('jumlah_saudara_kandung')->nullable();

            // JARAK
            $table->string('jarak_rumah_ke_sekolah')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peserta_didiks');
    }
};