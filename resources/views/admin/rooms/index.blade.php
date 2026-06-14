@extends('layouts.admin')

@section('title', 'Kelola Rooms - Admin')

@section('content')
<style>
    /* Custom CSS Admin Theme - Ungu Hitam Putih */
    :root {
        --c-dark: #0f0f0f;
        --c-purple: #7e22ce;
        --c-purple-light: #a855f7;
        --c-purple-bg: #f3e8ff;
    }

    .dashboard-fixed-offset {
        padding-top: 30px; 
        padding-bottom: 40px;
        background-color: #f8fafc;
    }

    /* Header Ungu Gradient */
    .admin-header-card {
        background: linear-gradient(135deg, var(--c-dark) 0%, var(--c-purple) 100%);
        border-radius: 20px;
        color: white;
        padding: 2rem;
        position: relative;
        overflow: hidden;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(126, 34, 206, 0.15);
    }

    /* Table Styling Modern */
    .table-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        overflow: hidden;
    }

    .table thead th {
        background-color: #f8fafc;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        padding: 1.2rem 1.5rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .table tbody td {
        padding: 1.2rem 1.5rem;
        vertical-align: middle;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
    }

    .table tbody tr:hover {
        background-color: #fdfbff; /* Ungu sangat muda saat hover */
    }

    /* Action Buttons */
    .btn-icon {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        transition: all 0.2s;
        border: none;
    }
    .btn-icon-warning { background-color: #fef3c7; color: #d97706; }
    .btn-icon-warning:hover { background-color: #d97706; color: white; }
    
    .btn-icon-danger { background-color: #fee2e2; color: #991b1b; }
    .btn-icon-danger:hover { background-color: #991b1b; color: white; }

    .btn-add {
        background-color: white;
        color: var(--c-purple);
        font-weight: 600;
        border-radius: 50px;
        padding: 10px 24px;
        transition: all 0.3s;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .btn-add:hover {
        background-color: #f3f4f6;
        transform: translateY(-2px);
    }

    /* Badge Status */
    .badge-status {
        padding: 6px 12px;
        border-radius: 30px;
        font-weight: 700;
        font-size: 0.7rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }
    .bg-available-soft { background-color: #dcfce7; color: #166534; }
    .bg-occupied-soft { background-color: #fef3c7; color: #92400e; }
    .bg-maintenance-soft { background-color: #f1f5f9; color: #475569; }

    /* Type Badge */
    .badge-type {
        background-color: var(--c-purple-bg);
        color: var(--c-purple);
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    /* Stat Cards */
    .stat-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        border: none;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .stat-text-label { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; font-weight: 700; margin-bottom: 0.25rem; }
    .stat-text-value { font-size: 1.5rem; font-weight: 800; margin-bottom: 0; color: #0f172a; }
    .stat-icon { font-size: 2.5rem; opacity: 0.2; }
</style>

<div class="dashboard-fixed-offset">
    <div class="container-fluid">
        
        {{-- Header Section --}}
        <div class="admin-header-card">
            <div style="position: absolute; top: -20px; right: -20px; width: 150px; height: 150px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
            <div class="position-relative z-2 d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-1">Kelola Rooms</h2>
                    <p class="mb-0 opacity-75">Manajemen ruangan PlayStation Anda.</p>
                </div>
                <div>
                    <a href="{{ route('admin.rooms.create') }}" class="btn btn-add text-decoration-none d-flex align-items-center gap-2">
                        <i class="bi bi-plus-circle-fill fs-5"></i> Tambah Room
                    </a>
                </div>
            </div>
        </div>

        {{-- Table Section --}}
        <div class="table-card mb-4">
            <div class="table-responsive">
                <table class="table mb-0">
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
                                <td><span class="text-muted small">{{ $room->id }}</span></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded-circle p-2 me-3 text-dark">
                                            <i class="bi bi-display fs-5"></i>
                                        </div>
                                        <span class="fw-bold text-dark">{{ $room->room_name }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge-type">{{ $room->roomType->type_name }}</span>
                                </td>
                                <td>
                                    <span class="fw-bold text-success">Rp {{ number_format($room->roomType->price_per_hour, 0, ',', '.') }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-status {{ $statusBadge }}">
                                        <i class="bi bi-{{ $statusIcon }} me-1"></i> {{ ucfirst($room->status) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('admin.rooms.edit', $room->id) }}" class="btn-icon btn-icon-warning text-decoration-none" title="Edit Room">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        
                                        <form action="{{ route('admin.rooms.destroy', $room->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon btn-icon-danger" onclick="return confirm('Yakin ingin menghapus room ini?')" title="Hapus Room">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="d-inline-block bg-light rounded-circle p-4 mb-3">
                                        <i class="bi bi-inbox text-muted" style="font-size: 2rem;"></i>
                                    </div>
                                    <p class="text-muted mb-0">Belum ada room yang ditambahkan.</p>
                                    <a href="{{ route('admin.rooms.create') }}" class="btn btn-sm btn-outline-primary mt-3 rounded-pill px-4">Tambah Sekarang</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($rooms->hasPages())
                <div class="card-footer bg-white border-top border-light py-3">
                    <div class="d-flex justify-content-end">
                        {{ $rooms->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @endif
        </div>

        {{-- Statistik Bawah --}}
        <div class="row g-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <div>
                        <p class="stat-text-label">Total Rooms</p>
                        <h3 class="stat-text-value">{{ $rooms->total() }}</h3>
                    </div>
                    <i class="bi bi-door-open stat-icon text-primary"></i>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div>
                        <p class="stat-text-label">Available</p>
                        <h3 class="stat-text-value text-success">
                            {{ \App\Models\Room::where('status', 'available')->count() }}
                        </h3>
                    </div>
                    <i class="bi bi-check-circle stat-icon text-success"></i>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div>
                        <p class="stat-text-label">Maintenance</p>
                        <h3 class="stat-text-value text-secondary">
                            {{ \App\Models\Room::where('status', 'maintenance')->count() }}
                        </h3>
                    </div>
                    <i class="bi bi-tools stat-icon text-secondary"></i>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection