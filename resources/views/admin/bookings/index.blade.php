@extends('layouts.admin')

@section('title', 'Kelola Bookings - Admin')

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

    /* Filter Card */
    .filter-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        padding: 1.5rem;
        margin-bottom: 2rem;
    }

    .form-control, .form-select {
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        padding: 0.6rem 1rem;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: var(--c-purple-light);
        box-shadow: 0 0 0 4px rgba(126, 34, 206, 0.1);
    }

    .btn-filter {
        background-color: var(--c-dark);
        color: white;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s;
    }
    .btn-filter:hover {
        background-color: var(--c-purple);
        color: white;
        transform: translateY(-2px);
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

    /* Status Badges */
    .badge-status {
        padding: 6px 12px;
        border-radius: 30px;
        font-weight: 700;
        font-size: 0.7rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }
    .bg-pending-soft { background-color: #fffbeb; color: #b45309; }
    .bg-confirmed-soft { background-color: #dcfce7; color: #15803d; }
    .bg-finished-soft { background-color: #f3e8ff; color: #6b21a8; }
    .bg-canceled-soft { background-color: #fee2e2; color: #b91c1c; }
    .bg-noshow-soft { background-color: #f1f5f9; color: #475569; }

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
    .btn-icon-success { background-color: #dcfce7; color: #166534; }
    .btn-icon-success:hover { background-color: #166534; color: white; }
    
    .btn-icon-danger { background-color: #fee2e2; color: #991b1b; }
    .btn-icon-danger:hover { background-color: #991b1b; color: white; }

    .user-avatar {
        width: 40px; 
        height: 40px; 
        background: var(--c-purple-bg); 
        color: var(--c-purple); 
        border-radius: 12px; 
        display: flex; 
        align-items: center; 
        justify-content: center;
        font-weight: bold;
        margin-right: 12px;
    }
</style>

<div class="dashboard-fixed-offset">
    <div class="container-fluid">
        
        {{-- Header Section --}}
        <div class="admin-header-card">
            <div style="position: absolute; top: -20px; right: -20px; width: 150px; height: 150px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
            <div class="position-relative z-2 d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-1">Kelola Bookings</h2>
                    <p class="mb-0 opacity-75">Pantau dan kelola semua reservasi pelanggan.</p>
                </div>
                <div class="d-none d-md-block">
                    <i class="bi bi-calendar-check" style="font-size: 3rem; opacity: 0.2;"></i>
                </div>
            </div>
        </div>

        {{-- Filter Section --}}
        <div class="filter-card">
            <form action="{{ route('admin.bookings.index') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label text-muted small fw-bold text-uppercase">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="finished" {{ request('status') == 'finished' ? 'selected' : '' }}>Finished</option>
                            <option value="canceled" {{ request('status') == 'canceled' ? 'selected' : '' }}>Canceled</option>
                            <option value="no-show" {{ request('status') == 'no-show' ? 'selected' : '' }}>No-Show</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-muted small fw-bold text-uppercase">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted small fw-bold text-uppercase">Cari User</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" name="search" class="form-control border-start-0" placeholder="Nama atau email user..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-filter w-100 py-2">
                            Terapkan Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Table Section --}}
        <div class="table-card">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Pelanggan</th>
                            <th>Detail Ruangan</th>
                            <th>Jadwal Main</th>
                            <th class="text-center">Durasi</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reserves as $reserve)
                            @php
                                $badgeClass = match($reserve->status) {
                                    'pending' => 'bg-pending-soft',
                                    'confirmed' => 'bg-confirmed-soft',
                                    'finished' => 'bg-finished-soft',
                                    'canceled' => 'bg-canceled-soft',
                                    'no-show' => 'bg-noshow-soft',
                                    default => 'bg-light text-dark'
                                };
                            @endphp
                            <tr>
                                <td><span class="text-muted small">{{ $reserve->id }}</span></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="user-avatar">
                                            {{ substr($reserve->user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $reserve->user->name }}</div>
                                            <div class="text-muted small" style="font-size: 0.8rem;">{{ $reserve->user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $reserve->room->room_name }}</div>
                                    <div class="badge bg-light text-muted border fw-normal" style="font-size: 0.7rem;">
                                        {{ $reserve->room->roomType->type_name }}
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-calendar4 text-muted me-2"></i>
                                        <div>
                                            <div class="fw-bold text-dark">{{ \Carbon\Carbon::parse($reserve->tanggal)->format('d M Y') }}</div>
                                            <div class="text-muted small">
                                                {{ \Carbon\Carbon::parse($reserve->waktu_mulai)->format('H:i') }} - 
                                                {{ \Carbon\Carbon::parse($reserve->waktu_selesai)->format('H:i') }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="fw-bold">{{ $reserve->durasi_jam }}</span> <small class="text-muted">Jam</small>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark">Rp {{ number_format($reserve->total_harga, 0, ',', '.') }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-status {{ $badgeClass }}">
                                        {{ ucfirst($reserve->status) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        @if($reserve->status == 'pending')
                                            <form action="{{ route('admin.bookings.confirm', $reserve->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn-icon btn-icon-success" title="Konfirmasi Booking" onclick="return confirm('Konfirmasi booking ini?')">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>
                                        @endif
                                        
                                        @if(in_array($reserve->status, ['pending', 'confirmed']))
                                            <form action="{{ route('admin.bookings.cancel', $reserve->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn-icon btn-icon-danger" title="Batalkan Booking" onclick="return confirm('Yakin ingin membatalkan booking ini?')">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </form>
                                        @endif
                                        
                                        {{-- Jika status sudah final, tidak ada aksi --}}
                                        @if(!in_array($reserve->status, ['pending', 'confirmed']))
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="d-inline-block bg-light rounded-circle p-4 mb-3">
                                        <i class="bi bi-inbox text-muted" style="font-size: 2rem;"></i>
                                    </div>
                                    <p class="text-muted mb-0">Tidak ada data booking yang ditemukan.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($reserves->hasPages())
                <div class="card-footer bg-white border-top border-light py-3">
                    <div class="d-flex justify-content-end">
                        {{ $reserves->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection