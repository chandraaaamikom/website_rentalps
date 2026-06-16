@extends('layouts.app')

@section('title', 'Detail User - Rental PS')

@section('content')
@php
    $profileUser = $user ?? auth()->user();
@endphp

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

    .user-show-wrapper {
        max-width: 1200px;
        margin: 0 auto;
    }

    .page-hero {
        background:
            radial-gradient(circle at 80% 25%, rgba(168, 85, 247, 0.35), transparent 30%),
            linear-gradient(135deg, #080808 0%, #111827 55%, #3b0764 100%);
        border-radius: 32px;
        color: white;
        padding: 42px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 55px rgba(15, 23, 42, 0.18);
    }

    .page-hero::before {
        content: "";
        position: absolute;
        top: -70px;
        right: -70px;
        width: 220px;
        height: 220px;
        border: 1px solid rgba(255,255,255,0.12);
        border-radius: 50%;
    }

    .page-hero::after {
        content: "";
        position: absolute;
        bottom: -80px;
        left: 12%;
        width: 180px;
        height: 180px;
        background: rgba(126, 34, 206, 0.35);
        border-radius: 50%;
        filter: blur(55px);
    }

    .profile-card,
    .table-card {
        border: 0;
        border-radius: 28px;
        background: white;
        box-shadow: 0 16px 48px rgba(15, 23, 42, 0.09);
        overflow: hidden;
        border: 1px solid #eef2f7;
    }

    .profile-card .card-body {
        padding: 30px;
    }

    .table-card .card-header {
        background: white;
        border-bottom: 1px solid #eef2f7;
        padding: 22px 26px;
    }

    .table-card .card-body {
        padding: 0;
    }

    .profile-avatar {
        width: 118px;
        height: 118px;
        border-radius: 32px;
        background: var(--c-purple-soft);
        color: var(--c-purple);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 4.2rem;
        margin-bottom: 18px;
    }

    .badge-role {
        display: inline-block;
        padding: 8px 15px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 900;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .bg-role-admin {
        background: #fee2e2;
        color: #991b1b;
    }

    .bg-role-user {
        background: #dcfce7;
        color: #166534;
    }

    .detail-box {
        background: #f8fafc;
        border: 1px solid #eef2f7;
        border-radius: 20px;
        padding: 16px;
    }

    .detail-label {
        font-size: 11px;
        font-weight: 900;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: .05em;
        margin-bottom: 7px;
    }

    .detail-value {
        font-weight: 900;
        color: #0f172a;
        margin-bottom: 0;
    }

    .section-title {
        font-weight: 900;
        color: #0f172a;
        margin-bottom: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-title i {
        color: var(--c-purple);
    }

    .table thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .04em;
        white-space: nowrap;
        border-bottom: 1px solid #e5e7eb;
        font-weight: 900;
        padding: 1rem 1.25rem;
    }

    .table tbody td {
        vertical-align: middle;
        color: #0f172a;
        font-size: 14px;
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #f1f5f9;
    }

    .table tbody tr:hover {
        background: #f8fafc;
    }

    .badge-status {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 900;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .badge-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .badge-confirmed {
        background: #dcfce7;
        color: #166534;
    }

    .badge-finished {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .badge-canceled {
        background: #fee2e2;
        color: #991b1b;
    }

    .badge-no-show {
        background: #e5e7eb;
        color: #374151;
    }

    .empty-state {
        padding: 50px 20px;
        text-align: center;
        color: #64748b;
    }

    .btn-pill {
        border-radius: 999px;
        font-weight: 800;
        padding: 11px 24px;
        transition: all 0.25s ease;
    }

    .btn-purple {
        background: linear-gradient(135deg, var(--c-purple), var(--c-purple-light));
        color: white;
        border: none;
        box-shadow: 0 12px 28px rgba(126, 34, 206, 0.32);
    }

    .btn-purple:hover {
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 16px 34px rgba(126, 34, 206, 0.45);
    }

    .small-muted {
        color: #64748b;
        font-size: 12px;
    }

    @media (max-width: 768px) {
        .page-hero {
            padding: 30px;
            border-radius: 26px;
        }

        .profile-card .card-body {
            padding: 24px;
        }
    }
</style>

<div class="container py-5">
    <div class="user-show-wrapper">

        {{-- Header Section --}}
        <div class="page-hero mb-5">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center position-relative z-2">
                <div>
                    <h2 class="fw-bold display-6 mb-2">
                        <i class="bi bi-person-circle me-2"></i> Detail User
                    </h2>
                    <p class="mb-0 text-white-50 lead">
                        Lihat informasi akun dan riwayat booking kamu.
                    </p>
                </div>

                <div class="mt-4 mt-md-0">
                    <a href="{{ route('home') }}" class="btn btn-light rounded-pill px-4 fw-bold shadow-sm" style="color: var(--c-purple);">
                        <i class="bi bi-arrow-left me-2"></i> Kembali ke Home
                    </a>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card profile-card">
                    <div class="card-body text-center">
                        <div class="profile-avatar">
                            <i class="bi bi-person-circle"></i>
                        </div>

                        <h3 class="fw-bold mt-2 mb-1">
                            {{ $profileUser->name }}
                        </h3>

                        <p class="text-muted mb-3">
                            {{ $profileUser->email }}
                        </p>

                        <span class="badge-role {{ $profileUser->role == 'admin' ? 'bg-role-admin' : 'bg-role-user' }}">
                            {{ ucfirst($profileUser->role) }}
                        </span>

                        <hr class="my-4">

                        <div class="text-start d-grid gap-3">
                            <div class="detail-box">
                                <p class="detail-label">
                                    <i class="bi bi-calendar me-1"></i> Terdaftar
                                </p>
                                <p class="detail-value">
                                    {{ $profileUser->created_at->format('d M Y') }}
                                </p>
                            </div>

                            <div class="detail-box">
                                <p class="detail-label">
                                    <i class="bi bi-clock me-1"></i> Terakhir Update
                                </p>
                                <p class="detail-value">
                                    {{ $profileUser->updated_at->format('d M Y') }}
                                </p>
                            </div>

                            <div class="detail-box">
                                <p class="detail-label">
                                    <i class="bi bi-calendar-check me-1"></i> Total Booking
                                </p>
                                <p class="detail-value">
                                    {{ $profileUser->reserves->count() }} booking
                                </p>
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <a href="{{ route('home') }}" class="btn btn-purple btn-pill">
                                <i class="bi bi-house-door me-1"></i> Kembali ke Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card table-card mb-4">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
                            <div>
                                <h5 class="section-title">
                                    <i class="bi bi-calendar-check"></i>
                                    Riwayat Booking
                                </h5>
                                <small class="text-muted">
                                    Semua booking yang pernah kamu lakukan.
                                </small>
                            </div>

                            <span class="badge bg-dark rounded-pill px-3 py-2">
                                {{ $profileUser->reserves->count() }} Data
                            </span>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Room</th>
                                        <th>Tanggal</th>
                                        <th>Durasi</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($profileUser->reserves as $reserve)
                                        <tr>
                                            <td>
                                                <strong>{{ $reserve->room->room_name }}</strong>
                                                <div class="small-muted">
                                                    {{ $reserve->room->roomType->type_name }}
                                                </div>
                                            </td>

                                            <td>
                                                {{ \Carbon\Carbon::parse($reserve->tanggal)->format('d M Y') }}
                                            </td>

                                            <td>
                                                {{ $reserve->durasi_jam }} jam
                                            </td>

                                            <td>
                                                <strong class="text-success">
                                                    Rp {{ number_format($reserve->total_harga, 0, ',', '.') }}
                                                </strong>
                                            </td>

                                            <td>
                                                @php
                                                    $statusColors = [
                                                        'pending' => 'badge-pending',
                                                        'confirmed' => 'badge-confirmed',
                                                        'finished' => 'badge-finished',
                                                        'canceled' => 'badge-canceled',
                                                        'no-show' => 'badge-no-show'
                                                    ];
                                                @endphp

                                                <span class="badge-status {{ $statusColors[$reserve->status] ?? 'badge-no-show' }}">
                                                    {{ ucfirst($reserve->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5">
                                                <div class="empty-state">
                                                    <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle p-4 mb-3">
                                                        <i class="bi bi-calendar-x text-muted" style="font-size: 2rem;"></i>
                                                    </div>

                                                    <h5 class="fw-bold mb-1">
                                                        Belum ada riwayat booking
                                                    </h5>

                                                    <p class="mb-0">
                                                        Kamu belum pernah melakukan reservasi.
                                                    </p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <a href="{{ route('home') }}" class="btn btn-outline-dark btn-pill">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>

    </div>
</div>
@endsection