<!DOCTYPE html>
<html lang="id">
<head>
    <!-- Copy semua <head> dari layout Anda -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') | SMKN 1 SAYUNG</title>
    
    <!-- Semua CSS dari layout Anda -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- ... semua CSS lainnya ... -->
</head>

<body>
    <div class="sidebar">
        <div class="logo-area">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
            <h5 class="fw-bold">ADMIN PANEL</h5>
        </div>

        <div class="menu-items">
            <div class="sidebar-label">Dashboard</div>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-house-door-fill"></i> <span>Dashboard</span>
            </a>
            
            <div class="sidebar-label mt-4">Data</div>
            <a href="{{ route('guru.index') }}" class="{{ request()->routeIs('guru.*') ? 'active' : '' }}">
                <i class="bi bi-person-badge-fill"></i> <span>Guru</span>
            </a>
            <a href="{{ route('tenaga-kependidikan.index') }}" class="{{ request()->routeIs('tenaga-kependidikan.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i> <span>Tenaga Kependidikan</span>
            </a>
            <a href="{{ route('peserta-didik.index') }}" class="{{ request()->routeIs('peserta-didik.*') ? 'active' : '' }}">
                <i class="bi bi-mortarboard-fill"></i> <span>Peserta Didik</span>
            </a>
        </div>

        <div class="sidebar-bottom">
            <div class="sidebar-label">Akun</div>
            <form method="POST" action="{{ route('admin.logout') }}" class="logout-btn">
                @csrf
                <button type="submit" style="border: none; background: none; width: 100%; text-align: left; cursor: pointer;" 
                        onclick="return confirm('Yakin logout?')">
                    <i class="bi bi-box-arrow-right"></i> <span>Logout ({{ Auth::guard('admin')->user()->username }})</span>
                </button>
            </form>
        </div>
    </div>

    <div class="main">
        @yield('content')
    </div>

    <!-- Semua script dari layout Anda -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
