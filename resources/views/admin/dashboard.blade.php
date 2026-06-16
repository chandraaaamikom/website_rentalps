@extends('layouts.admin')

@section('title', 'Dashboard Admin - Rental PS')

@section('content')
<style>
    body {
        background: #f8fafc;
    }

    :root {
        --c-dark: #0f0f0f;
        --c-purple: #7e22ce;
        --c-purple-light: #a855f7;
        --c-purple-bg: #f3e8ff;
    }

    .admin-dashboard-wrapper {
        max-width: 1300px;
        margin: 0 auto;
    }

    .page-header {
        background: linear-gradient(135deg, #111827 0%, #7e22ce 100%);
        border-radius: 24px;
        color: white;
        padding: 28px;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
        content: "";
        position: absolute;
        top: -60px;
        right: -60px;
        width: 170px;
        height: 170px;
        background: rgba(255,255,255,0.12);
        border-radius: 50%;
    }

    .page-header::after {
        content: "";
        position: absolute;
        bottom: -40px;
        left: 22%;
        width: 110px;
        height: 110px;
        background: rgba(168, 85, 247, 0.25);
        border-radius: 50%;
    }

    .btn-rounded {
        border-radius: 999px;
        font-weight: 700;
    }

    .btn-purple {
        background: #7e22ce;
        border-color: #7e22ce;
        color: white;
    }

    .btn-purple:hover {
        background: #6b21a8;
        border-color: #6b21a8;
        color: white;
    }

    .small-muted {
        color: #64748b;
        font-size: 12px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 22px;
    }

    .stat-card-mini {
        background: white;
        border-radius: 18px;
        padding: 18px;
        box-shadow: 0 10px 35px rgba(15, 23, 42, 0.08);
        border: 1px solid #eef2f7;
        transition: all 0.25s ease;
    }

    .stat-card-mini:hover {
        transform: translateY(-3px);
        box-shadow: 0 16px 40px rgba(15, 23, 42, 0.12);
    }

    .stat-card-mini .stat-label {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: .04em;
        margin-bottom: 8px;
    }

    .stat-card-mini .stat-value {
        font-size: 28px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1;
    }

    .stat-card-mini .stat-sub {
        font-size: 12px;
        color: #64748b;
        margin-top: 8px;
    }

    .stat-icon-mini {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.45rem;
        margin-bottom: 14px;
    }

    .stat-primary .stat-icon-mini {
        background: #f3e8ff;
        color: #7e22ce;
    }

    .stat-success .stat-icon-mini {
        background: #dcfce7;
        color: #166534;
    }

    .stat-warning .stat-icon-mini {
        background: #fef3c7;
        color: #92400e;
    }

    .stat-danger .stat-icon-mini {
        background: #fee2e2;
        color: #991b1b;
    }

    .revenue-card {
        border: 0;
        border-radius: 22px;
        box-shadow: 0 10px 35px rgba(15, 23, 42, 0.08);
        overflow: hidden;
        margin-bottom: 22px;
    }

    .revenue-header {
        background: linear-gradient(135deg, #111827 0%, #7e22ce 100%);
        padding: 28px;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .revenue-header::before {
        content: "";
        position: absolute;
        top: -50px;
        right: -50px;
        width: 150px;
        height: 150px;
        background: rgba(255,255,255,0.12);
        border-radius: 50%;
    }

    .dashboard-list-card {
        border: 0;
        border-radius: 22px;
        box-shadow: 0 10px 35px rgba(15, 23, 42, 0.08);
        overflow: hidden;
        height: 100%;
    }

    .dashboard-list-card .card-header {
        background: white;
        border-bottom: 1px solid #e5e7eb;
        padding: 20px 24px;
    }

    .list-item-modern {
        padding: 1.25rem;
        border-bottom: 1px solid #f1f5f9;
        transition: background-color 0.2s;
    }

    .list-item-modern:last-child {
        border-bottom: none;
    }

    .list-item-modern:hover {
        background-color: #f8fafc;
    }

    .user-avatar {
        width: 45px;
        height: 45px;
        background-color: var(--c-purple-bg);
        color: var(--c-purple);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 900;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .badge-modern {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
        text-transform: capitalize;
        white-space: nowrap;
    }

    .badge-success-soft {
        background: #dcfce7;
        color: #166534;
    }

    .badge-warning-soft {
        background: #fef3c7;
        color: #92400e;
    }

    .badge-info-soft {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .empty-state {
        padding: 50px 20px;
        text-align: center;
        color: #64748b;
    }

    .quick-title {
        font-weight: 900;
        color: #0f172a;
        margin-bottom: 14px;
    }

    .btn-quick {
        border-radius: 18px;
        padding: 18px;
        font-weight: 800;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 100%;
        transition: all 0.25s ease;
        border: 1px solid #eef2f7;
        background: white;
        color: #475569;
        text-decoration: none;
        box-shadow: 0 10px 35px rgba(15, 23, 42, 0.08);
    }

    .btn-quick:hover {
        border-color: var(--c-purple);
        color: var(--c-purple);
        background-color: var(--c-purple-bg);
        transform: translateY(-3px);
    }

    .btn-quick i {
        font-size: 1.6rem;
    }

    @media (max-width: 992px) {
        .stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 576px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .page-header {
            padding: 22px;
        }

        .revenue-header {
            padding: 22px;
        }
    }
</style>

<div class="container py-4">
    <div class="admin-dashboard-wrapper">

        {{-- Header Dashboard --}}
        <div class="page-header shadow-sm">
            <div class="position-relative">
                <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                    <div>
                        <h2 class="fw-bold mb-1">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard Admin
                        </h2>
                        <p class="mb-0 text-white-50">
                            Selamat datang kembali, <strong>{{ auth()->user()->name }}</strong>!
                        </p>
                    </div>

                    <span class="btn btn-light btn-rounded">
                        <i class="bi bi-calendar-event me-2"></i> {{ now()->format('d F Y') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Statistik Cards --}}
        <div class="stats-grid">
            <div class="stat-card-mini stat-primary">
                <div class="stat-icon-mini">
                    <i class="bi bi-people"></i>
                </div>
                <div class="stat-label">Total Users</div>
                <div class="stat-value">{{ $totalUsers }}</div>
                <div class="stat-sub">Semua akun user</div>
            </div>

            <div class="stat-card-mini stat-success">
                <div class="stat-icon-mini">
                    <i class="bi bi-door-open"></i>
                </div>
                <div class="stat-label">Total Rooms</div>
                <div class="stat-value">{{ $totalRooms }}</div>
                <div class="stat-sub">Ruangan tersedia</div>
            </div>

            <div class="stat-card-mini stat-warning">
                <div class="stat-icon-mini">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div class="stat-label">Pending</div>
                <div class="stat-value text-warning">{{ $pendingBookings }}</div>
                <div class="stat-sub">Menunggu proses</div>
            </div>

            <div class="stat-card-mini stat-danger">
                <div class="stat-icon-mini">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div class="stat-label">Total Booking</div>
                <div class="stat-value">{{ $totalBookings }}</div>
                <div class="stat-sub">Semua reservasi</div>
            </div>
        </div>

        {{-- Revenue Card --}}
        <div class="revenue-card">
            <div class="revenue-header">
                <div class="row align-items-center position-relative">
                    <div class="col-md-8">
                        <p class="mb-1 text-white-50 text-uppercase fw-bold small">
                            Pendapatan Bulan Ini
                        </p>
                        <h1 class="display-4 fw-bold mb-0">
                            Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}
                        </h1>
                    </div>

                    <div class="col-md-4 text-end d-none d-md-block">
                        <i class="bi bi-graph-up-arrow text-white opacity-25" style="font-size: 5rem;"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Lists Section --}}
        <div class="row g-4 mb-5">
            {{-- Booking Hari Ini --}}
            <div class="col-lg-6">
                <div class="card dashboard-list-card">
                    <div class="card-header">
                        <h5 class="mb-0 fw-bold d-flex align-items-center">
                            <i class="bi bi-calendar-day me-2" style="color: var(--c-purple);"></i>
                            Booking Hari Ini
                        </h5>
                    </div>

                    <div class="card-body p-0">
                        @forelse($todayBookings as $booking)
                            <div class="list-item-modern">
                                <div class="d-flex justify-content-between align-items-center gap-3">
                                    <div class="d-flex align-items-center">
                                        <div class="user-avatar me-3">
                                            {{ substr($booking->user->name, 0, 1) }}
                                        </div>

                                        <div>
                                            <h6 class="fw-bold mb-1 text-dark">
                                                {{ $booking->user->name }}
                                            </h6>

                                            <div class="small-muted d-flex align-items-center gap-2 flex-wrap">
                                                <span>
                                                    <i class="bi bi-door-open"></i>
                                                    {{ $booking->room->room_name }}
                                                </span>
                                                <span>|</span>
                                                <span>
                                                    <i class="bi bi-clock"></i>
                                                    {{ \Carbon\Carbon::parse($booking->waktu_mulai)->format('H:i') }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <span class="badge-modern {{ $booking->status == 'confirmed' ? 'badge-success-soft' : 'badge-warning-soft' }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state">
                                <div class="bg-light rounded-circle d-inline-flex p-3 mb-3">
                                    <i class="bi bi-calendar-x text-muted fs-4"></i>
                                </div>
                                <h6 class="fw-bold mb-1">Belum ada booking hari ini</h6>
                                <p class="mb-0">Tidak ada jadwal booking untuk hari ini.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Booking Terbaru --}}
            <div class="col-lg-6">
                <div class="card dashboard-list-card">
                    <div class="card-header">
                        <h5 class="mb-0 fw-bold d-flex align-items-center">
                            <i class="bi bi-clock-history me-2" style="color: var(--c-purple);"></i>
                            Aktivitas Terbaru
                        </h5>
                    </div>

                    <div class="card-body p-0" style="max-height: 400px; overflow-y: auto;">
                        @forelse($recentBookings as $booking)
                            <div class="list-item-modern">
                                <div class="d-flex justify-content-between align-items-center gap-3">
                                    <div>
                                        <h6 class="fw-bold mb-1 text-dark">
                                            {{ $booking->user->name }}
                                        </h6>

                                        <div class="small-muted">
                                            <i class="bi bi-calendar-event me-1"></i>
                                            {{ \Carbon\Carbon::parse($booking->tanggal)->format('d M Y') }}
                                        </div>
                                    </div>

                                    <div class="text-end">
                                        <div class="fw-bold text-success mb-1">
                                            Rp {{ number_format($booking->total_harga, 0, ',', '.') }}
                                        </div>

                                        <span class="badge-modern badge-info-soft">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state">
                                <h6 class="fw-bold mb-1">Belum ada transaksi</h6>
                                <p class="mb-0">Data transaksi terbaru akan muncul di sini.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="row pb-4">
            <div class="col-12">
                <h5 class="quick-title px-1">
                    Aksi Cepat
                </h5>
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