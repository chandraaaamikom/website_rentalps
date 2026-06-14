@extends('layouts.app')

@section('title', 'Home - Rental PS')

@section('content')
<style>
    /* Custom CSS untuk meniru gaya "Bold" */
    :root {
        --c-dark: #0f0f0f;
        --c-purple: #7e22ce;
        --c-purple-light: #d8b4fe;
        --c-white: #ffffff;
        --c-gray: #f3f4f6;
    }
    
    body {
        background-color: var(--c-gray);
    }

    /* Hero Section yang Melengkung Besar */
    .hero-blob {
        background-color: var(--c-dark);
        border-bottom-left-radius: 60px;
        border-bottom-right-radius: 60px;
        padding-top: 120px; /* Space for Navbar */
        padding-bottom: 80px;
        position: relative;
        overflow: hidden;
    }

    /* Tombol Pill (Lonjong) */
    .btn-pill {
        border-radius: 50px;
        padding: 12px 30px;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .btn-pill-primary {
        background-color: #eab308; /* Kuning aksen seperti di gambar */
        color: var(--c-dark);
        border: none;
    }
    .btn-pill-primary:hover {
        background-color: #ca8a04;
        transform: translateY(-2px);
    }

    /* Kartu Statistik (Meniru 3 kartu warna-warni) */
    .stat-card {
        border-radius: 30px;
        padding: 2rem;
        height: 100%;
        transition: transform 0.3s;
        border: none;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .stat-card:hover {
        transform: translateY(-10px);
    }
    
    .card-dark { background-color: var(--c-dark); color: white; }
    .card-purple { background-color: var(--c-purple); color: white; }
    .card-white { background-color: white; color: var(--c-dark); }

    /* Kartu Produk (Room Types) */
    .room-card {
        background: white;
        border-radius: 25px;
        overflow: hidden;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        transition: all 0.3s;
    }
    .room-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(126, 34, 206, 0.15);
    }

    .badge-pill-custom {
        background: rgba(0,0,0,0.05);
        color: var(--c-dark);
        border-radius: 20px;
        padding: 8px 16px;
        font-size: 0.85rem;
    }
</style>

{{-- HERO SECTION (Background Gelap Melengkung) --}}
<div class="hero-blob">
    {{-- Elemen Dekorasi Abstrak --}}
    <div style="position: absolute; top: -100px; right: -50px; width: 400px; height: 400px; border: 2px solid rgba(255,255,255,0.1); border-radius: 50%;"></div>
    <div style="position: absolute; bottom: 50px; left: 10%; width: 20px; height: 20px; background: var(--c-purple); border-radius: 50%;"></div>

    <div class="container position-relative z-2">
        <div class="row align-items-center">
            <div class="col-lg-6 text-white">
                <h1 class="display-4 fw-bold mb-4" style="line-height: 1.1;">
                    Temukan Potensi <br>
                    <span style="color: var(--c-purple-light);">Gaming Terbaikmu</span> <br>
                    Bersama Kami
                </h1>
                
                {{-- Data Statistik Kecil (Pill style di hero) --}}
                <div class="d-flex gap-3 mb-4">
                    <span class="badge rounded-pill border border-secondary fw-normal px-3 py-2">
                        {{ auth()->user()->reserves()->count() }}x Booking Total
                    </span>
                    <span class="badge rounded-pill border border-secondary fw-normal px-3 py-2">
                        {{ auth()->user()->reserves()->where('status', 'finished')->count() }}x Selesai
                    </span>
                </div>

                <p class="lead mb-5 text-white-50" style="max-width: 90%;">
                    Selamat datang, <strong>{{ auth()->user()->name }}</strong>! Rasakan pengalaman bermain PlayStation tanpa batas. Pilih paketmu sekarang.
                </p>

                <div class="d-flex gap-3">
                    <a href="{{ route('user.reserve') }}" class="btn btn-pill btn-pill-primary">
                        Mulai Booking
                    </a>
                    <a href="{{ route('user.history') }}" class="btn btn-pill btn-outline-light">
                        Riwayat
                    </a>
                </div>
            </div>

            {{-- Ilustrasi Kanan --}}
            <div class="col-lg-6 text-center position-relative mt-5 mt-lg-0">
                {{-- Lingkaran Background Ilustrasi --}}
                <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 300px; height: 300px; background: var(--c-purple); border-radius: 50%; opacity: 0.3; filter: blur(40px);"></div>
                <i class="bi bi-controller text-white position-relative z-2" style="font-size: 250px; text-shadow: 0 10px 30px rgba(0,0,0,0.5);"></i>
            </div>
        </div>
    </div>
</div>

<div class="container" style="margin-top: -50px; position: relative; z-index: 10;">
    {{-- PILL NAV (Seperti di gambar referensi ada bar kecil melengkung) --}}
    <div class="bg-white rounded-pill shadow-sm d-inline-flex px-4 py-3 align-items-center gap-4 d-none d-md-flex">
        <small class="fw-bold text-uppercase text-muted" style="font-size: 0.7rem; letter-spacing: 1px;">Quick Actions</small>
        <a href="#layanan" class="text-decoration-none text-dark fw-bold small">Pilihan Paket</a>
        <a href="#stats" class="text-decoration-none text-dark fw-bold small">Statistik</a>
        <a href="{{ route('user.contact') }}" class="text-decoration-none text-dark fw-bold small">Bantuan</a>
    </div>
</div>

{{-- SECTION 2: STATISTIK (Meniru layout 3 kartu warna-warni "Our Mission") --}}
<div class="container py-5" id="stats">
    <div class="mb-5">
        <h2 class="fw-bold mb-2">Statistik Aktivitas</h2>
        <p class="text-muted">Pantau terus perjalanan gaming Anda</p>
    </div>

    <div class="row g-4 align-items-stretch">
        {{-- Kartu 1 (Gelap/Hitam - Total) --}}
        <div class="col-md-4">
            <div class="stat-card card-dark shadow-lg">
                <div>
                    <span class="badge rounded-pill border border-light mb-3 px-3">Semua Waktu</span>
                    <h3 class="fw-bold mb-3">Total Booking</h3>
                    <p class="text-white-50 small">Jumlah keseluruhan sesi permainan yang telah Anda pesan bersama kami.</p>
                </div>
                <div class="text-end mt-4">
                    <h1 class="display-3 fw-bold mb-0 text-white">{{ auth()->user()->reserves()->count() }}</h1>
                </div>
            </div>
        </div>

        {{-- Kartu 2 (Ungu - Pending) --}}
        <div class="col-md-4">
            <div class="stat-card card-purple shadow-lg">
                <div>
                    <div class="bg-white bg-opacity-25 rounded-circle d-inline-flex p-2 mb-3">
                        <i class="bi bi-hourglass-split text-white fs-4"></i>
                    </div>
                    <h3 class="fw-bold mb-3">Menunggu</h3>
                    <p class="text-white-50 small">Pesanan yang sedang dalam proses konfirmasi oleh admin.</p>
                </div>
                <div class="text-end mt-4">
                    <h1 class="display-3 fw-bold mb-0">{{ auth()->user()->reserves()->where('status', 'pending')->count() }}</h1>
                </div>
            </div>
        </div>

        {{-- Kartu 3 (Putih - Selesai) --}}
        <div class="col-md-4">
            <div class="stat-card card-white border">
                <div>
                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex p-2 mb-3">
                        <i class="bi bi-check-lg text-success fs-4"></i>
                    </div>
                    <h3 class="fw-bold mb-3" style="color: var(--c-dark);">Selesai</h3>
                    <p class="text-muted small">Sesi permainan yang telah sukses dilaksanakan.</p>
                </div>
                <div class="text-end mt-4">
                    <h1 class="display-3 fw-bold mb-0" style="color: var(--c-dark);">{{ auth()->user()->reserves()->where('status', 'finished')->count() }}</h1>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- SECTION 3: ROOM TYPES (Layout Grid Lebar) --}}
<div class="container py-5" id="layanan">
    <div class="row mb-5 align-items-end">
        <div class="col-lg-8">
            <h2 class="fw-bold display-6 mb-3">Pilihan Konsol & Ruangan</h2>
            <p class="text-muted lead">Kami menyediakan berbagai tipe ruangan yang sesuai dengan gaya bermain Anda.</p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <a href="{{ route('user.reserve') }}" class="btn btn-dark rounded-pill px-4 py-2">Lihat Semua <i class="bi bi-arrow-right ms-2"></i></a>
        </div>
    </div>

    <div class="row g-4">
        @forelse($roomTypes as $type)
            <div class="col-md-6 col-lg-4">
                <div class="room-card h-100 d-flex flex-column">
                    {{-- Header Warna Gradient Ungu --}}
                    <div class="p-4 text-white position-relative overflow-hidden" 
                         style="background: linear-gradient(135deg, var(--c-dark), var(--c-purple)); min-height: 140px;">
                        
                        {{-- Dekorasi icon --}}
                        <i class="bi bi-controller position-absolute" style="font-size: 8rem; right: -20px; top: -20px; opacity: 0.1; transform: rotate(-15deg);"></i>
                        
                        <h4 class="fw-bold mb-1 position-relative z-1">{{ $type->type_name }}</h4>
                        <span class="badge bg-white text-dark bg-opacity-75 backdrop-blur position-relative z-1">
                            Recommended
                        </span>
                    </div>

                    <div class="p-4 flex-grow-1 d-flex flex-column">
                        <div class="mb-4">
                            <h2 class="fw-bold mb-0" style="color: var(--c-purple);">
                                Rp {{ number_format($type->price_per_hour, 0, ',', '.') }}
                            </h2>
                            <small class="text-muted">per jam</small>
                        </div>

                        <p class="text-muted small mb-4 flex-grow-1">{{ $type->description }}</p>

                        <div class="mb-4">
                            <small class="fw-bold text-uppercase text-muted" style="font-size: 0.7rem; letter-spacing: 1px;">Unit Tersedia</small>
                            <div class="d-flex flex-wrap gap-2 mt-2">
                                @foreach($type->rooms as $room)
                                    <span class="badge-pill-custom border {{ $room->status == 'available' ? 'border-dark' : 'text-muted border-light' }}">
                                        {{ $room->room_name }}
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        <a href="{{ route('user.reserve') }}" class="btn btn-outline-dark rounded-pill w-100 fw-bold py-2 mt-auto">
                            Booking
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="p-5 text-center bg-white rounded-4 shadow-sm">
                    <i class="bi bi-box-seam text-muted" style="font-size: 3rem;"></i>
                    <p class="mt-3 text-muted">Belum ada tipe ruangan tersedia.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>

{{-- SECTION 4: CTA FOOTER (Kotak Gelap Besar di Bawah) --}}
<div class="container py-5">
    <div class="card border-0 rounded-5 overflow-hidden text-white position-relative" style="background-color: var(--c-dark);">
        <div class="card-body p-5 position-relative z-2">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h2 class="fw-bold mb-3">Siap untuk bermain?</h2>
                    <p class="lead text-white-50 mb-4">Jangan ragu untuk menghubungi kami jika Anda memiliki pertanyaan atau kendala.</p>
                    <a href="{{ route('user.contact') }}" class="btn btn-light rounded-pill px-5 py-3 fw-bold" style="color: var(--c-purple);">
                        Hubungi CS Kami
                    </a>
                </div>
                <div class="col-lg-5 text-end d-none d-lg-block">
                    {{-- Ilustrasi Footer --}}
                    <div style="width: 150px; height: 150px; background: var(--c-purple); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-right: 2rem;">
                        <i class="bi bi-headset" style="font-size: 4rem;"></i>
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Dekorasi Footer --}}
        <div style="position: absolute; top: -50%; right: -10%; width: 400px; height: 400px; background: radial-gradient(circle, rgba(126,34,206,0.4) 0%, rgba(0,0,0,0) 70%);"></div>
    </div>
</div>

@endsection