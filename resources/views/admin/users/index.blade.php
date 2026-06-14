@extends('layouts.admin')

@section('title', 'Kelola Users - Admin')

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
    .btn-icon-info { background-color: #e0f2fe; color: #0284c7; }
    .btn-icon-info:hover { background-color: #0284c7; color: white; }

    .btn-icon-warning { background-color: #fef3c7; color: #d97706; }
    .btn-icon-warning:hover { background-color: #d97706; color: white; }
    
    .btn-icon-danger { background-color: #fee2e2; color: #991b1b; }
    .btn-icon-danger:hover { background-color: #991b1b; color: white; }

    /* User Avatar */
    .user-avatar-lg {
        width: 45px; 
        height: 45px; 
        background: var(--c-purple-bg); 
        color: var(--c-purple); 
        border-radius: 12px; 
        display: flex; 
        align-items: center; 
        justify-content: center;
        font-weight: bold;
        font-size: 1.2rem;
        margin-right: 15px;
    }

    /* Role Badge */
    .badge-role {
        padding: 6px 12px;
        border-radius: 30px;
        font-weight: 700;
        font-size: 0.7rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }
    .bg-role-admin { background-color: #fee2e2; color: #991b1b; }
    .bg-role-user { background-color: #dcfce7; color: #166534; }
</style>

<div class="dashboard-fixed-offset">
    <div class="container-fluid">
        
        {{-- Header Section --}}
        <div class="admin-header-card">
            <div style="position: absolute; top: -20px; right: -20px; width: 150px; height: 150px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
            <div class="position-relative z-2 d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-1">Kelola Users</h2>
                    <p class="mb-0 opacity-75">Manajemen data pengguna dan hak akses.</p>
                </div>
                <div class="d-none d-md-block">
                    <i class="bi bi-people" style="font-size: 3rem; opacity: 0.2;"></i>
                </div>
            </div>
        </div>

        {{-- Filter Section --}}
        <div class="filter-card">
            <form action="{{ route('admin.users.index') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label text-muted small fw-bold text-uppercase">Role</label>
                        <select name="role" class="form-select">
                            <option value="">Semua Role</option>
                            <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>User</option>
                            <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>
                    <div class="col-md-7">
                        <label class="form-label text-muted small fw-bold text-uppercase">Cari User</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" name="search" class="form-control border-start-0" placeholder="Cari berdasarkan nama atau email..." value="{{ request('search') }}">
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
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="text-center">Total Booking</th>
                            <th>Tanggal Daftar</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td><span class="text-muted small">{{ $user->id }}</span></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="user-avatar-lg">
                                            {{ substr($user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $user->name }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="text-muted">{{ $user->email }}</span></td>
                                <td>
                                    <span class="badge badge-role {{ $user->role == 'admin' ? 'bg-role-admin' : 'bg-role-user' }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border">{{ $user->reserves_count }}</span>
                                </td>
                                <td>
                                    <span class="text-muted small">{{ $user->created_at->format('d M Y') }}</span>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('admin.users.show', $user->id) }}" class="btn-icon btn-icon-info text-decoration-none" title="Detail User">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn-icon btn-icon-warning text-decoration-none" title="Edit User">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        
                                        @if($user->id != auth()->id())
                                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-icon btn-icon-danger" onclick="return confirm('Yakin ingin menghapus user ini?')" title="Hapus User">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="d-inline-block bg-light rounded-circle p-4 mb-3">
                                        <i class="bi bi-people text-muted" style="font-size: 2rem;"></i>
                                    </div>
                                    <p class="text-muted mb-0">Tidak ada user yang ditemukan.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($users->hasPages())
                <div class="card-footer bg-white border-top border-light py-3">
                    <div class="d-flex justify-content-end">
                        {{ $users->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection