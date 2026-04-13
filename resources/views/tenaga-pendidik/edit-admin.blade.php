@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<style>
    .card { border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); margin-bottom: 1.5rem; }
    .card-header { font-size: 0.9rem; letter-spacing: 1px; text-transform: uppercase; font-weight: bold; }
    .form-label { font-size: 0.85rem; font-weight: 600; color: #495057; margin-bottom: 0.3rem; }
    .form-control, .form-select { font-size: 0.9rem; padding: 0.5rem 0.75rem; border-radius: 6px; }
    .form-control:focus, .form-select:focus { box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15); }
    .section-title { font-size: 1.25rem; font-weight: 700; color: #333; margin-bottom: 1rem; }
</style>

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-danger mb-0"><i class="bi bi-person-gear me-2"></i> Edit Data (Mode Admin)</h3>
            <span class="text-muted small">Mengedit seluruh data lengkap milik: <b>{{ $item->nama }}</b></span>
        </div>
        <div>
            <a href="{{ Request::is('guru*') ? route('guru.show', $item->id) : route('tenaga-kependidikan.show', $item->id) }}" class="btn btn-light btn-sm rounded-pill px-3 border shadow-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger rounded-3 shadow-sm">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ $isGuru ? route('guru.update', $item->id) : route('tenaga-kependidikan.update', $item->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            {{-- KIRI --}}
            <div class="col-lg-6">
                
                {{-- IDENTITAS PRIBADI --}}
                <div class="card border-primary mb-4">
                    <div class="card-header bg-primary text-white py-3">Identitas Pribadi</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nama" value="{{ old('nama', $item->nama) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NUPTK</label>
                                <input type="text" class="form-control" name="nuptk" value="{{ old('nuptk', $item->nuptk) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NIK</label>
                                <input type="text" class="form-control" name="nik" value="{{ old('nik', $item->nik) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select class="form-select" name="jk" required>
                                    <option value="L" {{ old('jk', $item->jk) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('jk', $item->jk) == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Agama</label>
                                <input type="text" class="form-control" name="agama" value="{{ old('agama', $item->agama) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tempat Lahir</label>
                                <input type="text" class="form-control" name="tempat_lahir" value="{{ old('tempat_lahir', $item->tempat_lahir) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control" name="tanggal_lahir" value="{{ old('tanggal_lahir', $item->tanggal_lahir ? \Carbon\Carbon::parse($item->tanggal_lahir)->format('Y-m-d') : '') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Ibu Kandung</label>
                                <input type="text" class="form-control" name="nama_ibu_kandung" value="{{ old('nama_ibu_kandung', $item->nama_ibu_kandung) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No KK</label>
                                <input type="text" class="form-control" name="no_kk" value="{{ old('no_kk', $item->no_kk) }}">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Kewarganegaraan</label>
                                <input type="text" class="form-control" name="kewarganegaraan" value="{{ old('kewarganegaraan', $item->kewarganegaraan) }}">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ALAMAT & KONTAK --}}
                <div class="card border-success mb-4">
                    <div class="card-header bg-success text-white py-3">Alamat & Kontak</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label">Alamat Jalan</label>
                                <textarea class="form-control" name="alamat_jalan" rows="2">{{ old('alamat_jalan', $item->alamat_jalan) }}</textarea>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">RT</label>
                                <input type="text" class="form-control" name="rt" value="{{ old('rt', $item->rt) }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">RW</label>
                                <input type="text" class="form-control" name="rw" value="{{ old('rw', $item->rw) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Dusun</label>
                                <input type="text" class="form-control" name="nama_dusun" value="{{ old('nama_dusun', $item->nama_dusun) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Desa/Kelurahan</label>
                                <input type="text" class="form-control" name="desa_kelurahan" value="{{ old('desa_kelurahan', $item->desa_kelurahan) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kecamatan</label>
                                <input type="text" class="form-control" name="kecamatan" value="{{ old('kecamatan', $item->kecamatan) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kode Pos</label>
                                <input type="text" class="form-control" name="kode_pos" value="{{ old('kode_pos', $item->kode_pos) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" value="{{ old('email', $item->email) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No HP</label>
                                <input type="text" class="form-control" name="hp" value="{{ old('hp', $item->hp) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Telepon</label>
                                <input type="text" class="form-control" name="telepon" value="{{ old('telepon', $item->telepon) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Lintang</label>
                                <input type="text" class="form-control" name="lintang" value="{{ old('lintang', $item->lintang) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Bujur</label>
                                <input type="text" class="form-control" name="bujur" value="{{ old('bujur', $item->bujur) }}">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- KELUARGA --}}
                <div class="card border-warning mb-4">
                    <div class="card-header bg-warning text-dark py-3">Data Keluarga</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Status Perkawinan</label>
                                <select class="form-select" name="status_perkawinan">
                                    <option value="" {{ old('status_perkawinan', $item->status_perkawinan) == '' ? 'selected' : '' }}>Pilih Status</option>
                                    <option value="Kawin" {{ old('status_perkawinan', $item->status_perkawinan) == 'Kawin' ? 'selected' : '' }}>Kawin</option>
                                    <option value="Belum Kawin" {{ old('status_perkawinan', $item->status_perkawinan) == 'Belum Kawin' ? 'selected' : '' }}>Belum Kawin</option>
                                    <option value="Cerai Hidup" {{ old('status_perkawinan', $item->status_perkawinan) == 'Cerai Hidup' ? 'selected' : '' }}>Cerai Hidup</option>
                                    <option value="Cerai Mati" {{ old('status_perkawinan', $item->status_perkawinan) == 'Cerai Mati' ? 'selected' : '' }}>Cerai Mati</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Suami/Istri</label>
                                <input type="text" class="form-control" name="nama_suami_istri" value="{{ old('nama_suami_istri', $item->nama_suami_istri) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NIP Suami/Istri</label>
                                <input type="text" class="form-control" name="nip_suami_istri" value="{{ old('nip_suami_istri', $item->nip_suami_istri) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Pekerjaan Suami/Istri</label>
                                <input type="text" class="form-control" name="pekerjaan_suami_istri" value="{{ old('pekerjaan_suami_istri', $item->pekerjaan_suami_istri) }}">
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- KANAN --}}
            <div class="col-lg-6">
                
                {{-- KEPEGAWAIAN --}}
                <div class="card border-dark mb-4">
                    <div class="card-header bg-dark text-white py-3">Data Kepegawaian</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">NIP</label>
                                <input type="text" class="form-control" name="nip" value="{{ old('nip', $item->nip) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status Kepegawaian</label>
                                <input type="text" class="form-control" name="status_kepegawaian" value="{{ old('status_kepegawaian', $item->status_kepegawaian) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jenis PTK</label>
                                <input type="text" class="form-control" name="jenis_ptk" value="{{ old('jenis_ptk', $item->jenis_ptk) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Pangkat / Golongan</label>
                                <input type="text" class="form-control" name="pangkat_golongan" value="{{ old('pangkat_golongan', $item->pangkat_golongan) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Lembaga Pengangkatan</label>
                                <input type="text" class="form-control" name="lembaga_pengangkatan" value="{{ old('lembaga_pengangkatan', $item->lembaga_pengangkatan) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Sumber Gaji</label>
                                <input type="text" class="form-control" name="sumber_gaji" value="{{ old('sumber_gaji', $item->sumber_gaji) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tugas Tambahan</label>
                                <input type="text" class="form-control" name="tugas_tambahan" value="{{ old('tugas_tambahan', $item->tugas_tambahan) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">SK CPNS</label>
                                <input type="text" class="form-control" name="sk_cpns" value="{{ old('sk_cpns', $item->sk_cpns) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tanggal CPNS</label>
                                <input type="date" class="form-control" name="tanggal_cpns" value="{{ old('tanggal_cpns', $item->tanggal_cpns ? \Carbon\Carbon::parse($item->tanggal_cpns)->format('Y-m-d') : '') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">SK Pengangkatan</label>
                                <input type="text" class="form-control" name="sk_pengangkatan" value="{{ old('sk_pengangkatan', $item->sk_pengangkatan) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">TMT Pengangkatan</label>
                                <input type="date" class="form-control" name="tmt_pengangkatan" value="{{ old('tmt_pengangkatan', $item->tmt_pengangkatan ? \Carbon\Carbon::parse($item->tmt_pengangkatan)->format('Y-m-d') : '') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">TMT PNS</label>
                                <input type="date" class="form-control" name="tmt_pns" value="{{ old('tmt_pns', $item->tmt_pns ? \Carbon\Carbon::parse($item->tmt_pns)->format('Y-m-d') : '') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Karpeg</label>
                                <input type="text" class="form-control" name="karpeg" value="{{ old('karpeg', $item->karpeg) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Karis / Karsu</label>
                                <input type="text" class="form-control" name="karis_karsu" value="{{ old('karis_karsu', $item->karis_karsu) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">NUKS</label>
                                <input type="text" class="form-control" name="nuks" value="{{ old('nuks', $item->nuks) }}">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- KEAHLIAN & LISENSI --}}
                <div class="card border-info mb-4">
                    <div class="card-header bg-info text-white py-3">Kompetensi & Khusus</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Lisensi Kepala Sekolah</label>
                                <select class="form-select" name="lisensi_kepsek">
                                    <option value="Tidak" {{ old('lisensi_kepsek', $item->lisensi_kepsek) == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                                    <option value="Ya" {{ old('lisensi_kepsek', $item->lisensi_kepsek) == 'Ya' ? 'selected' : '' }}>Ya</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Diklat Kepengawasan</label>
                                <select class="form-select" name="diklat_kepengawasan">
                                    <option value="Tidak" {{ old('diklat_kepengawasan', $item->diklat_kepengawasan) == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                                    <option value="Ya" {{ old('diklat_kepengawasan', $item->diklat_kepengawasan) == 'Ya' ? 'selected' : '' }}>Ya</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Keahlian Braille</label>
                                <select class="form-select" name="keahlian_braille">
                                    <option value="Tidak" {{ old('keahlian_braille', $item->keahlian_braille) == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                                    <option value="Ya" {{ old('keahlian_braille', $item->keahlian_braille) == 'Ya' ? 'selected' : '' }}>Ya</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Keahlian Bahasa Isyarat</label>
                                <select class="form-select" name="keahlian_bahasa_isyarat">
                                    <option value="Tidak" {{ old('keahlian_bahasa_isyarat', $item->keahlian_bahasa_isyarat) == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                                    <option value="Ya" {{ old('keahlian_bahasa_isyarat', $item->keahlian_bahasa_isyarat) == 'Ya' ? 'selected' : '' }}>Ya</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- FINANSIAL --}}
                <div class="card border-secondary mb-4">
                    <div class="card-header bg-secondary text-white py-3">Finansial & Pajak</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">NPWP</label>
                                <input type="text" class="form-control" name="npwp" value="{{ old('npwp', $item->npwp) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Wajib Pajak</label>
                                <input type="text" class="form-control" name="nama_wajib_pajak" value="{{ old('nama_wajib_pajak', $item->nama_wajib_pajak) }}">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Nama Bank</label>
                                <input type="text" class="form-control" name="bank" value="{{ old('bank', $item->bank) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nomor Rekening</label>
                                <input type="text" class="form-control" name="nomor_rekening" value="{{ old('nomor_rekening', $item->nomor_rekening) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Rekening Atas Nama</label>
                                <input type="text" class="form-control" name="rekening_atas_nama" value="{{ old('rekening_atas_nama', $item->rekening_atas_nama) }}">
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- SUBMIT BUTTON --}}
        <div class="card shadow-sm mt-2 mb-5">
            <div class="card-body text-end bg-light rounded">
                <a href="{{ Request::is('guru*') ? route('guru.show', $item->id) : route('tenaga-kependidikan.show', $item->id) }}" class="btn btn-outline-secondary px-4 me-2">Batal</a>
                <button type="submit" class="btn btn-primary px-5 fw-bold">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan
                </button>
            </div>
        </div>

    </form>
</div>

@endsection