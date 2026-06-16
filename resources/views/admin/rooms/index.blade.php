@extends('layouts.admin')

@section('title', 'Kelola Rooms - Admin')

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

    .table-card {
        border: 0;
        border-radius: 22px;
        box-shadow: 0 10px 35px rgba(15, 23, 42, 0.08);
        overflow: hidden;
        margin-bottom: 22px;
        background: white;
    }

    .table-card .card-header {
        background: white;
        border-bottom: 1px solid #e5e7eb;
        padding: 20px 24px;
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

    .room-icon {
        width: 42px;
        height: 42px;
        border-radius: 14px;
        background: #f3e8ff;
        color: #7e22ce;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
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

    .bg-available-soft {
        background: #dcfce7;
        color: #166534;
    }

    .bg-occupied-soft {
        background: #fef3c7;
        color: #92400e;
    }

    .bg-maintenance-soft {
        background: #e5e7eb;
        color: #374151;
    }

    .badge-type {
        display: inline-block;
        background: #f3e8ff;
        color: #7e22ce;
        padding: 7px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
    }

    .btn-icon {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 999px;
        transition: all 0.2s;
        border: none;
    }

    .btn-icon-warning {
        background: #fef3c7;
        color: #92400e;
    }

    .btn-icon-warning:hover {
        background: #92400e;
        color: white;
    }

    .btn-icon-danger {
        background: #fee2e2;
        color: #991b1b;
    }

    .btn-icon-danger:hover {
        background: #991b1b;
        color: white;
    }

    .small-muted {
        color: #64748b;
        font-size: 12px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 22px;
    }

    .stat-card-mini {
        background: white;
        border-radius: 18px;
        padding: 18px;
        box-shadow: 0 10px 35px rgba(15, 23, 42, 0.08);
        border: 1px solid #eef2f7;
    }

    .stat-label {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: .04em;
        margin-bottom: 8px;
    }

    .stat-value {
        font-size: 28px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1;
    }

    .stat-sub {
        color: #64748b;
        font-size: 12px;
        margin-top: 8px;
    }

    .empty-state {
        padding: 50px 20px;
        text-align: center;
        color: #64748b;
    }

    .pagination {
        margin-bottom: 0;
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
                            Kelola Rooms
                        </h2>
                        <p class="mb-0 text-white-50">
                            Manajemen ruangan PlayStation Anda.
                        </p>
                    </div>

                    <a href="{{ route('admin.rooms.create') }}" class="btn btn-light btn-rounded">
                        Tambah Room
                    </a>
                </div>
            </div>
        </div>

        {{-- Statistik Bawah --}}
        <div class="stats-grid">
            <div class="stat-card-mini">
                <div class="stat-label">Total Rooms</div>
                <div class="stat-value">{{ $rooms->total() }}</div>
                <div class="stat-sub">Semua room yang tersedia</div>
            </div>

            <div class="stat-card-mini">
                <div class="stat-label">Available</div>
                <div class="stat-value text-success">
                    {{ \App\Models\Room::where('status', 'available')->count() }}
                </div>
                <div class="stat-sub">Siap digunakan</div>
            </div>

            <div class="stat-card-mini">
                <div class="stat-label">Maintenance</div>
                <div class="stat-value text-secondary">
                    {{ \App\Models\Room::where('status', 'maintenance')->count() }}
                </div>
                <div class="stat-sub">Sedang perbaikan</div>
            </div>
        </div>

        {{-- Table Section --}}
        <div class="card table-card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
                    <div>
                        <h5 class="fw-bold mb-0">List Rooms</h5>
                        <small class="text-muted">
                            Data room yang digunakan untuk proses reservasi customer.
                        </small>
                    </div>

                    @if(method_exists($rooms, 'total'))
                        <span class="badge bg-dark rounded-pill px-3 py-2">
                            {{ $rooms->total() }} Data
                        </span>
                    @endif
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Room</th>
                                <th>Tipe Konsol</th>
                                <th>Harga / Jam</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($rooms as $room)
                                @php
                                    $statusBadge = match($room->status) {
                                        'available' => 'bg-available-soft',
                                        'occupied' => 'bg-occupied-soft',
                                        default => 'bg-maintenance-soft'
                                    };

                                    $statusIcon = match($room->status) {
                                        'available' => 'check-circle-fill',
                                        'occupied' => 'controller',
                                        default => 'tools'
                                    };
                                @endphp

                                <tr>
                                    <td>
                                        <strong>#{{ $room->id }}</strong>
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="room-icon me-3">
                                                <i class="bi bi-display fs-5"></i>
                                            </div>

                                            <div>
                                                <strong>{{ $room->room_name }}</strong>
                                                <div class="small-muted">Room rental PlayStation</div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="badge-type">
                                            {{ $room->roomType->type_name }}
                                        </span>
                                    </td>

                                    <td>
                                        <strong class="text-success">
                                            Rp {{ number_format($room->roomType->price_per_hour, 0, ',', '.') }}
                                        </strong>
                                    </td>

                                    <td>
                                        <span class="badge-status {{ $statusBadge }}">
                                            <i class="bi bi-{{ $statusIcon }} me-1"></i>
                                            {{ ucfirst($room->status) }}
                                        </span>
                                    </td>

                                    <td class="text-end">
                                        <div class="d-flex justify-content-end gap-2 flex-wrap">
                                            <a href="{{ route('admin.rooms.edit', $room->id) }}"
                                               class="btn-icon btn-icon-warning text-decoration-none"
                                               title="Edit Room">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            
                                            <form action="{{ route('admin.rooms.destroy', $room->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn-icon btn-icon-danger"
                                                        onclick="return confirm('Yakin ingin menghapus room ini?')"
                                                        title="Hapus Room">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="empty-state">
                                            <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle p-4 mb-3">
                                                <i class="bi bi-inbox text-muted" style="font-size: 2rem;"></i>
                                            </div>

                                            <h5 class="fw-bold mb-1">
                                                Belum ada room
                                            </h5>

                                            <p class="mb-3">
                                                Data room akan muncul setelah admin menambahkan room baru.
                                            </p>

                                            <a href="{{ route('admin.rooms.create') }}" class="btn btn-purple btn-rounded px-4">
                                                Tambah Sekarang
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            @if($rooms->hasPages())
                <div class="card-footer bg-white border-0 p-4">
                    <div class="d-flex justify-content-end">
                        {{ $rooms->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection