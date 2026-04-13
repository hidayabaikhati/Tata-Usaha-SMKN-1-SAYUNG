@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

@php
    // Fungsi cek duplikat universal
    function isDup($field, $value, $id) {
        if(!$value || $value == '-' || $value == '0') return false;
        return \App\Models\PesertaDidik::where($field, $value)->where('id', '!=', $id)->exists();
    }

    // Daftar field yang dipantau duplikatnya
    $check = [
        'nama' => isDup('nama', $pesertaDidik->nama, $pesertaDidik->id),
        'nisn' => isDup('nisn', $pesertaDidik->nisn, $pesertaDidik->id),
        'nik'  => isDup('nik', $pesertaDidik->nik, $pesertaDidik->id),
        'no_kk'=> isDup('no_kk', $pesertaDidik->no_kk, $pesertaDidik->id),
        'akta' => isDup('no_registrasi_akta_lahir', $pesertaDidik->no_registrasi_akta_lahir, $pesertaDidik->id),
        'rek'  => isDup('nomor_rekening_bank', $pesertaDidik->nomor_rekening_bank, $pesertaDidik->id),
    ];
@endphp

<div class="container py-4" style="background-color: #f4f7f6; min-height: 100vh;">
    {{-- Header Action --}}
    <div class="d-flex justify-content-between align-items-center mb-4 d-print-none">
        <a href="{{ route('peserta-didik.index') }}" class="btn btn-white border shadow-sm rounded-pill px-4">
            <i class="fas fa-chevron-left me-2"></i>Kembali
        </a>
        <div class="d-flex gap-2">
            
            {{-- 1. TOMBOL EDIT PUBLIK (Mandiri) --}}
            <a href="{{ route('peserta-didik.edit', $pesertaDidik->id) }}" class="btn btn-outline-warning rounded-pill px-4 shadow-sm">
                <i class="fas fa-edit me-2"></i>Edit Mandiri
            </a>

            {{-- 2. TOMBOL EDIT ADMIN (Hanya muncul jika login admin) --}}
            @auth('admin')
            <a href="{{ route('admin.peserta-didik.edit', $pesertaDidik->id) }}" class="btn btn-danger rounded-pill px-4 shadow-sm">
                <i class="fas fa-user-cog me-2"></i>Edit Admin
            </a>
            @endauth

            {{-- 3. TOMBOL CETAK --}}
            <button onclick="window.print()" class="btn btn-dark rounded-pill px-4 shadow-sm">
                <i class="fas fa-print me-2"></i>Cetak Dapodik
            </button>
        </div>
    </div>

    <div class="row g-4">
        {{-- SISI KIRI: IDENTITAS UTAMA --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 text-center p-4 mb-4">
                <div class="avatar-container mb-3">
                    <div class="avatar-xl mx-auto {{ ($check['nama'] || $check['nisn'] || $check['nik']) ? 'bg-danger-gradient' : 'bg-primary-gradient' }}">
                        {{ strtoupper(substr($pesertaDidik->nama, 0, 1)) }}
                    </div>
                </div>
                <h4 class="fw-bold mb-1 {{ $check['nama'] ? 'text-danger' : '' }}">{{ $pesertaDidik->nama }}</h4>
                <p class="text-muted small mb-3">NIPD: {{ $pesertaDidik->nipd ?? '-' }}</p>
                
                <div class="d-grid gap-2">
                    <div class="p-2 bg-light rounded-3 border">
                        <small class="d-block text-muted">NISN</small>
                        <strong class="{{ $check['nisn'] ? 'text-danger animate-pulse' : '' }}">{{ $pesertaDidik->nisn ?? '-' }}</strong>
                    </div>
                    <div class="p-2 bg-light rounded-3 border">
                        <small class="d-block text-muted">ROMBEL</small>
                        <strong class="text-primary">{{ $pesertaDidik->rombel_saat_ini ?? '-' }}</strong>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h6 class="fw-bold mb-3 border-bottom pb-2">Kontak & Akun</h6>
                <div class="mb-3">
                    <label class="detail-label">HP / WhatsApp</label>
                    <div class="detail-value text-success"><i class="fab fa-whatsapp me-1"></i>{{ $pesertaDidik->hp ?? '-' }}</div>
                </div>
                <div class="mb-3">
                    <label class="detail-label">Email</label>
                    <div class="detail-value small">{{ $pesertaDidik->email ?? '-' }}</div>
                </div>
                <div class="mb-0">
                    <label class="detail-label">Telepon Rumah</label>
                    <div class="detail-value">{{ $pesertaDidik->telepon ?? '-' }}</div>
                </div>
            </div>
        </div>

        {{-- SISI KANAN: DATA LENGKAP --}}
        <div class="col-lg-8">
            {{-- DATA PRIBADI --}}
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5 class="fw-bold text-primary mb-4"><i class="fas fa-id-card me-2"></i>Data Pribadi & Wilayah</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="detail-label {{ $check['nik'] ? 'text-danger' : '' }}">NIK</label>
                        <div class="detail-value {{ $check['nik'] ? 'text-danger fw-bold' : '' }}">{{ $pesertaDidik->nik ?? '-' }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="detail-label {{ $check['no_kk'] ? 'text-danger' : '' }}">No. Kartu Keluarga</label>
                        <div class="detail-value {{ $check['no_kk'] ? 'text-danger fw-bold' : '' }}">{{ $pesertaDidik->no_kk ?? '-' }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="detail-label">Tempat, Tgl Lahir</label>
                        <div class="detail-value">{{ $pesertaDidik->tempat_lahir }}, {{ $pesertaDidik->tanggal_lahir }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="detail-label">Jenis Kelamin / Agama</label>
                        <div class="detail-value">{{ $pesertaDidik->jk == 'L' ? 'Laki-laki' : 'Perempuan' }} / {{ $pesertaDidik->agama }}</div>
                    </div>
                    <div class="col-md-12">
                        <label class="detail-label">Alamat</label>
                        <div class="detail-value">{{ $pesertaDidik->alamat }}</div>
                        <div class="small text-muted">RT {{ $pesertaDidik->rt }} / RW {{ $pesertaDidik->rw }}, Dusun {{ $pesertaDidik->dusun }}, Kel. {{ $pesertaDidik->kelurahan }}, Kec. {{ $pesertaDidik->kecamatan }}, {{ $pesertaDidik->kode_pos }}</div>
                    </div>
                </div>
            </div>

            {{-- DATA ORANG TUA --}}
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5 class="fw-bold text-success mb-4"><i class="fas fa-users me-2"></i>Data Keluarga (Ayah, Ibu & Wali)</h5>
                <div class="table-responsive">
                    <table class="table table-sm table-borderless align-middle">
                        <thead class="text-muted small">
                            <tr>
                                <th>Hubungan</th>
                                <th>Nama Lengkap / NIK</th>
                                <th>Pendidikan / Pekerjaan</th>
                                <th>Penghasilan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-bottom">
                                <td class="fw-bold">AYAH</td>
                                <td>{{ $pesertaDidik->nama_ayah }}<br><small class="text-muted">{{ $pesertaDidik->nik_ayah }}</small></td>
                                <td>{{ $pesertaDidik->pendidikan_ayah }}<br>{{ $pesertaDidik->pekerjaan_ayah }}</td>
                                <td class="text-success fw-bold">{{ $pesertaDidik->penghasilan_ayah }}</td>
                            </tr>
                            <tr class="border-bottom">
                                <td class="fw-bold">IBU</td>
                                <td>{{ $pesertaDidik->nama_ibu }}<br><small class="text-muted">{{ $pesertaDidik->nik_ibu }}</small></td>
                                <td>{{ $pesertaDidik->pendidikan_ibu }}<br>{{ $pesertaDidik->pekerjaan_ibu }}</td>
                                <td class="text-success fw-bold">{{ $pesertaDidik->penghasilan_ibu }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- DATA KESEJAHTERAAN --}}
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5 class="fw-bold text-warning mb-4"><i class="fas fa-hand-holding-usd me-2"></i>Kesejahteraan (KIP/PIP) & Bank</h5>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="detail-label">Penerima KIP</label>
                        <div class="detail-value">{{ $pesertaDidik->penerima_kip }}</div>
                    </div>
                    <div class="col-md-3">
                        <label class="detail-label">Nomor KIP</label>
                        <div class="detail-value">{{ $pesertaDidik->nomor_kip ?? '-' }}</div>
                    </div>
                    <div class="col-md-6 bg-light p-3 rounded-3">
                        <label class="detail-label {{ $check['rek'] ? 'text-danger fw-bold' : '' }}">Bank / Nomor Rekening</label>
                        <div class="detail-value {{ $check['rek'] ? 'text-danger' : '' }}">
                            {{ $pesertaDidik->bank ?? '-' }} - {{ $pesertaDidik->nomor_rekening_bank ?? '-' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
    
    .bg-primary-gradient { background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); }
    .bg-danger-gradient { background: linear-gradient(135deg, #dc3545 0%, #a71d2a 100%); }
    
    .avatar-xl { width: 100px; height: 100px; border-radius: 30px; display: flex; align-items: center; justify-content: center; font-size: 3rem; font-weight: 800; color: white; border: 4px solid #fff; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
    
    .detail-label { font-size: 0.65rem; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px; display: block; }
    .detail-value { font-size: 0.95rem; font-weight: 700; color: #1e293b; line-height: 1.4; }
    
    .btn-white { background: #fff; color: #444; border: 1px solid #dee2e6; }
    
    .animate-pulse { animation: pulse 2s infinite; }
    @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: .4; } }

    @media print {
        .d-print-none { display: none !important; }
        .card { box-shadow: none !important; border: 1px solid #eee !important; margin-bottom: 10px !important; }
        body { background: white !important; }
    }
</style>
@endsection