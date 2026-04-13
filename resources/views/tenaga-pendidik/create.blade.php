@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<style>
    .form-label { font-weight: 600; color: #495057; font-size: 0.85rem; margin-bottom: 0.3rem; }
    .form-control, .form-select { border-radius: 8px; border: 1px solid #ced4da; font-size: 0.95rem; padding: 0.5rem 0.75rem; }
    .section-title { background-color: #f8f9fa; border-left: 4px solid #0d6efd; padding: 10px 15px; border-radius: 4px; font-size: 1rem; }
</style>

<div class="container-fluid py-4">
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 fw-bold"><i class="bi bi-person-plus-fill me-2"></i> Tambah Data Pegawai</h5>
            
            @php
                $indexRoute = Request::is('*guru*') ? 'guru.index' : 'tenaga-kependidikan.index';
                $storeRoute = Request::is('*guru*') ? 'guru.store' : 'tenaga-kependidikan.store';
            @endphp
            
            <a href="{{ route($indexRoute) }}" class="btn btn-light rounded-pill btn-sm fw-bold px-3 text-dark shadow-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card-body p-4 p-md-5">
            <form action="{{ route($storeRoute) }}" method="POST">
                @csrf

                {{-- SEKSI 1: DATA PRIBADI --}}
                <h6 class="text-primary fw-bold mb-4 section-title"><i class="bi bi-person-badge me-2"></i>A. Data Pribadi & Kependudukan</h6>
                <div class="row g-3 mb-5">
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select name="jk" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            <option value="L">Laki-Laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Agama</label>
                        <input type="text" name="agama" class="form-control" placeholder="Islam/Kristen/dll">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">NIK</label>
                        <input type="number" name="nik" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">No. Kartu Keluarga (KK)</label>
                        <input type="number" name="no_kk" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Kewarganegaraan</label>
                        <input type="text" name="kewarganegaraan" class="form-control" value="Indonesia">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Nama Ibu Kandung</label>
                        <input type="text" name="nama_ibu_kandung" class="form-control">
                    </div>
                </div>

                {{-- SEKSI 2: KONTAK & DOMISILI --}}
                <h6 class="text-primary fw-bold mb-4 section-title"><i class="bi bi-geo-alt me-2"></i>B. Kontak & Domisili</h6>
                <div class="row g-3 mb-5">
                    <div class="col-md-8">
                        <label class="form-label">Alamat Jalan</label>
                        <input type="text" name="alamat_jalan" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">RT</label>
                        <input type="text" name="rt" class="form-control" value="0">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">RW</label>
                        <input type="text" name="rw" class="form-control" value="0">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Nama Dusun</label>
                        <input type="text" name="nama_dusun" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Desa / Kelurahan</label>
                        <input type="text" name="desa_kelurahan" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Kecamatan</label>
                        <input type="text" name="kecamatan" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Kode Pos</label>
                        <input type="text" name="kode_pos" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Telepon Rumah</label>
                        <input type="text" name="telepon" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">No. HP</label>
                        <input type="text" name="hp" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Lintang (Latitude)</label>
                        <input type="text" name="lintang" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Bujur (Longitude)</label>
                        <input type="text" name="bujur" class="form-control">
                    </div>
                </div>

                {{-- SEKSI 3: DATA KEPEGAWAIAN --}}
                <h6 class="text-primary fw-bold mb-4 section-title"><i class="bi bi-briefcase me-2"></i>C. Data Kepegawaian</h6>
                <div class="row g-3 mb-5">
                    <div class="col-md-4">
                        <label class="form-label">NIP</label>
                        <input type="text" name="nip" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">NUPTK</label>
                        <input type="text" name="nuptk" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Status Kepegawaian</label>
                        <input type="text" name="status_kepegawaian" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Jenis PTK</label>
                        <input type="text" name="jenis_ptk" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Lembaga Pengangkatan</label>
                        <input type="text" name="lembaga_pengangkatan" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Pangkat Golongan</label>
                        <input type="text" name="pangkat_golongan" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Sumber Gaji</label>
                        <input type="text" name="sumber_gaji" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tugas Tambahan</label>
                        <input type="text" name="tugas_tambahan" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">SK CPNS</label>
                        <input type="text" name="sk_cpns" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal CPNS</label>
                        <input type="date" name="tanggal_cpns" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">SK Pengangkatan</label>
                        <input type="text" name="sk_pengangkatan" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">TMT Pengangkatan</label>
                        <input type="date" name="tmt_pengangkatan" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">TMT PNS</label>
                        <input type="date" name="tmt_pns" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Karpeg</label>
                        <input type="text" name="karpeg" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Karis/Karsu</label>
                        <input type="text" name="karis_karsu" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">NUKS/Nuks</label>
                        <input type="text" name="nuks" class="form-control">
                    </div>
                </div>

                {{-- SEKSI 4: KELUARGA & BANK --}}
                <h6 class="text-primary fw-bold mb-4 section-title"><i class="bi bi-people me-2"></i>D. Keluarga, Bank & Pajak</h6>
                <div class="row g-3 mb-5">
                    <div class="col-md-3">
                        <label class="form-label">Status Perkawinan</label>
                        <input type="text" name="status_perkawinan" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Nama Suami/Istri</label>
                        <input type="text" name="nama_suami_istri" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">NIP Suami/Istri</label>
                        <input type="text" name="nip_suami_istri" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Pekerjaan Suami/Istri</label>
                        <input type="text" name="pekerjaan_suami_istri" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">NPWP</label>
                        <input type="text" name="npwp" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama Wajib Pajak</label>
                        <input type="text" name="nama_wajib_pajak" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Nama Bank</label>
                        <input type="text" name="bank" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Nomor Rekening</label>
                        <input type="text" name="nomor_rekening" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Rekening Atas Nama</label>
                        <input type="text" name="rekening_atas_nama" class="form-control">
                    </div>
                </div>

                {{-- SEKSI 5: KOMPETENSI --}}
                <h6 class="text-primary fw-bold mb-4 section-title"><i class="bi bi-award me-2"></i>E. Kompetensi Khusus</h6>
                <div class="row g-3 mb-5">
                    <div class="col-md-3">
                        <label class="form-label">Lisensi Kepala Sekolah</label>
                        <select name="lisensi_kepsek" class="form-select">
                            <option value="Tidak">Tidak</option>
                            <option value="Ya">Ya</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Diklat Kepengawasan</label>
                        <select name="diklat_kepengawasan" class="form-select">
                            <option value="Tidak">Tidak</option>
                            <option value="Ya">Ya</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Keahlian Braille</label>
                        <select name="keahlian_braille" class="form-select">
                            <option value="Tidak">Tidak</option>
                            <option value="Ya">Ya</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Keahlian Bahasa Isyarat</label>
                        <select name="keahlian_bahasa_isyarat" class="form-select">
                            <option value="Tidak">Tidak</option>
                            <option value="Ya">Ya</option>
                        </select>
                    </div>
                </div>

                <hr class="mb-4">
                <div class="d-flex justify-content-start gap-3">
                    <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                        <i class="bi bi-save me-2"></i> Simpan Data
                    </button>
                    <button type="reset" class="btn btn-outline-secondary rounded-pill px-4 fw-bold">Reset Form</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection