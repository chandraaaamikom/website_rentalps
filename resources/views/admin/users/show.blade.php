@extends('layouts.admin')

@section('title', 'Detail User - Admin')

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

    .package-wrapper {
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
        bottom: -45px;
        left: 22%;
        width: 120px;
        height: 120px;
        background: rgba(168, 85, 247, 0.25);
        border-radius: 50%;
    }

    .profile-card,
    .table-card {
        border: 0;
        border-radius: 22px;
        box-shadow: 0 10px 35px rgba(15, 23, 42, 0.08);
        overflow: hidden;
        background: white;
    }

    .profile-card .card-body {
        padding: 28px;
    }

    .table-card .card-header {
        background: white;
        border-bottom: 1px solid #e5e7eb;
        padding: 20px 24px;
    }

    .profile-avatar {
        width: 110px;
        height: 110px;
        border-radius: 28px;
        background: #f3e8ff;
        color: #7e22ce;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 4rem;
        margin-bottom: 18px;
    }

    .badge-role {
        display: inline-block;
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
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
        border-radius: 18px;
        padding: 16px;
    }

    .detail-label {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: .04em;
        margin-bottom: 6px;
    }

    .detail-value {
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 0;
    }

    .table thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .04em;
        white-space: nowrap;
        border-bottom: 1px solid #e5e7eb;
        font-weight: 800;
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
        padding: 7px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
        text-transform: capitalize;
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

    .empty-state {
        padding: 45px 20px;
        text-align: center;
        color: #64748b;
    }

    .small-muted {
        color: #64748b;
        font-size: 12px;
    }

    @media (max-width: 768px) {
        .page-header {
            padding: 22px;
        }
    }
</style>

<div class="container py-4">
    <div class="package-wrapper">

        {{-- Header Section --}}
        <div class="page-header shadow-sm">
            <div class="position-relative">
                <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                    <div>
                        <h2 class="fw-bold mb-1">
                            <i class="bi bi-person me-2"></i> Detail User
                        </h2>
                        <p class="mb-0 text-white-50">
                            Lihat informasi user dan riwayat booking yang pernah dilakukan.
                        </p>
                    </div>

                    <a href="{{ route('admin.users.index') }}" class="btn btn-light btn-rounded">
                        <i class="bi bi-arrow-left-circle-fill me-1"></i> Kembali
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

                        <h3 class="fw-bold mt-2 mb-1">{{ $user->name }}</h3>
                        <p class="text-muted mb-3">{{ $user->email }}</p>

                        <span class="badge-role {{ $user->role == 'admin' ? 'bg-role-admin' : 'bg-role-user' }}">
                            {{ ucfirst($user->role) }}
                        </span>

                        <hr class="my-4">

                        <div class="text-start d-grid gap-3">
                            <div class="detail-box">
                                <p class="detail-label">
                                    <i class="bi bi-calendar me-1"></i> Terdaftar
                                </p>
                                <p class="detail-value">
                                    {{ $user->created_at->format('d M Y') }}
                                </p>
                            </div>

                            <div class="detail-box">
                                <p class="detail-label">
                                    <i class="bi bi-clock me-1"></i> Terakhir Update
                                </p>
                                <p class="detail-value">
                                    {{ $user->updated_at->format('d M Y') }}
                                </p>
                            </div>

                            <div class="detail-box">
                                <p class="detail-label">
                                    <i class="bi bi-calendar-check me-1"></i> Total Booking
                                </p>
                                <p class="detail-value">
                                    {{ $user->reserves->count() }} booking
                                </p>
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-purple btn-rounded">
                                <i class="bi bi-pencil-square me-1"></i> Edit User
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
                                <h5 class="fw-bold mb-0">
                                    <i class="bi bi-calendar-check me-1" style="color: var(--c-purple);"></i>
                                    Riwayat Booking
                                </h5>
                                <small class="text-muted">
                                    Semua booking yang pernah dibuat oleh user ini.
                                </small>
                            </div>

                            <span class="badge bg-dark rounded-pill px-3 py-2">
                                {{ $user->reserves->count() }} Data
                            </span>
                        </div>
                    </div>

                    <div class="card-body p-0">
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
                                    @forelse($user->reserves as $reserve)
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
                                                        User ini belum pernah melakukan reservasi.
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

                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-dark btn-rounded">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>

    </div>
</div>
@endsection