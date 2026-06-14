@extends('layouts.admin')

@section('title', 'Dashboard Admin - Rental PS')

@section('content')
<style>
    /* Custom Theme Variables */
    :root {
        --c-dark: #0f0f0f;
        --c-purple: #7e22ce;
        --c-purple-light: #a855f7;
        --c-purple-bg: #f3e8ff;
    }

    .dashboard-container {
        padding-top: 30px; 
        padding-bottom: 40px;
        position: relative;
        background-color: #f8fafc;
    }

    /* Header Section */
    .dashboard-header {
        background: linear-gradient(135deg, var(--c-dark) 0%, var(--c-purple) 100%);
        border-radius: 25px;
        padding: 2.5rem;
        color: white;
        position: relative;
        overflow: hidden;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(126, 34, 206, 0.15);
    }

    /* Stat Cards Modern */
    .stat-card {
        border: none;
        border-radius: 20px;
        background: white;
        padding: 1.5rem;
        height: 100%;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .stat-icon-bg {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        margin-bottom: 1rem;
    }

    /* Card Variations */
    .stat-primary .stat-icon-bg { background-color: var(--c-purple-bg); color: var(--c-purple); }
    .stat-success .stat-icon-bg { background-color: #dcfce7; color: #166534; }
    .stat-warning .stat-icon-bg { background-color: #fef3c7; color: #d97706; }
    .stat-danger .stat-icon-bg { background-color: #fee2e2; color: #991b1b; }

    /* Revenue Card */
    .revenue-card {
        background: white;
        border-radius: 25px;
        border: none;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    .revenue-header {
        background: linear-gradient(135deg, #6d28d9, #4c1d95);
        padding: 2rem;
        color: white;
        position: relative;
    }

    /* List Item Styling */
    .list-item-modern {
        padding: 1.25rem;
        border-bottom: 1px solid #f1f5f9;
        transition: background-color 0.2s;
    }
    .list-item-modern:last-child { border-bottom: none; }
    .list-item-modern:hover { background-color: #f8fafc; }

    .user-avatar {
        width: 45px;
        height: 45px;
        background-color: var(--c-purple-bg);
        color: var(--c-purple);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 1.2rem;
    }

    /* Badge Styles */
    .badge-modern {
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }
    .badge-success-soft { background-color: #dcfce7; color: #166534; }
    .badge-warning-soft { background-color: #fef3c7; color: #92400e; }
    .badge-info-soft { background-color: #e0f2fe; color: #075985; }

    /* Quick Action Buttons */
    .btn-quick {
        border-radius: 15px;
        padding: 1rem;
        font-weight: 600;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        height: 100%;
        transition: all 0.3s;
        border: 1px solid #e2e8f0;
        background: white;
        color: #475569;
        text-decoration: none;
    }
    .btn-quick:hover {
        border-color: var(--c-purple);
        color: var(--c-purple);
        background-color: var(--c-purple-bg);
        transform: translateY(-3px);
    }
    .btn-quick i { font-size: 1.5rem; }
</style>

<div class="dashboard-container">
    <div class="container-fluid">
        
        {{-- Header Dashboard --}}
        <div class="dashboard-header">
            <div style="position: absolute; top: -50px; right: -50px; width: 250px; height: 250px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
            <div style="position: absolute; bottom: -30px; left: 20%; width: 100px; height: 100px; background: rgba(168, 85, 247, 0.2); border-radius: 50%;"></div>

            <div class="row align-items-center position-relative z-2">
                <div class="col-md-8">
                    <h1 class="fw-bold mb-2 display-6">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard Admin
                    </h1>
                    <p class="mb-0 text-white-50 fs-5">Selamat datang kembali, <strong>{{ auth()->user()->name }}</strong>!</p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <span class="badge bg-white text-dark px-3 py-2 rounded-pill shadow-sm">
                        <i class="bi bi-calendar-event me-2"></i> {{ now()->format('d F Y') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Statistik Cards --}}
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="stat-card stat-primary">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-icon-bg">
                                <i class="bi bi-people"></i>
                            </div>
                            <h2 class="fw-bold mb-0 display-6">{{ $totalUsers }}</h2>
                            <p class="text-muted mb-0 fw-bold small text-uppercase mt-2">Total Users</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card stat-success">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-icon-bg">
                                <i class="bi bi-door-open"></i>
                            </div>
                            <h2 class="fw-bold mb-0 display-6">{{ $totalRooms }}</h2>
                            <p class="text-muted mb-0 fw-bold small text-uppercase mt-2">Total Rooms</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card stat-warning">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-icon-bg">
                                <i class="bi bi-hourglass-split"></i>
                            </div>
                            <h2 class="fw-bold mb-0 display-6">{{ $pendingBookings }}</h2>
                            <p class="text-muted mb-0 fw-bold small text-uppercase mt-2">Pending</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card stat-danger">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-icon-bg">
                                <i class="bi bi-calendar-check"></i>
                            </div>
                            <h2 class="fw-bold mb-0 display-6">{{ $totalBookings }}</h2>
                            <p class="text-muted mb-0 fw-bold small text-uppercase mt-2">Total Booking</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Revenue Card --}}
        <div class="row mb-5">
            <div class="col-12">
                <div class="revenue-card shadow-sm">
                    <div class="revenue-header">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <p class="mb-1 text-white-50 text-uppercase fw-bold ls-1 small">Pendapatan Bulan Ini</p>
                                <h1 class="display-3 fw-bold mb-0">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</h1>
                            </div>
                            <div class="col-md-4 text-end d-none d-md-block">
                                <i class="bi bi-graph-up-arrow text-white opacity-25" style="font-size: 5rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Lists Section --}}
        <div class="row g-4 mb-5">
            {{-- Booking Hari Ini --}}
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header bg-white border-0 py-3 px-4 rounded-top-4">
                        <h5 class="mb-0 fw-bold d-flex align-items-center">
                            <i class="bi bi-calendar-day text-purple-600 me-2" style="color: var(--c-purple);"></i> Booking Hari Ini
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        @forelse($todayBookings as $booking)
                            <div class="list-item-modern">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <div class="user-avatar me-3">
                                            {{ substr($booking->user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-1 text-dark">{{ $booking->user->name }}</h6>
                                            <div class="text-muted small d-flex align-items-center gap-2">
                                                <span><i class="bi bi-door-open"></i> {{ $booking->room->room_name }}</span>
                                                <span class="text-gray-300">|</span>
                                                <span><i class="bi bi-clock"></i> {{ \Carbon\Carbon::parse($booking->waktu_mulai)->format('H:i') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <span class="badge-modern {{ $booking->status == 'confirmed' ? 'badge-success-soft' : 'badge-warning-soft' }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center p-5">
                                <div class="bg-light rounded-circle d-inline-flex p-3 mb-3">
                                    <i class="bi bi-calendar-x text-muted fs-4"></i>
                                </div>
                                <p class="text-muted mb-0">Tidak ada jadwal booking untuk hari ini.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Booking Terbaru --}}
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header bg-white border-0 py-3 px-4 rounded-top-4">
                        <h5 class="mb-0 fw-bold d-flex align-items-center">
                            <i class="bi bi-clock-history text-purple-600 me-2" style="color: var(--c-purple);"></i> Aktivitas Terbaru
                        </h5>
                    </div>
                    <div class="card-body p-0" style="max-height: 400px; overflow-y: auto;">
                        @forelse($recentBookings as $booking)
                            <div class="list-item-modern">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <h6 class="fw-bold mb-0 text-dark">{{ $booking->user->name }}</h6>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($booking->tanggal)->format('d M Y') }}</small>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <div class="fw-bold text-success mb-1">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</div>
                                        <span class="badge-modern badge-info-soft">{{ ucfirst($booking->status) }}</span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center p-5">
                                <p class="text-muted mb-0">Belum ada data transaksi.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="row pb-4">
            <div class="col-12">
                <h5 class="fw-bold mb-3 text-dark px-2">Aksi Cepat</h5>
            </div>
            <div class="col-md-3 mb-3">
                <a href="{{ route('admin.bookings.index') }}" class="btn-quick">
                    <i class="bi bi-hourglass-split text-warning"></i>
                    <span>Cek Pending</span>
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="{{ route('admin.rooms.create') }}" class="btn-quick">
                    <i class="bi bi-plus-circle text-primary"></i>
                    <span>Tambah Room</span>
                </a>
            </div>
            
            {{-- TOMBOL BARU: EDIT LANDING PAGE --}}
            <div class="col-md-3 mb-3">
                <a href="{{ route('admin.landing.edit') }}" class="btn-quick">
                    <i class="bi bi-pencil-square text-info"></i>
                    <span>Edit Landing Page</span>
                </a>
            </div>

            <div class="col-md-3 mb-3">
                <a href="{{ route('admin.users.index') }}" class="btn-quick">
                    <i class="bi bi-people text-success"></i>
                    <span>Kelola User</span>
                </a>
            </div>
        </div>

    </div>
</div>
@endsection