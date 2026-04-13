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

<div class="container-fluid py-4 text-start">

    {{-- HEADER KONSISTEN --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-primary mb-0"><i class="bi bi-person-gear me-2"></i> Edit Data Siswa (Mode Admin)</h3>
            <span class="text-muted small">Mengedit seluruh data (termasuk NIPD, NISN, NIK, dan Dapodik) milik: <b>{{ $pesertaDidik->nama }}</b></span>
        </div>
        <div>
            <a href="{{ route('peserta-didik.show', $pesertaDidik->id) }}" class="btn btn-light btn-sm rounded-pill px-3 border shadow-sm fw-bold">
                <i class="bi bi-arrow-left me-1"></i> Batal / Kembali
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

    <form action="{{ route('peserta-didik.update', $pesertaDidik->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            {{-- ==================== KOLOM KIRI ==================== --}}
            <div class="col-lg-6">
                
                {{-- IDENTITAS PRIBADI --}}
                <div class="card border-primary mb-4">
                    <div class="card-header bg-primary text-white py-3"><i class="bi bi-person-badge me-2"></i> Identitas Pribadi</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nama" value="{{ old('nama', $pesertaDidik->nama) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NIPD</label>
                                <input type="text" class="form-control border-primary" name="nipd" value="{{ old('nipd', $pesertaDidik->nipd) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NISN <span class="text-danger">*</span></label>
                                <input type="text" class="form-control border-primary" name="nisn" value="{{ old('nisn', $pesertaDidik->nisn) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NIK</label>
                                <input type="text" class="form-control border-primary" name="nik" value="{{ old('nik', $pesertaDidik->nik) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control border-primary" name="tanggal_lahir" value="{{ old('tanggal_lahir', $pesertaDidik->tanggal_lahir ? \Carbon\Carbon::parse($pesertaDidik->tanggal_lahir)->format('Y-m-d') : '') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select class="form-select" name="jk" required>
                                    <option value="L" {{ old('jk', $pesertaDidik->jk) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('jk', $pesertaDidik->jk) == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Agama</label>
                                <input type="text" class="form-control" name="agama" value="{{ old('agama', $pesertaDidik->agama) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tempat Lahir</label>
                                <input type="text" class="form-control" name="tempat_lahir" value="{{ old('tempat_lahir', $pesertaDidik->tempat_lahir) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No Reg. Akta Lahir</label>
                                <input type="text" class="form-control" name="no_registrasi_akta_lahir" value="{{ old('no_registrasi_akta_lahir', $pesertaDidik->no_registrasi_akta_lahir) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Anak ke-berapa</label>
                                <input type="number" class="form-control" name="anak_ke" value="{{ old('anak_ke', $pesertaDidik->anak_ke) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jumlah Saudara</label>
                                <input type="number" class="form-control" name="jumlah_saudara_kandung" value="{{ old('jumlah_saudara_kandung', $pesertaDidik->jumlah_saudara_kandung) }}">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ALAMAT & KONTAK --}}
                <div class="card border-success mb-4">
                    <div class="card-header bg-success text-white py-3"><i class="bi bi-geo-alt me-2"></i> Alamat & Domisili</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label">Alamat Lengkap (Jalan)</label>
                                <textarea class="form-control" name="alamat" rows="2">{{ old('alamat', $pesertaDidik->alamat) }}</textarea>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">RT</label>
                                <input type="text" class="form-control" name="rt" value="{{ old('rt', $pesertaDidik->rt) }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">RW</label>
                                <input type="text" class="form-control" name="rw" value="{{ old('rw', $pesertaDidik->rw) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Dusun</label>
                                <input type="text" class="form-control" name="dusun" value="{{ old('dusun', $pesertaDidik->dusun) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kelurahan / Desa</label>
                                <input type="text" class="form-control" name="kelurahan" value="{{ old('kelurahan', $pesertaDidik->kelurahan) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kecamatan</label>
                                <input type="text" class="form-control" name="kecamatan" value="{{ old('kecamatan', $pesertaDidik->kecamatan) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kode Pos</label>
                                <input type="text" class="form-control" name="kode_pos" value="{{ old('kode_pos', $pesertaDidik->kode_pos) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jenis Tinggal</label>
                                <input type="text" class="form-control" name="jenis_tinggal" value="{{ old('jenis_tinggal', $pesertaDidik->jenis_tinggal) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Alat Transportasi</label>
                                <input type="text" class="form-control" name="alat_transportasi" value="{{ old('alat_transportasi', $pesertaDidik->alat_transportasi) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Telepon Rumah</label>
                                <input type="text" class="form-control" name="telepon" value="{{ old('telepon', $pesertaDidik->telepon) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No HP / WhatsApp</label>
                                <input type="text" class="form-control" name="hp" value="{{ old('hp', $pesertaDidik->hp) }}">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" value="{{ old('email', $pesertaDidik->email) }}">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- BANTUAN SOSIAL --}}
                <div class="card border-info mb-4">
                    <div class="card-header bg-info text-white py-3"><i class="bi bi-wallet2 me-2"></i> Bantuan Sosial (KPS/KIP)</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Penerima KPS</label>
                                <select class="form-select" name="penerima_kps">
                                    <option value="">Pilih...</option>
                                    <option value="Ya" {{ old('penerima_kps', $pesertaDidik->penerima_kps) == 'Ya' ? 'selected' : '' }}>Ya</option>
                                    <option value="Tidak" {{ old('penerima_kps', $pesertaDidik->penerima_kps) == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">No. KPS</label>
                                <input type="text" class="form-control" name="no_kps" value="{{ old('no_kps', $pesertaDidik->no_kps) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Nomor KKS</label>
                                <input type="text" class="form-control" name="nomor_kks" value="{{ old('nomor_kks', $pesertaDidik->nomor_kks) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Penerima KIP</label>
                                <select class="form-select" name="penerima_kip">
                                    <option value="">Pilih...</option>
                                    <option value="Ya" {{ old('penerima_kip', $pesertaDidik->penerima_kip) == 'Ya' ? 'selected' : '' }}>Ya</option>
                                    <option value="Tidak" {{ old('penerima_kip', $pesertaDidik->penerima_kip) == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Nomor KIP</label>
                                <input type="text" class="form-control" name="nomor_kip" value="{{ old('nomor_kip', $pesertaDidik->nomor_kip) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Nama di KIP</label>
                                <input type="text" class="form-control" name="nama_di_kip" value="{{ old('nama_di_kip', $pesertaDidik->nama_di_kip) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Layak PIP</label>
                                <select class="form-select" name="layak_pip_usulan_dari_sekolah">
                                    <option value="">Pilih...</option>
                                    <option value="Ya" {{ old('layak_pip_usulan_dari_sekolah', $pesertaDidik->layak_pip_usulan_dari_sekolah) == 'Ya' ? 'selected' : '' }}>Ya</option>
                                    <option value="Tidak" {{ old('layak_pip_usulan_dari_sekolah', $pesertaDidik->layak_pip_usulan_dari_sekolah) == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label">Alasan Layak PIP</label>
                                <input type="text" class="form-control" name="alasan_layak_pip" value="{{ old('alasan_layak_pip', $pesertaDidik->alasan_layak_pip) }}">
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- ==================== KOLOM KANAN ==================== --}}
            <div class="col-lg-6">
                
                {{-- DATA KELUARGA --}}
                <div class="card border-warning mb-4">
                    <div class="card-header bg-warning text-dark py-3"><i class="bi bi-people me-2"></i> Data Keluarga & Orang Tua</div>
                    <div class="card-body">
                        {{-- AYAH --}}
                        <div class="row g-3 mb-3">
                            <div class="col-12"><h6 class="fw-bold border-bottom pb-1 text-secondary">Data Ayah</h6></div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Ayah</label>
                                <input type="text" class="form-control border-warning" name="nama_ayah" value="{{ old('nama_ayah', $pesertaDidik->nama_ayah) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NIK Ayah</label>
                                <input type="text" class="form-control border-warning" name="nik_ayah" value="{{ old('nik_ayah', $pesertaDidik->nik_ayah) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tahun Lahir Ayah</label>
                                <input type="text" class="form-control" name="tahun_lahir_ayah" value="{{ old('tahun_lahir_ayah', $pesertaDidik->tahun_lahir_ayah) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Pendidikan Ayah</label>
                                <input type="text" class="form-control" name="pendidikan_ayah" value="{{ old('pendidikan_ayah', $pesertaDidik->pendidikan_ayah) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Pekerjaan Ayah</label>
                                <input type="text" class="form-control" name="pekerjaan_ayah" value="{{ old('pekerjaan_ayah', $pesertaDidik->pekerjaan_ayah) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Penghasilan Ayah</label>
                                <input type="text" class="form-control" name="penghasilan_ayah" value="{{ old('penghasilan_ayah', $pesertaDidik->penghasilan_ayah) }}">
                            </div>
                        </div>

                        {{-- IBU --}}
                        <div class="row g-3 mb-3 mt-1">
                            <div class="col-12"><h6 class="fw-bold border-bottom pb-1 text-secondary">Data Ibu Kandung</h6></div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Ibu Kandung</label>
                                <input type="text" class="form-control border-warning" name="nama_ibu" value="{{ old('nama_ibu', $pesertaDidik->nama_ibu) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NIK Ibu</label>
                                <input type="text" class="form-control border-warning" name="nik_ibu" value="{{ old('nik_ibu', $pesertaDidik->nik_ibu) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tahun Lahir Ibu</label>
                                <input type="text" class="form-control" name="tahun_lahir_ibu" value="{{ old('tahun_lahir_ibu', $pesertaDidik->tahun_lahir_ibu) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Pendidikan Ibu</label>
                                <input type="text" class="form-control" name="pendidikan_ibu" value="{{ old('pendidikan_ibu', $pesertaDidik->pendidikan_ibu) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Pekerjaan Ibu</label>
                                <input type="text" class="form-control" name="pekerjaan_ibu" value="{{ old('pekerjaan_ibu', $pesertaDidik->pekerjaan_ibu) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Penghasilan Ibu</label>
                                <input type="text" class="form-control" name="penghasilan_ibu" value="{{ old('penghasilan_ibu', $pesertaDidik->penghasilan_ibu) }}">
                            </div>
                        </div>

                        {{-- WALI --}}
                        <div class="row g-3 mt-1">
                            <div class="col-12"><h6 class="fw-bold border-bottom pb-1 text-secondary">Data Wali (Opsional)</h6></div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Wali</label>
                                <input type="text" class="form-control" name="nama_wali" value="{{ old('nama_wali', $pesertaDidik->nama_wali) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NIK Wali</label>
                                <input type="text" class="form-control" name="nik_wali" value="{{ old('nik_wali', $pesertaDidik->nik_wali) }}">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- DATA SEKOLAH, BANK & AKADEMIK --}}
                <div class="card border-dark mb-4">
                    <div class="card-header bg-dark text-white py-3"><i class="bi bi-mortarboard me-2"></i> Data Sekolah, Bank & Fisik</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label">Rombel Saat Ini</label>
                                <input type="text" class="form-control border-dark" name="rombel_saat_ini" value="{{ old('rombel_saat_ini', $pesertaDidik->rombel_saat_ini) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No Peserta Ujian Nasional</label>
                                <input type="text" class="form-control" name="no_peserta_ujian_nasional" value="{{ old('no_peserta_ujian_nasional', $pesertaDidik->no_peserta_ujian_nasional) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No Seri Ijazah</label>
                                <input type="text" class="form-control" name="no_seri_ijazah" value="{{ old('no_seri_ijazah', $pesertaDidik->no_seri_ijazah) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Sekolah Asal</label>
                                <input type="text" class="form-control" name="sekolah_asal" value="{{ old('sekolah_asal', $pesertaDidik->sekolah_asal) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">SKHUN</label>
                                <input type="text" class="form-control" name="skhun" value="{{ old('skhun', $pesertaDidik->skhun) }}">
                            </div>
                            
                            <div class="col-12 mt-4"><h6 class="fw-bold border-bottom pb-1 text-secondary">Data Rekening Bank</h6></div>
                            
                            <div class="col-md-12">
                                <label class="form-label">Nama Bank</label>
                                <input type="text" class="form-control border-dark" name="bank" value="{{ old('bank', $pesertaDidik->bank) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nomor Rekening</label>
                                <input type="text" class="form-control border-dark" name="nomor_rekening_bank" value="{{ old('nomor_rekening_bank', $pesertaDidik->nomor_rekening_bank) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Rekening Atas Nama</label>
                                <input type="text" class="form-control border-dark" name="rekening_atas_nama" value="{{ old('rekening_atas_nama', $pesertaDidik->rekening_atas_nama) }}">
                            </div>

                            <div class="col-12 mt-4"><h6 class="fw-bold border-bottom pb-1 text-secondary">Data Geo & Fisik</h6></div>

                            <div class="col-md-6">
                                <label class="form-label">Lintang</label>
                                <input type="text" class="form-control border-dark" name="lintang" value="{{ old('lintang', $pesertaDidik->lintang) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Bujur</label>
                                <input type="text" class="form-control border-dark" name="bujur" value="{{ old('bujur', $pesertaDidik->bujur) }}">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Jarak Rumah ke Sekolah (KM)</label>
                                <input type="number" step="0.1" class="form-control" name="jarak_rumah_ke_sekolah_km" value="{{ old('jarak_rumah_ke_sekolah_km', $pesertaDidik->jarak_rumah_ke_sekolah_km) }}">
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label">Tinggi (cm)</label>
                                <input type="number" step="0.1" class="form-control" name="tinggi_badan" value="{{ old('tinggi_badan', $pesertaDidik->tinggi_badan) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Berat (kg)</label>
                                <input type="number" step="0.1" class="form-control" name="berat_badan" value="{{ old('berat_badan', $pesertaDidik->berat_badan) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">L. Kepala (cm)</label>
                                <input type="number" step="0.1" class="form-control" name="lingkar_kepala" value="{{ old('lingkar_kepala', $pesertaDidik->lingkar_kepala) }}">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Kebutuhan Khusus</label>
                                <input type="text" class="form-control" name="kebutuhan_khusus" value="{{ old('kebutuhan_khusus', $pesertaDidik->kebutuhan_khusus) }}">
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- SUBMIT BUTTON --}}
        <div class="card shadow-sm mt-2 mb-5">
            <div class="card-body text-end bg-light rounded">
                <a href="{{ route('peserta-didik.show', $pesertaDidik->id) }}" class="btn btn-outline-secondary px-4 me-2 fw-bold">Batal</a>
                <button type="submit" class="btn btn-primary px-5 fw-bold">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan (Admin)
                </button>
            </div>
        </div>

    </form>
</div>

@endsection