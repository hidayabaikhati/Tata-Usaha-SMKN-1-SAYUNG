@extends('layouts.app')

@section('content')
<div class="container-fluid d-flex align-items-center justify-content-center" style="min-height: 80vh;">
    <div class="row w-100">
        <div class="col-12 text-center">
            <div class="logo-hero mb-4">
                <img src="{{ asset('images/logo.png') }}" alt="Logo SMKN 1 Sayung" 
                     class="img-fluid animate-fade-in" 
                     style="max-width: 220px; filter: drop-shadow(0 10px 20px rgba(30, 64, 175, 0.2));">
            </div>

            <div class="welcome-text animate-slide-up">
                <h1 class="display-4 fw-bold text-primary mb-2">Selamat Datang</h1>
                <h2 class="h3 fw-light text-secondary">Web Tata Usaha Sekolah</h2>
                <div class="d-flex justify-content-center">
                    <hr class="my-4" style="width: 150px; border-top: 5px solid var(--brand-blue); border-radius: 10px; opacity: 1;">
                </div>
                <p class="lead text-muted mx-auto" style="max-width: 600px;">
                    SMK Negeri 1 Sayung - Unggul, Terampil, Mandiri.
                </p>
            </div>
        </div>
    </div>
</div>

<style>
    /* Animasi Halus Saat Halaman Dibuka */
    .animate-fade-in {
        animation: fadeIn 1.2s ease-out;
    }

    .animate-slide-up {
        animation: slideUp 1s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes slideUp {
        from { 
            opacity: 0;
            transform: translateY(30px);
        }
        to { 
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Penyesuaian Responsif */
    @media (max-width: 768px) {
        .display-4 {
            font-size: 2.5rem;
        }
        .logo-hero img {
            max-width: 150px;
        }
    }
</style>
@endsection