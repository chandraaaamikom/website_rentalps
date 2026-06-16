<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Rental PS</title>
    
    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --c-dark: #0f0f0f;
            --c-dark-soft: #18181b;
            --c-purple: #7e22ce;
            --c-purple-light: #a855f7;
            --c-purple-soft: #f3e8ff;
            --c-border: #e5e7eb;
        }
        
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
    min-height: 100vh;
    margin: 0;
    background: url('https://images.unsplash.com/photo-1511512578047-dfb367046420?q=80&w=2071&auto=format&fit=crop') no-repeat center center fixed;
    background-size: cover;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow-x: hidden;
    padding: 32px 16px;
}

body::before {
    content: "";
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.85);
    z-index: 0;
    pointer-events: none;
}

        .auth-wrapper {
            width: 100%;
            max-width: 980px;
            position: relative;
            z-index: 2;
        }

        .auth-card {
            background: white;
            border-radius: 34px;
            box-shadow: 0 30px 90px rgba(0, 0, 0, 0.45);
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.12);
        }

        .auth-left {
            background:
                radial-gradient(circle at 70% 25%, rgba(168, 85, 247, 0.35), transparent 34%),
                linear-gradient(135deg, #080808 0%, #111827 55%, #3b0764 100%);
            color: white;
            padding: 58px 46px;
            min-height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .auth-left::before {
            content: "";
            position: absolute;
            top: -80px;
            right: -80px;
            width: 250px;
            height: 250px;
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 50%;
        }

        .auth-left::after {
            content: "";
            position: absolute;
            bottom: -70px;
            left: -70px;
            width: 210px;
            height: 210px;
            background: rgba(126, 34, 206, 0.35);
            border-radius: 50%;
            filter: blur(55px);
        }

        .brand-icon-box {
            width: 145px;
            height: 145px;
            border-radius: 38px;
            background: rgba(255,255,255,0.09);
            border: 1px solid rgba(255,255,255,0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 28px;
            backdrop-filter: blur(14px);
            position: relative;
            z-index: 2;
            box-shadow: 0 22px 55px rgba(0,0,0,0.32);
        }

        .brand-icon-box i {
            font-size: 5rem;
            color: white;
            filter: drop-shadow(0 0 32px rgba(168, 85, 247, 0.8));
            animation: floatIcon 3.5s ease-in-out infinite;
        }

        @keyframes floatIcon {
            0%, 100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-13px);
            }
        }

        .auth-left h2,
        .auth-left p,
        .auth-left .mini-info {
            position: relative;
            z-index: 2;
        }

        .mini-info {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            width: 100%;
            margin-top: 28px;
        }

        .mini-info-item {
            background: rgba(255,255,255,0.10);
            border: 1px solid rgba(255,255,255,0.13);
            border-radius: 18px;
            padding: 13px 10px;
            text-align: center;
            backdrop-filter: blur(12px);
        }

        .mini-info-item strong {
            display: block;
            font-size: 14px;
            color: white;
        }

        .mini-info-item span {
            display: block;
            font-size: 11px;
            color: rgba(255,255,255,0.62);
            margin-top: 3px;
            font-weight: 600;
        }

        .auth-right {
            padding: 52px;
        }

        .auth-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--c-purple-soft);
            color: var(--c-purple);
            border-radius: 999px;
            padding: 8px 14px;
            font-size: 12px;
            font-weight: 900;
            margin-bottom: 18px;
        }

        .auth-badge-dot {
            width: 9px;
            height: 9px;
            background: #22c55e;
            border-radius: 50%;
            box-shadow: 0 0 14px rgba(34, 197, 94, 0.8);
        }

        .auth-title {
            font-weight: 900;
            color: #0f172a;
            letter-spacing: -0.7px;
        }

        .auth-subtitle {
            color: #64748b;
            font-size: 0.96rem;
        }

        .form-label {
            font-weight: 900;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: .05em;
            font-size: 0.75rem;
            margin-bottom: 0.65rem;
        }

        .input-group-text {
            border-radius: 16px 0 0 16px;
            background: #f8fafc;
            border: 1px solid var(--c-border);
            color: var(--c-purple);
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .form-control {
            border-radius: 0 16px 16px 0;
            border: 1px solid var(--c-border);
            padding: 0.86rem 1rem;
            color: #0f172a;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            border-color: var(--c-purple-light);
            box-shadow: 0 0 0 0.2rem rgba(168, 85, 247, 0.16);
        }

        .small-note {
            color: #64748b;
            font-size: 12px;
            margin-top: 6px;
            display: block;
        }

        .btn-pill {
            border-radius: 999px;
            font-weight: 800;
            padding: 12px 24px;
            transition: all 0.25s ease;
        }

        .btn-register {
            background: linear-gradient(135deg, var(--c-purple), var(--c-purple-light));
            border: none;
            color: white;
            box-shadow: 0 14px 30px rgba(126, 34, 206, 0.35);
        }

        .btn-register:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 18px 38px rgba(126, 34, 206, 0.48);
        }

        .btn-soft {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            color: #475569;
        }

        .btn-soft:hover {
            background: #eef2f7;
            color: #0f172a;
            transform: translateY(-2px);
        }

        .auth-link {
            color: var(--c-purple);
            font-weight: 900;
            text-decoration: none;
        }

        .auth-link:hover {
            color: #6b21a8;
        }

        .alert {
            border-radius: 18px;
            border: 0;
        }

        @media (max-width: 991px) {
            .auth-card {
                max-width: 560px;
                margin: 0 auto;
            }

            .auth-right {
                padding: 42px 32px;
            }
        }

        @media (max-width: 576px) {
            body {
                padding: 20px 12px;
            }

            .auth-card {
                border-radius: 26px;
            }

            .auth-right {
                padding: 34px 24px;
            }

            .auth-title {
                font-size: 1.6rem;
            }
        }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="row g-0">

                {{-- Left Side --}}
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="auth-left">
                        <div class="brand-icon-box">
                            <i class="bi bi-person-plus"></i>
                        </div>

                        <h2 class="fw-bold mb-3 text-center">
                            Daftar Sekarang
                        </h2>

                        <p class="text-center text-white-50 mb-0">
                            Buat akun untuk booking PlayStation, cek riwayat, dan melakukan pembayaran secara online.
                        </p>

                        <div class="mini-info">
                            <div class="mini-info-item">
                                <strong>PS4/PS5</strong>
                                <span>Ready</span>
                            </div>

                            <div class="mini-info-item">
                                <strong>Online</strong>
                                <span>Booking</span>
                            </div>

                            <div class="mini-info-item">
                                <strong>QRIS</strong>
                                <span>Payment</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                {{-- Right Side --}}
                <div class="col-lg-7">
                    <div class="auth-right">
                        <div class="auth-badge">
                            <span class="auth-badge-dot"></span>
                            Register Area
                        </div>

                        <h2 class="auth-title mb-2">
                            Buat Akun Baru
                        </h2>

                        <p class="auth-subtitle mb-4">
                            Isi form di bawah untuk mulai booking Rental PS.
                        </p>
                        
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                                <i class="bi bi-check-circle me-1"></i>
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                <strong>Error!</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                        
                        <form action="{{ route('register') }}" method="POST">
                            @csrf
                            
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama Lengkap</label>

                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-person"></i>
                                    </span>

                                    <input type="text" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           id="name" 
                                           name="name" 
                                           value="{{ old('name') }}"
                                           placeholder="Masukkan nama lengkap"
                                           required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>

                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-envelope"></i>
                                    </span>

                                    <input type="email" 
                                           class="form-control @error('email') is-invalid @enderror" 
                                           id="email" 
                                           name="email" 
                                           value="{{ old('email') }}"
                                           placeholder="nama@example.com"
                                           required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>

                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-lock"></i>
                                    </span>

                                    <input type="password" 
                                           class="form-control @error('password') is-invalid @enderror" 
                                           id="password" 
                                           name="password" 
                                           placeholder="Minimal 8 karakter"
                                           required>
                                </div>

                                <small class="small-note">
                                    Password minimal 8 karakter.
                                </small>
                            </div>
                            
                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>

                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-lock-fill"></i>
                                    </span>

                                    <input type="password" 
                                           class="form-control" 
                                           id="password_confirmation" 
                                           name="password_confirmation" 
                                           placeholder="Ulangi password"
                                           required>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-register btn-pill w-100 mb-3">
                                <i class="bi bi-person-plus me-1"></i> Daftar
                            </button>
                            
                            <div class="text-center">
                                <p class="mb-2 text-muted">
                                    Sudah punya akun?
                                    <a href="{{ route('login') }}" class="auth-link">
                                        Login di sini
                                    </a>
                                </p>

                                <a href="{{ route('welcome') }}" class="btn btn-soft btn-pill w-100 mt-2">
                                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>