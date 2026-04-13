@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow border-0 rounded-4">
        <div class="card-header bg-warning py-3">
            <h5 class="mb-0 fw-bold">Edit Data Terbatas</h5>
        </div>
        <div class="card-body">

            {{-- 1. TAMPILKAN PESAN SUKSES --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Berhasil!</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- 2. TAMPILKAN PESAN ERROR VALIDASI --}}
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Gagal menyimpan!</strong> Periksa kembali isian Anda:
                    <ul class="mb-0 mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Form Action --}}
            <form action="{{ request()->is('*guru*') ? route('guru.update', $item->id) : route('tenaga-kependidikan.update', $item->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" value="{{ old('nama', $item->nama) }}" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $item->email) }}">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">No. HP</label>
                        <input type="text" name="hp" class="form-control" value="{{ old('hp', $item->hp) }}">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Alamat Jalan</label>
                        <input type="text" name="alamat_jalan" class="form-control" value="{{ old('alamat_jalan', $item->alamat_jalan) }}">
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label class="form-label">NIP (Read-Only)</label>
                        <input type="text" class="form-control bg-light" value="{{ $item->nip }}" readonly>
                    </div>
                </div>
                
                <hr>
                <div class="text-end">
                    <a href="{{ url()->previous() }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection