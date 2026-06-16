@extends('layouts.app')

@section('title', 'Home - Rental PS')

@section('content')
<style>
    :root {
        --c-dark: #0f0f0f;
        --c-dark-soft: #18181b;
        --c-purple: #7e22ce;
        --c-purple-light: #a855f7;
        --c-purple-soft: #f3e8ff;
        --c-gray: #f8fafc;
        --c-border: #e5e7eb;
    }

    body {
        background: var(--c-gray);
    }

    .user-home-wrapper {
        max-width: 1300px;
        margin: 0 auto;
    }

    .hero-user {
        background:
            radial-gradient(circle at 72% 45%, rgba(126, 34, 206, 0.35), transparent 30%),
            radial-gradient(circle at 18% 78%, rgba(168, 85, 247, 0.20), transparent 26%),
            linear-gradient(135deg, #080808 0%, #111827 55%, #3b0764 100%);
        color: white;
        border-bottom-left-radius: 42px;
        border-bottom-right-radius: 42px;
        padding: 125px 0 95px;
        position: relative;
        overflow: hidden;
    }

    .hero-user::before {
        content: "";
        position: absolute;
        top: -90px;
        right: -80px;
        width: 320px;
        height: 320px;
        border: 1px solid rgba(255,255,255,0.12);
        border-radius: 50%;
    }

    .hero-user::after {
        content: "";
        position: absolute;
        bottom: -80px;
        left: 12%;
        width: 180px;
        height: 180px;
        background: rgba(126, 34, 206, 0.35);
        border-radius: 50%;
        filter: blur(60px);
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255,255,255,0.10);
        border: 1px solid rgba(255,255,255,0.16);
        border-radius: 999px;
        padding: 8px 14px;
        font-size: 13px;
        font-weight: 700;
        color: rgba(255,255,255,0.82);
        backdrop-filter: blur(12px);
        margin-bottom: 20px;
    }

    .hero-badge-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: #22c55e;
        box-shadow: 0 0 14px rgba(34, 197, 94, 0.9);
    }

    .hero-title {
        font-size: clamp(2.4rem, 5vw, 5rem);
        line-height: 1.03;
        font-weight: 900;
        letter-spacing: -1.5px;
        margin-bottom: 24px;
    }

    .text-gradient-purple {
        background: linear-gradient(135deg, #ffffff 0%, #d8b4fe 45%, #a855f7 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .hero-desc {
        color: rgba(255,255,255,0.68);
        font-size: 1.08rem;
        line-height: 1.8;
        max-width: 620px;
        margin-bottom: 34px;
    }

    .btn-pill {
        border-radius: 999px;
        padding: 13px 28px;
        font-weight: 800;
        transition: all 0.25s ease;
    }

    .btn-purple {
        background: linear-gradient(135deg, var(--c-purple), var(--c-purple-light));
        color: white;
        border: none;
        box-shadow: 0 14px 30px rgba(126, 34, 206, 0.35);
    }

    .btn-purple:hover {
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 18px 38px rgba(126, 34, 206, 0.48);
    }

    .btn-glass {
        background: rgba(255,255,255,0.10);
        color: white;
        border: 1px solid rgba(255,255,255,0.18);
        backdrop-filter: blur(12px);
    }

    .btn-glass:hover {
        background: rgba(255,255,255,0.18);
        color: white;
        transform: translateY(-3px);
    }

    .hero-stat-row {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 32px;
    }

    .hero-mini-stat {
        background: rgba(255,255,255,0.10);
        border: 1px solid rgba(255,255,255,0.13);
        border-radius: 20px;
        padding: 14px 18px;
        min-width: 135px;
        backdrop-filter: blur(12px);
    }

    .hero-mini-stat .value {
        font-size: 24px;
        font-weight: 900;
        line-height: 1;
        color: white;
    }

    .hero-mini-stat .label {
        font-size: 12px;
        color: rgba(255,255,255,0.58);
        font-weight: 700;
        margin-top: 7px;
    }

    .hero-visual-wrap {
        position: relative;
        min-height: 420px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .hero-glow {
        position: absolute;
        width: 360px;
        height: 360px;
        border-radius: 50%;
        background: rgba(126, 34, 206, 0.45);
        filter: blur(70px);
    }

    .hero-controller-card {
        width: 390px;
        height: 390px;
        border-radius: 42px;
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.13);
        backdrop-filter: blur(16px);
        box-shadow: 0 30px 90px rgba(0,0,0,0.45);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .hero-controller-card::before {
        content: "";
        position: absolute;
        top: -70px;
        right: -70px;
        width: 180px;
        height: 180px;
        background: rgba(168, 85, 247, 0.36);
        filter: blur(40px);
        border-radius: 50%;
    }

    .hero-controller-card::after {
        content: "";
        position: absolute;
        bottom: -70px;
        left: -70px;
        width: 180px;
        height: 180px;
        background: rgba(59, 130, 246, 0.18);
        filter: blur(40px);
        border-radius: 50%;
    }

    .hero-controller-card i {
        position: relative;
        z-index: 2;
        font-size: 15rem;
        color: white;
        text-shadow: 0 0 55px rgba(168, 85, 247, 0.85);
        animation: floatIcon 3.5s ease-in-out infinite;
    }

    @keyframes floatIcon {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-16px); }
    }

    .quick-nav-wrap {
        margin-top: -34px;
        position: relative;
        z-index: 10;
    }

    .quick-nav {
        background: white;
        border-radius: 999px;
        box-shadow: 0 18px 45px rgba(15, 23, 42, 0.10);
        border: 1px solid #eef2f7;
        padding: 14px 20px;
        display: inline-flex;
        align-items: center;
        gap: 24px;
    }

    .quick-nav small {
        font-size: 11px;
        font-weight: 900;
        letter-spacing: .06em;
        color: #64748b;
        text-transform: uppercase;
    }

    .quick-nav a {
        text-decoration: none;
        color: #0f172a;
        font-size: 13px;
        font-weight: 900;
        transition: all 0.2s ease;
    }

    .quick-nav a:hover {
        color: var(--c-purple);
    }

    .section-heading {
        margin-bottom: 34px;
    }

    .section-kicker {
        display: inline-flex;
        background: var(--c-purple-soft);
        color: var(--c-purple);
        border-radius: 999px;
        padding: 7px 14px;
        font-size: 12px;
        font-weight: 900;
        margin-bottom: 12px;
    }

    .section-title {
        color: #0f172a;
        font-weight: 900;
        letter-spacing: -0.6px;
        margin-bottom: 8px;
    }

    .section-desc {
        color: #64748b;
        margin-bottom: 0;
    }

    .stat-card {
        border: 0;
        border-radius: 26px;
        padding: 28px;
        min-height: 250px;
        height: 100%;
        box-shadow: 0 14px 42px rgba(15, 23, 42, 0.09);
        transition: all 0.25s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 20px 52px rgba(15, 23, 42, 0.13);
    }

    .stat-card::after {
        content: "";
        position: absolute;
        right: -45px;
        bottom: -45px;
        width: 160px;
        height: 160px;
        border-radius: 50%;
        background: rgba(255,255,255,0.10);
    }

    .card-dark {
        background: #0f0f0f;
        color: white;
    }

    .card-purple {
        background: linear-gradient(135deg, #7e22ce, #9333ea);
        color: white;
    }

    .card-white {
        background: white;
        color: #0f172a;
        border: 1px solid #eef2f7;
    }

    .stat-icon-circle {
        width: 48px;
        height: 48px;
        border-radius: 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        font-size: 1.35rem;
    }

    .stat-number {
        font-size: 4rem;
        font-weight: 900;
        line-height: 1;
        margin-bottom: 0;
    }

    .room-card {
        background: white;
        border-radius: 26px;
        overflow: hidden;
        border: 1px solid #eef2f7;
        box-shadow: 0 14px 42px rgba(15, 23, 42, 0.08);
        transition: all 0.25s ease;
        height: 100%;
    }

    .room-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 22px 58px rgba(126, 34, 206, 0.18);
        border-color: rgba(126, 34, 206, 0.22);
    }

    .room-card-header {
        min-height: 150px;
        background: linear-gradient(135deg, #111827 0%, #7e22ce 100%);
        color: white;
        padding: 26px;
        position: relative;
        overflow: hidden;
    }

    .room-card-header::before {
        content: "";
        position: absolute;
        right: -42px;
        top: -42px;
        width: 140px;
        height: 140px;
        background: rgba(255,255,255,0.12);
        border-radius: 50%;
    }

    .room-card-header i {
        position: absolute;
        right: -22px;
        bottom: -40px;
        font-size: 8rem;
        opacity: 0.12;
        transform: rotate(-12deg);
    }

    .room-card-body {
        padding: 26px;
        display: flex;
        flex-direction: column;
        height: calc(100% - 150px);
    }

    .price-text {
        color: var(--c-purple);
        font-weight: 900;
        margin-bottom: 0;
    }

    .badge-pill-custom {
        background: #f8fafc;
        color: #0f172a;
        border-radius: 999px;
        padding: 7px 13px;
        font-size: 12px;
        font-weight: 800;
        border: 1px solid #e5e7eb;
    }

    .badge-pill-custom.available {
        background: #dcfce7;
        color: #166534;
        border-color: #bbf7d0;
    }

    .cta-card {
        border: 0;
        border-radius: 32px;
        overflow: hidden;
        color: white;
        background:
            radial-gradient(circle at 80% 20%, rgba(126,34,206,0.45), transparent 30%),
            linear-gradient(135deg, #0f0f0f 0%, #111827 55%, #3b0764 100%);
        box-shadow: 0 18px 55px rgba(15, 23, 42, 0.18);
    }

    .cta-icon {
        width: 150px;
        height: 150px;
        background: rgba(255,255,255,0.10);
        border: 1px solid rgba(255,255,255,0.15);
        border-radius: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(14px);
    }

    .cta-icon i {
        font-size: 4.5rem;
        color: white;
    }

    @media (max-width: 991px) {
        .hero-user {
            padding: 105px 0 80px;
        }

        .hero-visual-wrap {
            min-height: 320px;
        }

        .hero-controller-card {
            width: 300px;
            height: 300px;
            border-radius: 32px;
        }

        .hero-controller-card i {
            font-size: 11rem;
        }
    }

    @media (max-width: 767px) {
        .hero-user {
            border-bottom-left-radius: 30px;
            border-bottom-right-radius: 30px;
        }

        .quick-nav {
            border-radius: 24px;
            width: 100%;
            justify-content: center;
            flex-wrap: wrap;
            gap: 14px;
        }

        .hero-stat-row {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .hero-mini-stat {
            min-width: 0;
        }

        .stat-number {
            font-size: 3rem;
        }
    }
</style>

{{-- HERO SECTION --}}
<div class="hero-user">
    <div class="container position-relative z-2">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 text-white">
                <div class="hero-badge">
                    <span class="hero-badge-dot"></span>
                    <span>Welcome Back • Rental PS Online</span>
                </div>

                <h1 class="hero-title">
                    Temukan Potensi <br>
                    <span class="text-gradient-purple">Gaming Terbaikmu</span> <br>
                    Bersama Kami
                </h1>

                <p class="hero-desc">
                    Selamat datang, <strong>{{ auth()->user()->name }}</strong>! Rasakan pengalaman bermain PlayStation tanpa ribet. Pilih room, cek jadwal, lalu booking langsung dari dashboard kamu.
                </p>

                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('user.reserve') }}" class="btn btn-pill btn-purple">
                        <i class="bi bi-calendar2-check me-2"></i> Mulai Booking
                    </a>

                    <a href="{{ route('user.history') }}" class="btn btn-pill btn-glass">
                        <i class="bi bi-clock-history me-2"></i> Riwayat
                    </a>
                </div>

                <div class="hero-stat-row">
                    <div class="hero-mini-stat">
                        <div class="value">{{ auth()->user()->reserves()->count() }}</div>
                        <div class="label">Booking Total</div>
                    </div>

                    <div class="hero-mini-stat">
                        <div class="value">{{ auth()->user()->reserves()->where('status', 'pending')->count() }}</div>
                        <div class="label">Menunggu</div>
                    </div>

                    <div class="hero-mini-stat">
                        <div class="value">{{ auth()->user()->reserves()->where('status', 'finished')->count() }}</div>
                        <div class="label">Selesai</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="hero-visual-wrap">
                    <div class="hero-glow"></div>
                    <div class="hero-controller-card">
                        <i class="bi bi-controller"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- QUICK ACTION --}}
<div class="container quick-nav-wrap">
    <div class="user-home-wrapper">
        <div class="quick-nav">
            <small>Quick Actions</small>
            <a href="#layanan">
                <i class="bi bi-grid me-1"></i> Pilihan Paket
            </a>
            <a href="#stats">
                <i class="bi bi-bar-chart me-1"></i> Statistik
            </a>
            <a href="{{ route('user.contact') }}">
                <i class="bi bi-headset me-1"></i> Bantuan
            </a>
        </div>
    </div>
</div>

{{-- SECTION 2: STATISTIK --}}
<div class="container py-5" id="stats">
    <div class="user-home-wrapper">
        <div class="section-heading">
            <span class="section-kicker">Aktivitas User</span>
            <h2 class="section-title">Statistik Aktivitas</h2>
            <p class="section-desc">Pantau terus riwayat booking dan status permainan kamu.</p>
        </div>

        <div class="row g-4 align-items-stretch">
            <div class="col-md-4">
                <div class="stat-card card-dark">
                    <div>
                        <div class="stat-icon-circle" style="background: rgba(255,255,255,0.12); color: white;">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                        <span class="badge rounded-pill border border-light mb-3 px-3">Semua Waktu</span>
                        <h3 class="fw-bold mb-3">Total Booking</h3>
                        <p class="text-white-50 small mb-0">
                            Jumlah keseluruhan sesi permainan yang telah kamu pesan.
                        </p>
                    </div>

                    <div class="text-end mt-4 position-relative z-2">
                        <h1 class="stat-number text-white">{{ auth()->user()->reserves()->count() }}</h1>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card card-purple">
                    <div>
                        <div class="stat-icon-circle" style="background: rgba(255,255,255,0.18); color: white;">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                        <h3 class="fw-bold mb-3">Menunggu</h3>
                        <p class="text-white-50 small mb-0">
                            Pesanan yang sedang dalam proses konfirmasi oleh admin.
                        </p>
                    </div>

                    <div class="text-end mt-4 position-relative z-2">
                        <h1 class="stat-number">{{ auth()->user()->reserves()->where('status', 'pending')->count() }}</h1>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card card-white">
                    <div>
                        <div class="stat-icon-circle" style="background: #dcfce7; color: #166534;">
                            <i class="bi bi-check-lg"></i>
                        </div>
                        <h3 class="fw-bold mb-3">Selesai</h3>
                        <p class="text-muted small mb-0">
                            Sesi permainan yang telah sukses dilaksanakan.
                        </p>
                    </div>

                    <div class="text-end mt-4 position-relative z-2">
                        <h1 class="stat-number text-dark">{{ auth()->user()->reserves()->where('status', 'finished')->count() }}</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- SECTION 3: ROOM TYPES --}}
<div class="container py-5" id="layanan">
    <div class="user-home-wrapper">
        <div class="row mb-5 align-items-end">
            <div class="col-lg-8">
                <span class="section-kicker">Pilih Room</span>
                <h2 class="section-title display-6">Pilihan Konsol & Ruangan</h2>
                <p class="section-desc lead">
                    Kami menyediakan berbagai tipe ruangan yang sesuai dengan gaya bermain kamu.
                </p>
            </div>

            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="{{ route('user.reserve') }}" class="btn btn-dark rounded-pill px-4 py-2 fw-bold">
                    Lihat Semua <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
        </div>

        <div class="row g-4">
            @forelse($roomTypes as $type)
                <div class="col-md-6 col-lg-4">
                    <div class="room-card d-flex flex-column">
                        <div class="room-card-header">
                            <i class="bi bi-controller"></i>

                            <div class="position-relative z-1">
                                <h4 class="fw-bold mb-2">{{ $type->type_name }}</h4>
                                <span class="badge bg-white text-dark bg-opacity-75">
                                    Recommended
                                </span>
                            </div>
                        </div>

                        <div class="room-card-body">
                            <div class="mb-4">
                                <h2 class="price-text">
                                    Rp {{ number_format($type->price_per_hour, 0, ',', '.') }}
                                </h2>
                                <small class="text-muted">per jam</small>
                            </div>

                            <p class="text-muted small mb-4 flex-grow-1">
                                {{ $type->description }}
                            </p>

                            <div class="mb-4">
                                <small class="fw-bold text-uppercase text-muted" style="font-size: 0.7rem; letter-spacing: 1px;">
                                    Unit Tersedia
                                </small>

                                <div class="d-flex flex-wrap gap-2 mt-2">
                                    @foreach($type->rooms as $room)
                                        <span class="badge-pill-custom {{ $room->status == 'available' ? 'available' : 'text-muted' }}">
                                            {{ $room->room_name }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>

                            <a href="{{ route('user.reserve') }}" class="btn btn-outline-dark rounded-pill w-100 fw-bold py-2 mt-auto">
                                <i class="bi bi-calendar2-check me-1"></i> Booking
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="p-5 text-center bg-white rounded-4 shadow-sm border">
                        <i class="bi bi-box-seam text-muted" style="font-size: 3rem;"></i>
                        <h5 class="fw-bold mt-3 mb-1">Belum ada tipe ruangan</h5>
                        <p class="text-muted mb-0">Tipe ruangan akan muncul setelah admin menambahkan data.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>

{{-- SECTION 4: CTA FOOTER --}}
<div class="container py-5">
    <div class="user-home-wrapper">
        <div class="card cta-card">
            <div class="card-body p-5 position-relative z-2">
                <div class="row align-items-center">
                    <div class="col-lg-7">
                        <span class="hero-badge mb-3">
                            <span class="hero-badge-dot"></span>
                            Customer Support
                        </span>

                        <h2 class="fw-bold mb-3">Siap untuk bermain?</h2>
                        <p class="lead text-white-50 mb-4">
                            Jangan ragu untuk menghubungi kami jika kamu memiliki pertanyaan, kendala booking, atau butuh bantuan pembayaran.
                        </p>

                        <a href="{{ route('user.contact') }}" class="btn btn-light rounded-pill px-5 py-3 fw-bold" style="color: var(--c-purple);">
                            <i class="bi bi-headset me-2"></i> Hubungi CS Kami
                        </a>
                    </div>

                    <div class="col-lg-5 text-end d-none d-lg-block">
                        <div class="cta-icon">
                            <i class="bi bi-headset"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection