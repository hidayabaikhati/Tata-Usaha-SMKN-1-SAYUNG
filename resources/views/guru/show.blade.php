@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<style>
    .card { border: none; border-radius: 15px; overflow: hidden; }
    .card-header { font-size: 1.1rem; }
    .table th { width: 40%; background-color: #f8f9fa; color: #555; font-weight: 600; padding-left: 1.5rem !important; }
    .table td { padding-left: 1rem !important; }
    .animate-bell { display: inline-block; animation: ring 1.5s infinite; }
    @keyframes ring {
        0%, 100% { transform: rotate(0); }
        15% { transform: rotate(15deg); }
        30% { transform: rotate(-15deg); }
    }
    .badge-fixed-ya { background-color: #198754; color: white; padding: 4px 12px; border-radius: 50px; font-weight: bold; font-size: 0.8rem; }
</style>

<div class="container py-4">
    @php
        // LOGIKA PERMANEN: Cek duplikasi di DB berdasarkan NIP, NIK, atau NUPTK
        $isDuplicateNip = $item->nip ? \App\Models\Guru::where('nip', $item->nip)->count() > 1 : false;
        $isDuplicateNik = $item->nik ? \App\Models\Guru::where('nik', $item->nik)->count() > 1 : false;
        $isDuplicateNuptk = $item->nuptk ? \App\Models\Guru::where('nuptk', $item->nuptk)->count() > 1 : false;
        $hasDuplicate = $isDuplicateNip || $isDuplicateNik || $isDuplicateNuptk;
    @endphp

    @if($hasDuplicate)
    <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center justify-content-between p-3">
        <div class="d-flex align-items-center">
            <div class="animate-bell me-3">
                <i class="fas fa-bell fa-2x"></i>
            </div>
            <div>
                <h5 class="mb-1 fw-bold">Peringatan: Data Duplikat Permanen!</h5>
                <p class="mb-0">Nomor identitas (NIP/NIK/NUPTK) ini terdeteksi ganda di database. Segera lakukan penyesuaian data.</p>
            </div>
        </div>
        <span class="badge bg-white text-danger p-2 px-3 rounded-pill fw-bold shadow-sm">KONTROL DATA</span>
    </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-primary mb-0">
                @if($hasDuplicate) <i class="fas fa-exclamation-triangle text-danger me-2"></i> @endif
                {{ $item->nama }}
            </h2>
            <p class="text-muted">Detail Data Pendidik & Tenaga Kependidikan</p>
        </div>
        <div class="d-print-none">
            <button onclick="window.print()" class="btn btn-success rounded-pill px-4 me-2">
                <i class="fas fa-print me-2"></i> Cetak
            </button>
            <a href="{{ route('tenaga-pendidik.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        {{-- KOLOM KIRI --}}
        <div class="col-lg-6">
            {{-- Identitas Dasar --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white py-3">
                    <i class="fas fa-user-check me-2"></i> Identitas Pribadi
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <tr><th>NIP</th><td class="{{ $isDuplicateNip ? 'text-danger fw-bold' : '' }}">{{ $item->nip ?? '-' }}</td></tr>
                        <tr><th>NUPTK</th><td class="{{ $isDuplicateNuptk ? 'text-danger fw-bold' : '' }}">{{ $item->nuptk ?? '-' }}</td></tr>
                        <tr><th>NIK</th><td class="{{ $isDuplicateNik ? 'text-danger fw-bold' : '' }}">{{ $item->nik ?? '-' }}</td></tr>
                        <tr><th>No. KK</th><td>{{ $item->no_kk ?? '-' }}</td></tr>
                        <tr><th>L/P</th><td>{{ $item->jk == 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
                        <tr><th>Tempat, Tgl Lahir</th><td>{{ $item->tempat_lahir }}, {{ $item->tanggal_lahir ? \Carbon\Carbon::parse($item->tanggal_lahir)->format('d/m/Y') : '-' }}</td></tr>
                        <tr><th>Agama</th><td>{{ $item->agama }}</td></tr>
                        <tr><th>Kewarganegaraan</th><td>{{ $item->kewarganegaraan }}</td></tr>
                    </table>
                </div>
            </div>

            {{-- Kepegawaian & SK --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-dark text-white py-3">
                    <i class="fas fa-file-signature me-2"></i> Riwayat Kepegawaian
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <tr><th>Status Pegawai</th><td><span class="badge bg-info text-dark">{{ $item->status_kepegawaian }}</span></td></tr>
                        <tr><th>Jenis PTK</th><td>{{ $item->jenis_ptk }}</td></tr>
                        <tr><th>Pangkat/Golongan</th><td>{{ $item->pangkat_golongan ?? '-' }}</td></tr>
                        <tr><th>SK CPNS / Tgl</th><td>{{ $item->sk_cpns ?? '-' }} / {{ $item->tanggal_cpns ?? '-' }}</td></tr>
                        <tr><th>TMT PNS</th><td>{{ $item->tmt_pns ?? '-' }}</td></tr>
                        <tr><th>SK Pengangkatan</th><td>{{ $item->sk_pengangkatan ?? '-' }}</td></tr>
                        <tr><th>TMT Pengangkatan</th><td>{{ $item->tmt_pengangkatan ?? '-' }}</td></tr>
                        <tr><th>Lembaga Pengangkat</th><td>{{ $item->lembaga_pengangkatan ?? '-' }}</td></tr>
                        <tr><th>Sumber Gaji</th><td>{{ $item->sumber_gaji ?? '-' }}</td></tr>
                        <tr><th>Tugas Tambahan</th><td>{{ $item->tugas_tambahan ?? '-' }}</td></tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN --}}
        <div class="col-lg-6">
            {{-- Alamat & Kontak --}}
            <div class="card shadow-sm mb-4 border-start border-success border-4">
                <div class="card-header bg-light py-3 fw-bold">
                    <i class="fas fa-map-marker-alt text-success me-2"></i> Kontak & Domisili
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <tr><th>Email</th><td class="text-primary">{{ $item->email ?? '-' }}</td></tr>
                        <tr><th>No. HP</th><td>{{ $item->hp ?? '-' }}</td></tr>
                        <tr><th>Telepon</th><td>{{ $item->telepon ?? '-' }}</td></tr>
                        <tr><th>Alamat Jalan</th><td>{{ $item->alamat_jalan }}</td></tr>
                        <tr><th>RT / RW</th><td>{{ $item->rt }} / {{ $item->rw }}</td></tr>
                        <tr><th>Dusun / Desa</th><td>{{ $item->nama_dusun ?? '-' }} / {{ $item->desa_kelurahan }}</td></tr>
                        <tr><th>Kecamatan / POS</th><td>{{ $item->kecamatan }} / {{ $item->kode_pos }}</td></tr>
                        <tr><th>Koordinat</th><td class="small">{{ $item->lintang }} , {{ $item->bujur }}</td></tr>
                    </table>
                </div>
            </div>

            {{-- Keluarga & Dokumen --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white py-3">
                    <i class="fas fa-users me-2"></i> Keluarga & Dokumen Lain
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <tr><th>Ibu Kandung</th><td>{{ $item->nama_ibu_kandung }}</td></tr>
                        <tr><th>Status Kawin</th><td>{{ $item->status_perkawinan }}</td></tr>
                        <tr><th>Nama Suami/Istri</th><td>{{ $item->nama_suami_istri ?? '-' }}</td></tr>
                        <tr><th>NIP Pasangan</th><td>{{ $item->nip_suami_istri ?? '-' }}</td></tr>
                        <tr><th>Pekerjaan Pasangan</th><td>{{ $item->pekerjaan_suami_istri ?? '-' }}</td></tr>
                        <tr><th>NPWP</th><td>{{ $item->npwp ?? '-' }}</td></tr>
                        <tr><th>Nama Wajib Pajak</th><td>{{ $item->nama_wajib_pajak ?? '-' }}</td></tr>
                        <tr><th>Karpeg</th><td>{{ $item->karpeg ?? '-' }}</td></tr>
                        <tr><th>Karis / Karsu</th><td>{{ $item->karis_karsu ?? '-' }}</td></tr>
                    </table>
                </div>
            </div>

            {{-- Perbankan & Lisensi --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-warning py-3 fw-bold">
                    <i class="fas fa-university me-2"></i> Keuangan & Sertifikasi
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <tr><th>Bank</th><td>{{ $item->bank ?? '-' }}</td></tr>
                        <tr><th>Nomor Rekening</th><td>{{ $item->nomor_rekening ?? '-' }}</td></tr>
                        <tr><th>A/N Rekening</th><td>{{ $item->rekening_atas_nama ?? '-' }}</td></tr>
                        {{-- SESUAI INSTRUKSI: DISET YA --}}
                        <tr><th>Lisensi Kepsek</th><td><span class="badge-fixed-ya">YA</span></td></tr>
                        <tr><th>NUKS</th><td><span class="badge-fixed-ya">YA</span></td></tr>
                        <tr><th>Diklat Pengawasan</th><td>{{ $item->diklat_kepengawasan }}</td></tr>
                        <tr><th>Keahlian Braille</th><td>{{ $item->keahlian_braille }}</td></tr>
                        <tr><th>Keahlian Isyarat</th><td>{{ $item->keahlian_bahasa_isyarat }}</td></tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection