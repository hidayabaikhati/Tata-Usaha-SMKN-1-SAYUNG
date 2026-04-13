@extends('layouts.app') {{-- Sesuaikan dengan nama layout sidebar Anda --}}

{{-- LOGIKA PENGECEKAN GUARD --}}
@php
    $user = null;
    $role = 'Pegawai';

    // Cek apakah yang login adalah Guru
    if (Auth::guard('guru')->check()) {
        $user = Auth::guard('guru')->user();
        $role = 'Guru';
    } 
    // Cek apakah yang login adalah Tendik
    elseif (Auth::guard('tendik')->check()) {
        $user = Auth::guard('tendik')->user();
        $role = 'Tenaga Kependidikan';
    }
@endphp

@section('content')
<div class="container-fluid">
    
    <div class="card shadow-sm mb-4" style="border-radius: 15px; border-left: 5px solid #0d6efd;">
        <div class="card-body">
            <h2 class="text-primary font-weight-bold">Selamat Datang di Portal TU</h2>
            <p class="text-muted" style="font-size: 1.1rem;">Sistem Informasi Manajemen SMK Negeri 1 Sayung</p>
            <span class="badge bg-primary px-3 py-2" style="font-size: 0.9rem;">Mode: {{ $role }}</span>
        </div>
    </div>

    <div class="card shadow-sm" style="border-radius: 10px; overflow: hidden;">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Dashboard Pegawai SKANSAY</h4>
        </div>
        <div class="card-body">
            
            <h5>Selamat Datang, <strong>{{ $user->nama ?? 'Pengguna' }}</strong>!</h5>
            <p>Anda berhasil masuk ke sistem portal sekolah.</p>
            <hr>
            
            <div class="row">
                <div class="col-md-5">
                    <div class="card bg-success text-white mt-3" style="border-radius: 10px;">
                        <div class="card-body">
                            <h6 class="card-title"><i class="bi bi-person-badge me-2"></i>NUPTK Pegawai</h6>
                            <h3 class="font-weight-bold mb-0">{{ $user->nuptk ?? 'Belum memiliki NUPTK' }}</h3>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card bg-info text-white mt-3" style="border-radius: 10px;">
                        <div class="card-body">
                            <h6 class="card-title"><i class="bi bi-briefcase me-2"></i>Status Peran</h6>
                            <h3 class="font-weight-bold mb-0">{{ $role }}</h3>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection