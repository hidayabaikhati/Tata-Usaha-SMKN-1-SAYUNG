@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<style>
    .card { border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); margin-bottom: 1.5rem; }
    .card-header { font-size: 0.9rem; letter-spacing: 1px; text-transform: uppercase; font-weight: bold; }
    .form-label { font-size: 0.85rem; font-weight: 600; color: #495057; margin-bottom: 0.3rem; }
    .form-control, .form-select { font-size: 0.9rem; padding: 0.5rem 0.75rem; border-radius: 6px; }
    .form-control:focus, .form-select:focus { box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15); }
    .section-title { font-size: 1.25rem; font-weight: 700; color: #333; margin-bottom: 1rem; border-bottom: 2px solid #eee; padding-bottom: 0.5rem; text-align: left; }
</style>

<div class="container-fluid py-4 text-start" style="background-color: #f4f7f6; min-height: 100vh;">
    
    {{-- HEADER RATA KIRI --}}
    <div class="mb-4 text-start">
        <h3 class="fw-bold text-primary mb-1"><i class="bi bi-person-plus-fill me-2"></i> Tambah Peserta Didik</h3>
        <span class="text-muted small d-block mb-3">Masukkan data peserta didik baru ke dalam sistem</span>
        <a href="{{ route('peserta-didik.index') }}" class="btn btn-light btn-sm rounded-pill px-3 border shadow-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger rounded-3 shadow-sm text-start">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('peserta-didik.store') }}" method="POST" class="text-start">
        @csrf

        {{-- IDENTITAS DIRI --}}
        <div class="card mb-4 border-top border-primary border-4">
            <div class="card-body p-4 text-start">
                <h5 class="section-title text-primary"><i class="bi bi-person-badge me-2"></i>Identitas Siswa</h5>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="nama" value="{{ old('nama') }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">NIPD</label>
                        <input type="text" class="form-control" name="nipd" value="{{ old('nipd') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">NISN <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="nisn" value="{{ old('nisn') }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select class="form-select" name="jk" required>
                            <option value="">Pilih...</option>
                            <option value="L" {{ old('jk') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jk') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Agama</label>
                        <input type="text" class="form-control" name="agama" value="{{ old('agama') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text" class="form-control" name="tempat_lahir" value="{{ old('tempat_lahir') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" class="form-control" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">NIK (Nomor Induk Kependudukan)</label>
                        <input type="text" class="form-control" name="nik" value="{{ old('nik') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">No KK</label>
                        <input type="text" class="form-control" name="no_kk" value="{{ old('no_kk') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">No Registrasi Akta Lahir</label>
                        <input type="text" class="form-control" name="no_registrasi_akta_lahir" value="{{ old('no_registrasi_akta_lahir') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Anak ke-berapa</label>
                        <input type="number" class="form-control" name="anak_ke" value="{{ old('anak_ke') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Jumlah Saudara Kandung</label>
                        <input type="number" class="form-control" name="jml_saudara_kandung" value="{{ old('jml_saudara_kandung') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Berat Badan (kg)</label>
                        <input type="number" step="0.1" class="form-control" name="berat_badan" value="{{ old('berat_badan') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Tinggi Badan (cm)</label>
                        <input type="number" step="0.1" class="form-control" name="tinggi_badan" value="{{ old('tinggi_badan') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Lingkar Kepala (cm)</label>
                        <input type="number" step="0.1" class="form-control" name="lingkar_kepala" value="{{ old('lingkar_kepala') }}">
                    </div>
                </div>
            </div>
        </div>

        {{-- ALAMAT & KONTAK --}}
        <div class="card mb-4 border-top border-success border-4">
            <div class="card-body p-4 text-start">
                <h5 class="section-title text-success"><i class="bi bi-geo-alt-fill me-2"></i>Alamat & Kontak</h5>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Alamat Jalan</label>
                        <input type="text" class="form-control" name="alamat" value="{{ old('alamat') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">RT</label>
                        <input type="text" class="form-control" name="rt" value="{{ old('rt') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">RW</label>
                        <input type="text" class="form-control" name="rw" value="{{ old('rw') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Dusun</label>
                        <input type="text" class="form-control" name="dusun" value="{{ old('dusun') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Kelurahan / Desa</label>
                        <input type="text" class="form-control" name="kelurahan" value="{{ old('kelurahan') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Kecamatan</label>
                        <input type="text" class="form-control" name="kecamatan" value="{{ old('kecamatan') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Kode Pos</label>
                        <input type="text" class="form-control" name="kode_pos" value="{{ old('kode_pos') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Lintang</label>
                        <input type="text" class="form-control" name="lintang" value="{{ old('lintang') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Bujur</label>
                        <input type="text" class="form-control" name="bujur" value="{{ old('bujur') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Jenis Tinggal</label>
                        <input type="text" class="form-control" name="jenis_tinggal" value="{{ old('jenis_tinggal') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Alat Transportasi</label>
                        <input type="text" class="form-control" name="alat_transportasi" value="{{ old('alat_transportasi') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Jarak Rumah ke Sekolah (KM)</label>
                        <input type="number" step="0.1" class="form-control" name="jarak_rumah_ke_sekolah" value="{{ old('jarak_rumah_ke_sekolah') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Telepon</label>
                        <input type="text" class="form-control" name="telepon" value="{{ old('telepon') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">No HP</label>
                        <input type="text" class="form-control" name="hp" value="{{ old('hp') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" value="{{ old('email') }}">
                    </div>
                </div>
            </div>
        </div>

        {{-- DATA ORANG TUA / WALI --}}
        <div class="card mb-4 border-top border-warning border-4">
            <div class="card-body p-4 text-start">
                <h5 class="section-title text-warning text-dark"><i class="bi bi-people-fill me-2"></i>Data Orang Tua & Wali</h5>
                <div class="row g-3">
                    <div class="col-12"><h6 class="fw-bold mt-2 border-bottom pb-1 text-start">Data Ayah</h6></div>
                    <div class="col-12">
                        <label class="form-label">Nama Ayah</label>
                        <input type="text" class="form-control" name="nama_ayah" value="{{ old('nama_ayah') }}">
                    </div>

                    <div class="col-12"><h6 class="fw-bold mt-4 border-bottom pb-1 text-start">Data Ibu</h6></div>
                    <div class="col-12">
                        <label class="form-label">Nama Ibu Kandung</label>
                        <input type="text" class="form-control" name="nama_ibu" value="{{ old('nama_ibu') }}">
                    </div>

                    <div class="col-12"><h6 class="fw-bold mt-4 border-bottom pb-1 text-start">Data Wali (Opsional)</h6></div>
                    <div class="col-12">
                        <label class="form-label">Nama Wali</label>
                        <input type="text" class="form-control" name="nama_wali" value="{{ old('nama_wali') }}">
                    </div>
                </div>
            </div>
        </div>

        {{-- DATA AKADEMIK & SEKOLAH --}}
        <div class="card mb-4 border-top border-info border-4">
            <div class="card-body p-4 text-start">
                <h5 class="section-title text-info text-dark"><i class="bi bi-mortarboard-fill me-2"></i>Data Sekolah & Akademik</h5>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Rombel Saat Ini</label>
                        <input type="text" class="form-control" name="rombel_saat_ini" value="{{ old('rombel_saat_ini') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Sekolah Asal</label>
                        <input type="text" class="form-control" name="sekolah_asal" value="{{ old('sekolah_asal') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">No Peserta Ujian Nasional</label>
                        <input type="text" class="form-control" name="no_peserta_ujian_nasional" value="{{ old('no_peserta_ujian_nasional') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">No Seri Ijazah</label>
                        <input type="text" class="form-control" name="no_seri_ijazah" value="{{ old('no_seri_ijazah') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">SKHUN</label>
                        <input type="text" class="form-control" name="skhun" value="{{ old('skhun') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Kebutuhan Khusus</label>
                        <input type="text" class="form-control" name="kebutuhan_khusus" value="{{ old('kebutuhan_khusus') }}">
                    </div>
                </div>
            </div>
        </div>

        {{-- BANTUAN SOSIAL & FINANSIAL --}}
        <div class="card mb-4 border-top border-secondary border-4">
            <div class="card-body p-4 text-start">
                <h5 class="section-title text-secondary"><i class="bi bi-wallet-fill me-2"></i>Bantuan Sosial & Bank</h5>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Penerima KPS</label>
                        <select class="form-select" name="penerima_kps">
                            <option value="">Pilih...</option>
                            <option value="Ya" {{ old('penerima_kps') == 'Ya' ? 'selected' : '' }}>Ya</option>
                            <option value="Tidak" {{ old('penerima_kps') == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">No. KPS</label>
                        <input type="text" class="form-control" name="no_kps" value="{{ old('no_kps') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Nomor KKS</label>
                        <input type="text" class="form-control" name="nomor_kks" value="{{ old('nomor_kks') }}">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Penerima KIP</label>
                        <select class="form-select" name="penerima_kip">
                            <option value="">Pilih...</option>
                            <option value="Ya" {{ old('penerima_kip') == 'Ya' ? 'selected' : '' }}>Ya</option>
                            <option value="Tidak" {{ old('penerima_kip') == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Nomor KIP</label>
                        <input type="text" class="form-control" name="nomor_kip" value="{{ old('nomor_kip') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Nama di KIP</label>
                        <input type="text" class="form-control" name="nama_di_kip" value="{{ old('nama_di_kip') }}">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Layak PIP (Usulan Sekolah)</label>
                        <select class="form-select" name="layak_pip">
                            <option value="">Pilih...</option>
                            <option value="Ya" {{ old('layak_pip') == 'Ya' ? 'selected' : '' }}>Ya</option>
                            <option value="Tidak" {{ old('layak_pip') == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Alasan Layak PIP</label>
                        <input type="text" class="form-control" name="alasan_layak_pip" value="{{ old('alasan_layak_pip') }}">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Bank</label>
                        <input type="text" class="form-control" name="bank" value="{{ old('bank') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Nomor Rekening Bank</label>
                        <input type="text" class="form-control" name="nomor_rekening_bank" value="{{ old('nomor_rekening_bank') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Rekening Atas Nama</label>
                        <input type="text" class="form-control" name="rekening_atas_nama" value="{{ old('rekening_atas_nama') }}">
                    </div>
                </div>
            </div>
        </div>

        {{-- SUBMIT BUTTON --}}
        <div class="card shadow-sm mt-2 mb-5">
            <div class="card-body text-start bg-white rounded">
                <button type="submit" class="btn btn-primary px-5 fw-bold shadow-sm me-2">
                    <i class="bi bi-save me-1"></i> Simpan Data Peserta Didik
                </button>
                <a href="{{ route('peserta-didik.index') }}" class="btn btn-outline-secondary px-4">
                    Batal
                </a>
            </div>
        </div>

    </form>
</div>
@endsection