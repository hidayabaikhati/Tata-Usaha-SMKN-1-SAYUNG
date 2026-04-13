<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pegawai | SMKN 1 SAYUNG</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #1e3a8a; 
            --secondary-color: #3b82f6; 
            --bg-color: #031c82; /* Warna background solid */
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-color); /* Diubah menggunakan warna solid */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            position: relative;
            overflow: hidden;
        }

        /* Ornamen Background Abstract (Bisa dipertahankan untuk efek cahaya halus) */
        body::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: var(--secondary-color);
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.3;
            top: -100px;
            left: -100px;
            z-index: 0;
        }

        body::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: #ffffff; /* Ubah sedikit agar efek cahaya terlihat di background gelap */
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.1;
            bottom: -50px;
            right: -50px;
            z-index: 0;
        }

        .login-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2); /* Efek bayangan dipertajam untuk background gelap */
            border: 1px solid rgba(255, 255, 255, 0.2);
            overflow: hidden;
            padding: 40px 30px;
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-logo {
            width: 80px;
            height: auto;
            margin-bottom: 15px;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.1));
        }

        .login-title {
            font-weight: 700;
            color: var(--primary-color);
            font-size: 1.5rem;
            margin-bottom: 5px;
            letter-spacing: -0.5px;
        }

        .login-subtitle {
            color: #64748b;
            font-size: 0.85rem;
            font-weight: 400;
        }

        /* Form Customization */
        .form-floating > label {
            color: #64748b;
            font-size: 0.9rem;
            padding-left: 45px;
        }

        .input-group {
            background: #f8fafc;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .input-group:focus-within {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
            background: #ffffff;
        }

        .input-group-text {
            background: transparent;
            border: none;
            color: #94a3b8;
            padding-left: 20px;
            padding-right: 10px;
        }

        .input-group:focus-within .input-group-text {
            color: var(--secondary-color);
        }

        .form-control {
            background: transparent;
            border: none;
            padding: 15px 15px 15px 5px;
            font-size: 0.95rem;
            color: #334155;
            box-shadow: none !important;
        }

        .form-control::placeholder {
            color: #cbd5e1;
        }

        .btn-login {
            background: var(--bg-color); /* Menyamakan tombol dengan background utama */
            color: white;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 600;
            font-size: 1rem;
            width: 100%;
            margin-top: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(13, 72, 130, 0.3);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            background: var(--primary-color);
            box-shadow: 0 8px 16px rgba(13, 72, 130, 0.4);
            color: white;
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: #64748b;
            font-size: 0.85rem;
            text-decoration: none;
            margin-top: 25px;
            transition: color 0.3s;
            width: 100%;
            text-align: center;
        }

        .back-link:hover {
            color: var(--primary-color);
        }

        .alert {
            border: none;
            border-radius: 12px;
            font-size: 0.85rem;
        }
    </style>
</head>

<body>

    <div class="login-wrapper">
        <div class="login-card">
            
            <div class="login-header">
                <img src="{{ asset('images/logo.png') }}" alt="Logo SMKN 1 Sayung" class="login-logo">
                <h1 class="login-title">Portal TU</h1>
                <p class="login-subtitle">Akses Login Pegawai (Guru & Tendik)</p>
            </div>

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <div class="d-flex align-items-center mb-1 fw-bold">
                        <i class="bi bi-x-circle-fill me-2"></i> Terdapat Kesalahan:
                    </div>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('pegawai.authenticate') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="form-label text-muted small fw-semibold ms-1 mb-1">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="username" class="form-control"
                               placeholder="Masukkan Nama Sesuai Dapodik"
                               value="{{ old('username') }}" required autofocus autocomplete="off">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label text-muted small fw-semibold ms-1 mb-1">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-key"></i></span>
                        <input type="password" name="password" class="form-control password-field"
                               placeholder="5 Angka Pertama NUPTK" required>
                    </div>
                    <div class="form-text ms-1 mt-2 text-muted" style="font-size: 0.75rem;">
                        <i class="bi bi-info-circle me-1"></i>Masukkan password yang telah ditentukan.
                    </div>
                </div>

                <button type="submit" class="btn btn-login">
                    Login Pegawai <i class="bi bi-arrow-right-circle ms-2"></i>
                </button>

                <a href="{{ route('welcome') }}" class="back-link">
                    <i class="bi bi-arrow-left"></i> Kembali ke Halaman Utama
                </a>

            </form>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>