<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | SMKN 1 SAYUNG</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-dark: #0f172a;
            --brand-blue: #2563eb;
            --brand-light: #dbeafe;
            --bg-main: #f0f4ff;
            --sidebar-grad: linear-gradient(180deg, #1e40af 0%, #1e3a8a 100%);
        }

        body {
            background-color: var(--bg-main);
            font-family: 'Poppins', sans-serif;
            margin: 0;
            color: #1e293b;
        }

        /* SIDEBAR */
        .sidebar {
            width: 280px;
            height: 100vh;
            position: fixed;
            background: var(--sidebar-grad);
            color: white;
            padding: 35px 20px;
            display: flex;
            flex-direction: column;
            box-shadow: 10px 0 30px rgba(30, 64, 175, 0.1);
            z-index: 1000;
        }

        .logo-area {
            text-align: center;
            padding-bottom: 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
        }

        .logo-area img {
            width: 75px;
            margin-bottom: 15px;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2));
        }

        .logo-area h5 {
            font-size: 1.1rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            margin: 0;
        }

        .menu-items {
            margin-top: 50px;
        }

        .sidebar-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.5);
            margin-bottom: 12px;
            margin-left: 15px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .sidebar a, .sidebar button.nav-link-btn {
            color: rgba(255, 255, 255, 0.8);
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 14px 18px;
            text-decoration: none;
            border-radius: 12px;
            margin-bottom: 8px;
            transition: all 0.3s;
            font-size: 14px;
            width: 100%;
            border: none;
            background: transparent;
            text-align: left;
        }

        .sidebar a i, .sidebar button.nav-link-btn i {
            font-size: 1.25rem;
        }

        .sidebar a:hover, .sidebar button.nav-link-btn:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(8px);
        }

        .sidebar a.active {
            background: white;
            color: var(--brand-blue);
            font-weight: 600;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logout-btn {
            color: #fecaca !important;
        }

        .logout-btn:hover {
            background: rgba(239, 68, 68, 0.2) !important;
            color: #ffffff !important;
        }

        /* MAIN */
        .main {
            margin-left: 280px;
            padding: 40px;
            min-height: 100vh;
        }

        .welcome-box {
            background: linear-gradient(90deg, #ffffff 0%, #f8faff 100%);
            padding: 35px;
            border-radius: 24px;
            box-shadow: 0 15px 35px -5px rgba(30, 64, 175, 0.05);
            border-left: 6px solid var(--brand-blue);
            margin-bottom: 35px;
            position: relative;
            overflow: hidden;
        }

        .welcome-box::after {
            content: "";
            position: absolute;
            right: -50px;
            top: -50px;
            width: 150px;
            height: 150px;
            background: var(--brand-light);
            border-radius: 50%;
            opacity: 0.3;
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .sidebar {
                width: 85px;
                padding: 25px 12px;
            }

            .sidebar span,
            .logo-area h5,
            .sidebar-label {
                display: none;
            }

            .main {
                margin-left: 85px;
                padding: 25px;
            }

            .sidebar a, .sidebar button.nav-link-btn {
                justify-content: center;
                padding: 18px;
            }

            .logo-area {
                border: none;
            }

            .menu-items {
                margin-top: 30px;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar">

        <div class="logo-area">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
            <h5 class="fw-bold">SMKN 1 SAYUNG</h5>
        </div>

        <div class="menu-items">

            <div class="sidebar-label">Navigasi Utama</div>

            <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">
                <i class="bi bi-grid-fill"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('guru.index') }}" class="{{ request()->routeIs('guru.*') ? 'active' : '' }}">
                <i class="bi bi-person-badge-fill"></i>
                <span>Data Guru</span>
            </a>

            <a href="{{ route('tenaga-kependidikan.index') }}" class="{{ request()->routeIs('tenaga-kependidikan.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i>
                <span>Tenaga Kependidikan</span>
            </a>

            <a href="{{ route('peserta-didik.index') }}" class="{{ request()->routeIs('peserta-didik.*') ? 'active' : '' }}">
                <i class="bi bi-mortarboard-fill"></i>
                <span>Peserta Didik</span>
            </a>

        </div>

        <div class="sidebar-bottom">

            <div class="sidebar-label">Akses Sistem</div>

            {{-- AKSES ADMIN --}}
            @guest('admin')
                <a href="{{ route('admin.login') }}" class="{{ request()->routeIs('admin.login') ? 'active' : '' }}">
                    <i class="bi bi-shield-lock-fill"></i>
                    <span>Login Admin</span>
                </a>
            @endguest

            @auth('admin')
                <form action="{{ route('admin.logout') }}" method="POST" class="m-0 p-0">
                    @csrf
                    <button type="submit" class="nav-link-btn logout-btn">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout Admin</span>
                    </button>
                </form>
            @endauth

            {{-- AKSES PEGAWAI (GURU & TENDIK) HANYA MUNCUL JIKA BUKAN ADMIN --}}
            @guest('admin')
                {{-- Mengecek jika tidak ada sesi guru DAN tidak ada sesi tendik yang aktif --}}
                @if(!Auth::guard('guru')->check() && !Auth::guard('tendik')->check())
                    <a href="{{ route('pegawai.login') }}" class="{{ request()->routeIs('pegawai.login') ? 'active' : '' }}">
                        <i class="bi bi-person-lock"></i>
                        <span>Login Pegawai</span>
                    </a>
                @else
                    <form action="{{ route('pegawai.logout') }}" method="POST" class="m-0 p-0">
                        @csrf
                        <button type="submit" class="nav-link-btn logout-btn">
                            <i class="bi bi-power"></i>
                            <span>Logout Pegawai</span>
                        </button>
                    </form>
                @endif
            @endguest

        </div>

    </div>

    <div class="main">

        <div class="welcome-box">

            <div class="row align-items-center">

                <div class="col-md-8">

                    <h2 class="fw-bold mb-2 text-primary">
                        Selamat Datang di Portal TU
                    </h2>

                    <p class="text-muted fs-5 mb-0">
                        Sistem Informasi Manajemen SMK Negeri 1 Sayung
                    </p>

                    {{-- Indikator Status Login --}}
                    @auth('admin')
                        <span class="badge bg-primary mt-2">Mode: Administrator</span>
                    @endauth
                    
                    {{-- Mengecek jika ada sesi guru ATAU tendik yang aktif, DAN bukan admin --}}
                    @guest('admin')
                        @if(Auth::guard('guru')->check() || Auth::guard('tendik')->check())
                            <span class="badge bg-success mt-2">Mode: Pegawai</span>
                        @endif
                    @endguest

                </div>

            </div>

        </div>

        <div class="content-area">

            @yield('content')

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>