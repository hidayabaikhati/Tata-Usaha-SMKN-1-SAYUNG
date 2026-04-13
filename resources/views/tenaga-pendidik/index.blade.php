@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<style>
    /* Style untuk baris yang terdeteksi ganda */
    .bg-row-alert { background-color: #fff5f5 !important; border-left: 5px solid #dc3545 !important; }
    
    /* Badge & Grouping (TANPA ANIMASI BERGOYANG) */
    .btn-duplikat-solid { background-color: #dc3545; color: white !important; padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: bold; display: inline-flex; align-items: center; gap: 5px; cursor: help; }
    .badge-aman { background-color: #f8f9fa; color: #198754; border: 1px solid #e9ecef; padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; display: inline-flex; align-items: center; gap: 5px;}
    .btn-action-group { display: flex; gap: 5px; justify-content: center; align-items: center; }
    
    /* Filter Card Style */
    .filter-card { background: #fff; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border: none; }
    .form-control, .form-select { border-radius: 8px; padding: 10px 15px; border: 1px solid #e0e0e0; font-size: 0.9rem; }
    .btn-filter-primary { background-color: #0d6efd; color: white; border-radius: 8px; padding: 10px 25px; font-weight: bold; border: none; }
    .btn-filter-primary:hover { background-color: #0b5ed7; color: white; }
    .btn-reset { background-color: #f8f9fa; color: #333; border-radius: 8px; padding: 10px 20px; border: 1px solid #e0e0e0; text-decoration: none; font-size: 0.9rem; }

    /* Tombol Impor CSV */
    .btn-import-csv { background-color: #198754; color: white !important; border-radius: 30px; padding: 10px 25px; font-weight: bold; border: none; display: inline-flex; align-items: center; gap: 8px; transition: 0.3s; }
    .btn-import-csv:hover { background-color: #157347; box-shadow: 0 4px 8px rgba(0,0,0,0.1); transform: translateY(-1px); }
</style>

<div class="container-fluid py-4">
    
    {{-- ALERT NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- HEADER & TOMBOL AKSI --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1 text-dark">{{ $title ?? 'Daftar Pegawai' }}</h2>
            <p class="text-muted mb-0">Manajemen Data Pendidik dan Tenaga Kependidikan</p>
        </div>
        
        <div class="d-flex gap-2">
            {{-- Tombol Tambah HANYA untuk Admin --}}
            @if(Auth::guard('admin')->check())
                @php $createRoute = Request::is('*guru*') ? 'guru.create' : 'tenaga-kependidikan.create'; @endphp
                <a href="{{ route($createRoute) }}" class="btn btn-primary fw-bold rounded-pill px-4 shadow-sm d-flex align-items-center">
                    <i class="bi bi-plus-lg me-2"></i> Tambah Data
                </a>
            @endif

            {{-- Tombol Impor CSV (DAPAT DIAKSES SEMUA ORANG/PUBLIK) --}}
            <button type="button" class="btn btn-import-csv shadow-sm" data-bs-toggle="modal" data-bs-target="#importCsvModal">
                <i class="bi bi-file-earmark-arrow-up-fill fs-5"></i> Impor CSV
            </button>
        </div>
    </div>

    {{-- BOX FILTER --}}
    <div class="card filter-card mb-4">
        <div class="card-body p-4">
            <form action="{{ url()->current() }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label fw-bold text-secondary small">Cari Nama / NIP / NUPTK</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Ketik nama..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold text-secondary small">Filter Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="PNS" {{ request('status') == 'PNS' ? 'selected' : '' }}>PNS</option>
                        <option value="PPPK" {{ request('status') == 'PPPK' ? 'selected' : '' }}>PPPK</option>
                        <option value="Honor Daerah" {{ request('status') == 'Honor Daerah' ? 'selected' : '' }}>Honor Daerah</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-filter-primary flex-grow-1">
                        <i class="bi bi-funnel-fill me-2"></i> Filter
                    </button>
                    <a href="{{ url()->current() }}" class="btn btn-reset d-flex align-items-center justify-content-center">
                        <i class="bi bi-arrow-clockwise me-1"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- TABEL DATA --}}
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-center py-3" width="5%">No</th>
                            <th width="25%">Nama & Biodata</th>
                            <th width="25%">Identitas Pegawai</th>
                            <th width="15%">Info Kontak</th>
                            <th class="text-center" width="10%">Keterangan</th>
                            <th class="text-center" width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $isAdmin = Auth::guard('admin')->check();
                            $isHalamanGuru = Request::is('*guru*');
                            $entity = $isHalamanGuru ? 'guru' : 'tenaga-kependidikan';
                            
                            $loggedInUserId = null;
                            if(Auth::guard('guru')->check()) $loggedInUserId = Auth::guard('guru')->id();
                            elseif(Auth::guard('tendik')->check()) $loggedInUserId = Auth::guard('tendik')->id();
                        @endphp

                        @forelse($tendiks as $key => $item)
                            @php
                                $showAlert = (bool) $item->is_new_duplicate;
                                
                                // LOGIKA IZIN EDIT: Admin atau Pemilik Data
                                $isPemilik = (Auth::guard('guru')->check() && $isHalamanGuru && $item->id == $loggedInUserId) 
                                          || (Auth::guard('tendik')->check() && !$isHalamanGuru && $item->id == $loggedInUserId);
                                
                                $canModify = $isAdmin || $isPemilik;
                            @endphp

                            <tr class="{{ $showAlert ? 'bg-row-alert' : '' }}">
                                <td class="text-center text-muted small">{{ $tendiks->firstItem() + $key }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $item->nama }}</div>
                                    <small class="text-muted">{{ $item->jk == 'L' ? 'Laki-laki' : 'Perempuan' }} • {{ $item->tanggal_lahir }}</small>
                                </td>
                                <td>
                                    <div class="d-flex flex-column small">
                                        @if($item->nuptk)
                                            <span class="text-primary fw-bold"><i class="bi bi-card-list me-1"></i>NUPTK: {{ $item->nuptk }}</span>
                                        @endif
                                        <span><strong>NIP:</strong> {{ $item->nip ?? '-' }}</span>
                                        <span class="text-muted"><strong>NIK:</strong> {{ $item->nik ?? '-' }}</span>
                                    </div>
                                </td>
                                <td>
                                    <small class="d-block text-dark"><i class="bi bi-phone me-1"></i>{{ $item->hp ?? '-' }}</small>
                                    <span class="badge bg-light text-primary border border-primary mt-1" style="font-size:0.65rem">{{ $item->status_kepegawaian }}</span>
                                </td>
                                <td class="text-center">
                                    @if($showAlert)
                                        {{-- Ikon Ganda Diam (Tanpa Animasi) --}}
                                        <div class="btn-duplikat-solid shadow-sm" title="Data terdeteksi ganda">
                                            <i class="bi bi-exclamation-triangle-fill"></i> GANDA
                                        </div>
                                    @else
                                        <span class="badge-aman"><i class="bi bi-check-circle-fill"></i> Aman</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="btn-action-group">
                                        <a href="{{ route($entity.'.show', $item->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Detail</a>
                                        
                                        @if($canModify)
                                            {{-- MENGUBAH ROUTE EDIT MENJADI EDIT-ADMIN AGAR MENDAPATKAN FULL ACCESS --}}
                                            <a href="{{ route($entity . '.edit-admin', $item->id) }}" class="btn btn-sm btn-warning rounded-pill px-2" title="Edit Data Full">
                                                <i class="bi bi-pencil-square text-dark"></i>
                                            </a>
                                            
                                            {{-- Tombol Hapus tetap HANYA untuk Admin --}}
                                            @if($isAdmin)
                                            <form action="{{ route($entity . '.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')" class="d-inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger rounded-pill px-2" title="Hapus Data"><i class="bi bi-trash"></i></button>
                                            </form>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-5 text-muted">Data tidak ditemukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="px-4 py-3 border-top d-flex justify-content-between align-items-center bg-white">
                <small class="text-muted">Menampilkan {{ $tendiks->firstItem() ?? 0 }} - {{ $tendiks->lastItem() ?? 0 }} dari {{ $tendiks->total() }} data</small>
                <div>{{ $tendiks->withQueryString()->links() }}</div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL IMPORT CSV (BISA DIAKSES PUBLIK) --}}
<div class="modal fade" id="importCsvModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        @php $importRoute = Request::is('*guru*') ? 'guru.import' : 'tenaga-kependidikan.import'; @endphp
        <form action="{{ route($importRoute) }}" method="POST" enctype="multipart/form-data" class="modal-content border-0 shadow-lg rounded-4">
            @csrf
            <div class="modal-header bg-success text-white border-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-file-earmark-arrow-up me-2"></i>Impor Data CSV</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-warning small border-0 rounded-3 mb-3">
                    <i class="bi bi-info-circle-fill me-2"></i> Gunakan file CSV standar. Sistem akan mendeteksi data ganda berdasarkan nama secara otomatis.
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Pilih File CSV/TXT</label>
                    <input type="file" name="file" class="form-control rounded-pill" accept=".csv, .txt" required>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="submit" class="btn btn-success rounded-pill w-100 fw-bold py-2 shadow-sm">Mulai Proses Impor</button>
            </div>
        </form>
    </div>
</div>

@endsection