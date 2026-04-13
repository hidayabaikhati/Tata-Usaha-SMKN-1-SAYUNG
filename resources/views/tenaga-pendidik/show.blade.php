@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<style>
    .card { border: none; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.08); margin-bottom: 1.5rem; }
    .card-header { font-size: 0.8rem; letter-spacing: 1px; text-transform: uppercase; border-bottom: none; }
    .table th { width: 45%; background-color: #fcfcfc; color: #495057; font-weight: 600; font-size: 0.8rem; vertical-align: middle; border-right: 1px solid #eee; }
    .table td { font-size: 0.8rem; vertical-align: middle; color: #333; }
    
    /* Highlight Ganda */
    .is-duplicate { background-color: #fff5f5 !important; }
    .is-duplicate th { background-color: #fee2e2 !important; color: #dc2626 !important; border-right: 1px solid #fecaca; }
    .text-dupe { font-size: 0.65rem; color: #dc3545; font-weight: bold; display: block; margin-top: 2px; }

    /* Badge Area */
    .dupe-badge-container { display: flex; flex-wrap: wrap; gap: 4px; margin-top: 8px; max-height: 120px; overflow-y: auto; }
    .badge-field { background: #fff; color: #dc3545; border: 1px solid #dc3545; padding: 2px 8px; border-radius: 4px; font-size: 0.65rem; font-weight: 700; }

    /* Ikon Lonceng/Peringatan (Diam, tidak bergoyang) */
    .animate-bell { display: inline-block; cursor: help; }

    @media print { .d-print-none { display: none !important; } .card { box-shadow: none; border: 1px solid #ddd; } }
</style>

<div class="container-fluid py-4">

@php
    // Logika Deteksi Semua Kolom Ganda
    $tableName = $item->getTable();
    $allColumns = \Illuminate\Support\Facades\Schema::getColumnListing($tableName);
    $excludeFields = ['id', 'created_at', 'updated_at', 'is_new_duplicate', 'lintang', 'bujur'];
    
    $dupeFound = [];
    foreach($allColumns as $field) {
        if (in_array($field, $excludeFields)) continue;
        $val = trim($item->$field);
        if(!empty($val) && $val != '-' && $val != '0' && $val != 'Tidak') {
            $exists = \Illuminate\Support\Facades\DB::table($tableName)
                ->where($field, $val)->where('id', '!=', $item->id)->exists();
            if($exists) { $dupeFound[] = $field; }
        }
    }
    
    // Fungsi Helper Lokal
    if (!function_exists('rowStyle')) {
        function rowStyle($field, $list) { return in_array($field, $list) ? 'class="is-duplicate"' : ''; }
    }
    if (!function_exists('rowBadge')) {
        function rowBadge($field, $list) { 
            return in_array($field, $list) ? '<span class="text-dupe"><i class="bi bi-exclamation-circle-fill"></i> GANDA</span>' : ''; 
        }
    }

    // Penentuan Konteks Route
    $isGuru = Request::is('*guru*');
    $entity = $isGuru ? 'guru' : 'tenaga-kependidikan';
@endphp

{{-- Alert Peringatan Jika Ada Data Ganda --}}
@if(count($dupeFound) > 0)
<div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4 d-print-none">
    <div class="d-flex">
        <div class="animate-bell me-3"><i class="bi bi-shield-lock-fill fs-2"></i></div>
        <div>
            <h6 class="fw-bold mb-1">DATA TERDETEKSI GANDA ({{ count($dupeFound) }} KOLOM)</h6>
            <div class="dupe-badge-container">
                @foreach($dupeFound as $df) <span class="badge-field">{{ strtoupper(str_replace('_', ' ', $df)) }}</span> @endforeach
            </div>
        </div>
    </div>
</div>
@endif

{{-- Header Halaman --}}
<div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
    <div>
        <h3 class="fw-bold text-primary mb-0">{{ $item->nama }}</h3>
        <span class="text-muted small">NUPTK: {{ $item->nuptk ?? '-' }} | NIP: {{ $item->nip ?? '-' }}</span>
    </div>
    
    <div class="d-print-none d-flex gap-2">
        
        {{-- TOMBOL EDIT BEBAS DIAKSES PUBLIK (TANPA LOGIN) --}}
        <a href="{{ route($entity . '.edit', $item->id) }}" class="btn btn-warning btn-sm rounded-pill px-4 shadow-sm fw-bold d-flex align-items-center">
            <i class="bi bi-pencil-square me-2"></i> Edit Data
        </a>
        
        {{-- TOMBOL CETAK --}}
        <button onclick="window.print()" class="btn btn-success btn-sm rounded-pill px-3 shadow-sm d-flex align-items-center">
            <i class="bi bi-printer me-1"></i> Cetak
        </button>
        
        {{-- TOMBOL KEMBALI --}}
        <a href="{{ route($entity . '.index') }}" class="btn btn-light btn-sm rounded-pill px-3 border d-flex align-items-center">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    {{-- KOLOM KIRI --}}
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-primary text-white py-2 fw-bold small">Identitas Pokok</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <tr {!! rowStyle('nama', $dupeFound) !!}><th>Nama Lengkap</th><td>{{ $item->nama }} {!! rowBadge('nama', $dupeFound) !!}</td></tr>
                    <tr {!! rowStyle('nuptk', $dupeFound) !!}><th>NUPTK</th><td>{{ $item->nuptk }} {!! rowBadge('nuptk', $dupeFound) !!}</td></tr>
                    <tr {!! rowStyle('nik', $dupeFound) !!}><th>NIK</th><td>{{ $item->nik }} {!! rowBadge('nik', $dupeFound) !!}</td></tr>
                    <tr {!! rowStyle('jk', $dupeFound) !!}><th>Jenis Kelamin</th><td>{{ $item->jk == 'L' ? 'Laki-laki' : 'Perempuan' }} {!! rowBadge('jk', $dupeFound) !!}</td></tr>
                    <tr {!! rowStyle('tempat_lahir', $dupeFound) !!}><th>Tempat Lahir</th><td>{{ $item->tempat_lahir }} {!! rowBadge('tempat_lahir', $dupeFound) !!}</td></tr>
                    <tr {!! rowStyle('tanggal_lahir', $dupeFound) !!}><th>Tgl Lahir</th><td>{{ $item->tanggal_lahir }} {!! rowBadge('tanggal_lahir', $dupeFound) !!}</td></tr>
                    <tr {!! rowStyle('nama_ibu_kandung', $dupeFound) !!}><th>Ibu Kandung</th><td>{{ $item->nama_ibu_kandung }} {!! rowBadge('nama_ibu_kandung', $dupeFound) !!}</td></tr>
                    <tr {!! rowStyle('agama', $dupeFound) !!}><th>Agama</th><td>{{ $item->agama }} {!! rowBadge('agama', $dupeFound) !!}</td></tr>
                    <tr {!! rowStyle('kewarganegaraan', $dupeFound) !!}><th>Warga Negara</th><td>{{ $item->kewarganegaraan }} {!! rowBadge('kewarganegaraan', $dupeFound) !!}</td></tr>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-dark text-white py-2 fw-bold small">Data Kepegawaian</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <tr {!! rowStyle('nip', $dupeFound) !!}><th>NIP</th><td>{{ $item->nip }} {!! rowBadge('nip', $dupeFound) !!}</td></tr>
                    <tr {!! rowStyle('status_kepegawaian', $dupeFound) !!}><th>Status</th><td>{{ $item->status_kepegawaian }} {!! rowBadge('status_kepegawaian', $dupeFound) !!}</td></tr>
                    <tr {!! rowStyle('jenis_ptk', $dupeFound) !!}><th>Jenis PTK</th><td>{{ $item->jenis_ptk }} {!! rowBadge('jenis_ptk', $dupeFound) !!}</td></tr>
                    <tr {!! rowStyle('pangkat_golongan', $dupeFound) !!}><th>Pangkat/Gol</th><td>{{ $item->pangkat_golongan }} {!! rowBadge('pangkat_golongan', $dupeFound) !!}</td></tr>
                    <tr {!! rowStyle('sk_cpns', $dupeFound) !!}><th>SK CPNS</th><td>{{ $item->sk_cpns }} {!! rowBadge('sk_cpns', $dupeFound) !!}</td></tr>
                    <tr {!! rowStyle('tanggal_cpns', $dupeFound) !!}><th>Tgl CPNS</th><td>{{ $item->tanggal_cpns }} {!! rowBadge('tanggal_cpns', $dupeFound) !!}</td></tr>
                    <tr {!! rowStyle('sk_pengangkatan', $dupeFound) !!}><th>SK Pengangkatan</th><td>{{ $item->sk_pengangkatan }} {!! rowBadge('sk_pengangkatan', $dupeFound) !!}</td></tr>
                    <tr {!! rowStyle('tmt_pengangkatan', $dupeFound) !!}><th>TMT Pengangkatan</th><td>{{ $item->tmt_pengangkatan }} {!! rowBadge('tmt_pengangkatan', $dupeFound) !!}</td></tr>
                    <tr {!! rowStyle('lembaga_pengangkatan', $dupeFound) !!}><th>Lembaga Pengangkat</th><td>{{ $item->lembaga_pengangkatan }} {!! rowBadge('lembaga_pengangkatan', $dupeFound) !!}</td></tr>
                    <tr {!! rowStyle('tmt_pns', $dupeFound) !!}><th>TMT PNS</th><td>{{ $item->tmt_pns }} {!! rowBadge('tmt_pns', $dupeFound) !!}</td></tr>
                    <tr {!! rowStyle('sumber_gaji', $dupeFound) !!}><th>Sumber Gaji</th><td>{{ $item->sumber_gaji }} {!! rowBadge('sumber_gaji', $dupeFound) !!}</td></tr>
                </table>
            </div>
        </div>
    </div>

    {{-- KOLOM KANAN --}}
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-success text-white py-2 fw-bold small">Alamat & Kontak</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <tr {!! rowStyle('alamat_jalan', $dupeFound) !!}><th>Alamat</th><td>{{ $item->alamat_jalan }} {!! rowBadge('alamat_jalan', $dupeFound) !!}</td></tr>
                    <tr {!! rowStyle('rt', $dupeFound) !!}><th>RT / RW</th><td>{{ $item->rt }} / {{ $item->rw }} {!! rowBadge('rt', $dupeFound) !!}</td></tr>
                    <tr {!! rowStyle('nama_dusun', $dupeFound) !!}><th>Dusun</th><td>{{ $item->nama_dusun }} {!! rowBadge('nama_dusun', $dupeFound) !!}</td></tr>
                    <tr {!! rowStyle('desa_kelurahan', $dupeFound) !!}><th>Desa/Kel</th><td>{{ $item->desa_kelurahan }} {!! rowBadge('desa_kelurahan', $dupeFound) !!}</td></tr>
                    <tr {!! rowStyle('kecamatan', $dupeFound) !!}><th>Kecamatan</th><td>{{ $item->kecamatan }} {!! rowBadge('kecamatan', $dupeFound) !!}</td></tr>
                    <tr {!! rowStyle('kode_pos', $dupeFound) !!}><th>Kode Pos</th><td>{{ $item->kode_pos }} {!! rowBadge('kode_pos', $dupeFound) !!}</td></tr>
                    <tr {!! rowStyle('hp', $dupeFound) !!}><th>No. HP</th><td>{{ $item->hp }} {!! rowBadge('hp', $dupeFound) !!}</td></tr>
                    <tr {!! rowStyle('email', $dupeFound) !!}><th>Email</th><td>{{ $item->email }} {!! rowBadge('email', $dupeFound) !!}</td></tr>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-warning text-dark py-2 fw-bold small">Keluarga & Finansial</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <tr {!! rowStyle('status_perkawinan', $dupeFound) !!}><th>Status Nikah</th><td>{{ $item->status_perkawinan }} {!! rowBadge('status_perkawinan', $dupeFound) !!}</td></tr>
                    <tr {!! rowStyle('nama_suami_istri', $dupeFound) !!}><th>Suami/Istri</th><td>{{ $item->nama_suami_istri }} {!! rowBadge('nama_suami_istri', $dupeFound) !!}</td></tr>
                    <tr {!! rowStyle('pekerjaan_suami_istri', $dupeFound) !!}><th>Pekerjaan Pasangan</th><td>{{ $item->pekerjaan_suami_istri }} {!! rowBadge('pekerjaan_suami_istri', $dupeFound) !!}</td></tr>
                    <tr {!! rowStyle('npwp', $dupeFound) !!}><th>NPWP</th><td>{{ $item->npwp }} {!! rowBadge('npwp', $dupeFound) !!}</td></tr>
                    <tr {!! rowStyle('nuks', $dupeFound) !!}><th>NUKS</th><td>{{ $item->nuks ?? '-' }} {!! rowBadge('nuks', $dupeFound) !!}</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>

</div>

@endsection




































