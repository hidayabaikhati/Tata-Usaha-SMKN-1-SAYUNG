@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<div class="container-fluid py-4" style="background-color: #f4f7f6; min-height: 100vh;">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">{{ $title }}</h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                  
                    <li class="breadcrumb-item active" aria-current="page">Manajemen Peserta Didik</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            
            {{-- TOMBOL TAMBAH DATA (Hanya Muncul untuk Admin) --}}
            @auth('admin')
            <a href="{{ route('peserta-didik.create') }}" class="btn btn-primary shadow-sm rounded-pill px-4">
                <i class="fas fa-plus-circle me-2"></i>Tambah Data
            </a>
            @endauth

            {{-- TOMBOL IMPOR CSV --}}
            <button type="button" class="btn btn-success shadow-sm rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="fas fa-file-import me-2"></i>Impor CSV Dapodik
            </button>
            
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
            <div class="d-flex align-items-center">
                <div class="avatar-sm bg-success rounded-circle d-flex align-items-center justify-content-center text-white me-3">
                    <i class="fas fa-check"></i>
                </div>
                <div>
                    <strong class="d-block">Berhasil!</strong>
                    <span class="small">{{ session('success') }}</span>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
            <div class="d-flex align-items-center">
                <div class="avatar-sm bg-danger rounded-circle d-flex align-items-center justify-content-center text-white me-3">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div>
                    <strong class="d-block">Terjadi Kesalahan!</strong>
                    <span class="small">{{ session('error') }}</span>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body p-4">
            <form action="{{ route('peserta-didik.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted">Cari Nama / NISN</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Ketik nama atau NISN..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted">Filter Rombel</label>
                    <select name="rombel" class="form-select">
                        <option value="">Semua Rombel</option>
                        @foreach($rombels ?? [] as $rombel)
                            <option value="{{ $rombel }}" {{ request('rombel') == $rombel ? 'selected' : '' }}>{{ $rombel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100 rounded-3">
                        <i class="fas fa-filter me-2"></i>Filter
                    </button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('peserta-didik.index') }}" class="btn btn-light w-100 rounded-3 border">
                        <i class="fas fa-redo me-2"></i>Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold text-primary">
                <i class="fas fa-list me-2"></i>Daftar Siswa SMKN 1 Sayung
            </h6>
            <span class="badge bg-light text-dark border rounded-pill">Total: {{ $pesertaDidiks->total() }} Siswa</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr class="text-secondary small fw-bold">
                            <th class="ps-4 py-3 text-center" width="70">NO</th>
                            <th>IDENTITAS SISWA</th>
                            <th>NISN</th>
                            <th class="text-center">GENDER</th>
                            <th>ROMBEL</th>
                            <th class="text-center pe-4">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pesertaDidiks as $index => $siswa)
                        @php
                            $statusDuplikat = $siswa->is_duplicate ?? $siswa->is_new_duplicate ?? false;
                        @endphp
                        <tr class="{{ $statusDuplikat ? 'bg-duplicate' : '' }}">
                            <td class="ps-4 text-center">
                                <span class="text-muted small fw-bold">
                                    {{ ($pesertaDidiks->currentPage() - 1) * $pesertaDidiks->perPage() + $loop->iteration }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm me-3 {{ $statusDuplikat ? 'bg-danger shadow-danger' : 'bg-primary' }} rounded-circle d-flex align-items-center justify-content-center text-white fw-bold shadow-sm">
                                        {{ substr($siswa->nama, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark mb-0">
                                            {{ $siswa->nama }}
                                            @if($statusDuplikat)
                                                <i class="fas fa-bell text-danger ms-1 animate-ring" title="Data NISN Duplikat"></i>
                                            @endif
                                        </div>
                                        <div class="text-muted" style="font-size: 0.75rem;">
                                            <i class="far fa-id-badge me-1"></i>NIPD: {{ $siswa->nipd ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td><code class="text-dark bg-light px-2 py-1 rounded">{{ $siswa->nisn ?? 'N/A' }}</code></td>
                            <td class="text-center">
                                @if(strtoupper($siswa->jk) == 'L')
                                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3">Laki-laki</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger rounded-pill px-3">Perempuan</span>
                                @endif
                            </td>
                            <td>
                                <span class="fw-semibold text-dark"><i class="fas fa-door-open text-success me-2"></i>{{ $siswa->rombel_saat_ini ?? '-' }}</span>
                            </td>
                            <td class="text-center pe-4">
                                <div class="d-flex gap-2 justify-content-center align-items-center">
                                    <a href="{{ route('peserta-didik.show', $siswa->id) }}" class="btn btn-sm btn-white border shadow-sm rounded-pill px-3 hover-primary">
                                        <i class="fas fa-eye text-primary me-1"></i> Profil
                                    </a>

                                    {{-- TOMBOL HAPUS (Hanya Admin) --}}
                                    @auth('admin')
                                    <form action="{{ route('peserta-didik.destroy', $siswa->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger shadow-sm rounded-pill px-3">
                                            <i class="fas fa-trash-alt me-1"></i> 
                                        </button>
                                    </form>
                                    @endauth

                                    @if($statusDuplikat)
                                        <span class="badge bg-danger rounded-pill d-flex align-items-center px-2" style="font-size: 0.65rem; height: 24px;">
                                            DUPLIKAT
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <img src="https://illustrations.popsy.co/gray/data-report.svg" alt="Empty" style="width: 150px;" class="mb-3">
                                <p class="text-muted">Data peserta didik tidak ditemukan atau masih kosong.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white py-3 border-top">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <p class="small text-muted mb-0">
                    Menampilkan {{ $pesertaDidiks->firstItem() ?? 0 }} sampai {{ $pesertaDidiks->lastItem() ?? 0 }} dari {{ $pesertaDidiks->total() }} data
                </p>
                <div class="pagination-custom">
                    {{ $pesertaDidiks->appends(request()->input())->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL IMPORT --}}
<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-bottom-0 pt-4 px-4">
                <h5 class="modal-title fw-bold"><i class="fas fa-file-csv text-success me-2"></i>Impor Data Dapodik</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('peserta-didik.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="alert alert-warning small border-0 rounded-3 mb-4">
                        <i class="fas fa-info-circle me-2"></i><strong>PENTING:</strong> Gunakan file CSV hasil unduhan Dapodik. Sistem akan mendeteksi NISN yang sama dan menandainya dengan ikon lonceng merah.
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Pilih File CSV (.csv)</label>
                        <input type="file" name="file" class="form-control" accept=".csv, .txt" required>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pb-4 px-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">Mulai Proses Impor</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .avatar-sm { width: 40px; height: 40px; font-size: 1rem; transition: transform 0.2s; }
    .bg-primary-subtle { background-color: rgba(13, 110, 253, 0.1); }
    .bg-danger-subtle { background-color: rgba(220, 53, 69, 0.1); }
    .bg-duplicate { background-color: #fff8f8 !important; }
    .shadow-danger { box-shadow: 0 0 8px rgba(220, 53, 69, 0.4); }
    
    .table thead th { font-size: 0.75rem; text-transform: uppercase; font-weight: 800; letter-spacing: 0.5px; border-top: none; }
    .btn-white { background: #fff; color: #444; border: 1px solid #dee2e6; }
    .hover-primary:hover { background-color: #f0f7ff !important; border-color: #0d6efd !important; }
    
    /* Animasi Lonceng Bergetar */
    .animate-ring {
        display: inline-block;
        animation: ring 2s ease infinite;
    }
    @keyframes ring {
        0% { transform: rotate(0); }
        5% { transform: rotate(20deg); }
        10% { transform: rotate(-20deg); }
        15% { transform: rotate(15deg); }
        20% { transform: rotate(-15deg); }
        25% { transform: rotate(0); }
        100% { transform: rotate(0); }
    }

    .alert { animation: slideDown 0.5s ease-out; }
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection