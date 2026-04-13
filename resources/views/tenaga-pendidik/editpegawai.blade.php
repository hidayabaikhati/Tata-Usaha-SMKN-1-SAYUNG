@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow border-0 rounded-4">
        <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 fw-bold"><i class="bi bi-person-lines-fill me-2"></i> {{ $title ?? 'Edit Data Pegawai' }}</h5>
            <a href="{{ url()->previous() }}" class="btn btn-light btn-sm fw-bold rounded-pill px-3 shadow-sm">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="card-body p-4 border-top border-warning border-4">
            @php
                // Menentukan rute update berdasarkan jenis pegawai
                $updateRoute = $isGuru ? 'guru.update' : 'tenaga-kependidikan.update';
            @endphp

            <form action="{{ route($updateRoute, $item->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- ==================== 1. BIODATA DASAR ==================== --}}
                <h5 class="text-primary fw-bold border-bottom pb-2 mb-3 mt-2"><i class="bi bi-person-badge me-2"></i>1. Biodata Dasar</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="{{ old('nama', $item->nama) }}" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold">Jenis Kelamin</label>
                        <select name="jk" class="form-select" required>
                            <option value="L" {{ old('jk', $item->jk) == 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                            <option value="P" {{ old('jk', $item->jk) == 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $item->tempat_lahir) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $item->tanggal_lahir) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold">NIK</label>
                        <input type="text" name="nik" class="form-control" value="{{ old('nik', $item->nik) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">No KK</label>
                        <input type="text" name="no_kk" class="form-control" value="{{ old('no_kk', $item->no_kk) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Agama</label>
                        <input type="text" name="agama" class="form-control" value="{{ old('agama', $item->agama) }}">
                    </div>
                    
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Kewarganegaraan</label>
                        <input type="text" name="kewarganegaraan" class="form-control" value="{{ old('kewarganegaraan', $item->kewarganegaraan) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Nama Ibu Kandung</label>
                        <input type="text" name="nama_ibu_kandung" class="form-control" value="{{ old('nama_ibu_kandung', $item->nama_ibu_kandung) }}">
                    </div>
                </div>

                {{-- ==================== 2. KONTAK & ALAMAT ==================== --}}
                <h5 class="text-primary fw-bold border-bottom pb-2 mb-3 mt-4"><i class="bi bi-geo-alt-fill me-2"></i>2. Kontak & Alamat</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-8">
                        <label class="form-label fw-bold">Alamat Jalan</label>
                        <input type="text" name="alamat_jalan" class="form-control" value="{{ old('alamat_jalan', $item->alamat_jalan) }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold">RT</label>
                        <input type="text" name="rt" class="form-control" value="{{ old('rt', $item->rt) }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold">RW</label>
                        <input type="text" name="rw" class="form-control" value="{{ old('rw', $item->rw) }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold">Nama Dusun</label>
                        <input type="text" name="nama_dusun" class="form-control" value="{{ old('nama_dusun', $item->nama_dusun) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Desa/Kelurahan</label>
                        <input type="text" name="desa_kelurahan" class="form-control" value="{{ old('desa_kelurahan', $item->desa_kelurahan) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Kecamatan</label>
                        <input type="text" name="kecamatan" class="form-control" value="{{ old('kecamatan', $item->kecamatan) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Kode Pos</label>
                        <input type="text" name="kode_pos" class="form-control" value="{{ old('kode_pos', $item->kode_pos) }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold">Telepon</label>
                        <input type="text" name="telepon" class="form-control" value="{{ old('telepon', $item->telepon) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">No HP</label>
                        <input type="text" name="hp" class="form-control" value="{{ old('hp', $item->hp) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $item->email) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Lintang</label>
                        <input type="text" name="lintang" class="form-control" value="{{ old('lintang', $item->lintang) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Bujur</label>
                        <input type="text" name="bujur" class="form-control" value="{{ old('bujur', $item->bujur) }}">
                    </div>
                </div>

                {{-- ==================== 3. IDENTITAS KEPEGAWAIAN ==================== --}}
                <h5 class="text-primary fw-bold border-bottom pb-2 mb-3 mt-4"><i class="bi bi-briefcase-fill me-2"></i>3. Kepegawaian</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">NIP</label>
                        <input type="text" name="nip" class="form-control" value="{{ old('nip', $item->nip) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">NUPTK</label>
                        <input type="text" name="nuptk" class="form-control" value="{{ old('nuptk', $item->nuptk) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Status Kepegawaian</label>
                        <input type="text" name="status_kepegawaian" class="form-control" value="{{ old('status_kepegawaian', $item->status_kepegawaian) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold">Jenis PTK</label>
                        <input type="text" name="jenis_ptk" class="form-control" value="{{ old('jenis_ptk', $item->jenis_ptk) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Pangkat Golongan</label>
                        <input type="text" name="pangkat_golongan" class="form-control" value="{{ old('pangkat_golongan', $item->pangkat_golongan) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Sumber Gaji</label>
                        <input type="text" name="sumber_gaji" class="form-control" value="{{ old('sumber_gaji', $item->sumber_gaji) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold">Karpeg</label>
                        <input type="text" name="karpeg" class="form-control" value="{{ old('karpeg', $item->karpeg) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Karis/Karsu</label>
                        <input type="text" name="karis_karsu" class="form-control" value="{{ old('karis_karsu', $item->karis_karsu) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">NUKS</label>
                        <input type="text" name="nuks" class="form-control" value="{{ old('nuks', $item->nuks) }}">
                    </div>
                </div>

                {{-- ==================== 4. RIWAYAT SK & PENGANGKATAN ==================== --}}
                <h5 class="text-primary fw-bold border-bottom pb-2 mb-3 mt-4"><i class="bi bi-file-earmark-text-fill me-2"></i>4. Riwayat SK & Pengangkatan</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-12">
                        <label class="form-label fw-bold">Tugas Tambahan</label>
                        <input type="text" name="tugas_tambahan" class="form-control" value="{{ old('tugas_tambahan', $item->tugas_tambahan) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold">SK CPNS</label>
                        <input type="text" name="sk_cpns" class="form-control" value="{{ old('sk_cpns', $item->sk_cpns) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Tanggal CPNS</label>
                        <input type="date" name="tanggal_cpns" class="form-control" value="{{ old('tanggal_cpns', $item->tanggal_cpns) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">TMT PNS</label>
                        <input type="date" name="tmt_pns" class="form-control" value="{{ old('tmt_pns', $item->tmt_pns) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold">SK Pengangkatan</label>
                        <input type="text" name="sk_pengangkatan" class="form-control" value="{{ old('sk_pengangkatan', $item->sk_pengangkatan) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">TMT Pengangkatan</label>
                        <input type="date" name="tmt_pengangkatan" class="form-control" value="{{ old('tmt_pengangkatan', $item->tmt_pengangkatan) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Lembaga Pengangkatan</label>
                        <input type="text" name="lembaga_pengangkatan" class="form-control" value="{{ old('lembaga_pengangkatan', $item->lembaga_pengangkatan) }}">
                    </div>
                </div>

                {{-- ==================== 5. DATA KELUARGA ==================== --}}
                <h5 class="text-primary fw-bold border-bottom pb-2 mb-3 mt-4"><i class="bi bi-people-fill me-2"></i>5. Data Keluarga</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Status Perkawinan</label>
                        <input type="text" name="status_perkawinan" class="form-control" value="{{ old('status_perkawinan', $item->status_perkawinan) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Nama Suami/Istri</label>
                        <input type="text" name="nama_suami_istri" class="form-control" value="{{ old('nama_suami_istri', $item->nama_suami_istri) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">NIP Suami/Istri</label>
                        <input type="text" name="nip_suami_istri" class="form-control" value="{{ old('nip_suami_istri', $item->nip_suami_istri) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Pekerjaan Suami/Istri</label>
                        <input type="text" name="pekerjaan_suami_istri" class="form-control" value="{{ old('pekerjaan_suami_istri', $item->pekerjaan_suami_istri) }}">
                    </div>
                </div>

                {{-- ==================== 6. KEAHLIAN & LISENSI ==================== --}}
                <h5 class="text-primary fw-bold border-bottom pb-2 mb-3 mt-4"><i class="bi bi-award-fill me-2"></i>6. Keahlian & Lisensi</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Lisensi Kepsek</label>
                        <select name="lisensi_kepsek" class="form-select">
                            <option value="Tidak" {{ old('lisensi_kepsek', $item->lisensi_kepsek) == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                            <option value="Ya" {{ old('lisensi_kepsek', $item->lisensi_kepsek) == 'Ya' ? 'selected' : '' }}>Ya</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Diklat Kepengawasan</label>
                        <select name="diklat_kepengawasan" class="form-select">
                            <option value="Tidak" {{ old('diklat_kepengawasan', $item->diklat_kepengawasan) == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                            <option value="Ya" {{ old('diklat_kepengawasan', $item->diklat_kepengawasan) == 'Ya' ? 'selected' : '' }}>Ya</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Keahlian Braille</label>
                        <select name="keahlian_braille" class="form-select">
                            <option value="Tidak" {{ old('keahlian_braille', $item->keahlian_braille) == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                            <option value="Ya" {{ old('keahlian_braille', $item->keahlian_braille) == 'Ya' ? 'selected' : '' }}>Ya</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Bahasa Isyarat</label>
                        <select name="keahlian_bahasa_isyarat" class="form-select">
                            <option value="Tidak" {{ old('keahlian_bahasa_isyarat', $item->keahlian_bahasa_isyarat) == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                            <option value="Ya" {{ old('keahlian_bahasa_isyarat', $item->keahlian_bahasa_isyarat) == 'Ya' ? 'selected' : '' }}>Ya</option>
                        </select>
                    </div>
                </div>

                {{-- ==================== 7. KEUANGAN & PAJAK ==================== --}}
                <h5 class="text-primary fw-bold border-bottom pb-2 mb-3 mt-4"><i class="bi bi-wallet-fill me-2"></i>7. Rekening Bank & Pajak</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Nama Bank</label>
                        <input type="text" name="bank" class="form-control" value="{{ old('bank', $item->bank) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Nomor Rekening Bank</label>
                        <input type="text" name="nomor_rekening" class="form-control" value="{{ old('nomor_rekening', $item->nomor_rekening) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Rekening Atas Nama</label>
                        <input type="text" name="rekening_atas_nama" class="form-control" value="{{ old('rekening_atas_nama', $item->rekening_atas_nama) }}">
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-bold">NPWP</label>
                        <input type="text" name="npwp" class="form-control" value="{{ old('npwp', $item->npwp) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nama Wajib Pajak</label>
                        <input type="text" name="nama_wajib_pajak" class="form-control" value="{{ old('nama_wajib_pajak', $item->nama_wajib_pajak) }}">
                    </div>
                </div>

                {{-- ==================== TOMBOL AKSI ==================== --}}
                <hr class="mt-5 mb-4 border-2">
                <div class="d-flex justify-content-end gap-3">
                    <a href="{{ url()->previous() }}" class="btn btn-secondary rounded-pill px-4 fw-bold shadow-sm">Batal</a>
                    <button type="submit" class="btn btn-success rounded-pill px-5 fw-bold shadow-sm">
                        <i class="bi bi-save me-1"></i> Simpan Pembaruan
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection