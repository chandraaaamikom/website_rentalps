@extends('layouts.admin')

@section('title', 'Kelola Users - Admin')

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

    .filter-card,
    .table-card {
        border: 0;
        border-radius: 22px;
        box-shadow: 0 10px 35px rgba(15, 23, 42, 0.08);
        overflow: hidden;
        margin-bottom: 22px;
        background: white;
    }

    .filter-card .card-body {
        padding: 24px;
    }

    .table-card .card-header {
        background: white;
        border-bottom: 1px solid #e5e7eb;
        padding: 20px 24px;
    }

    .form-label {
        font-size: 14px;
        color: #0f172a;
        font-weight: 800;
    }

    .form-control,
    .form-select {
        border-radius: 16px;
        border: 1px solid #e5e7eb;
        padding: 10px 14px;
        color: #0f172a;
        transition: all 0.2s ease;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #a855f7;
        box-shadow: 0 0 0 0.2rem rgba(168, 85, 247, 0.16);
    }

    .input-group-text {
        border-radius: 16px 0 0 16px;
        border: 1px solid #e5e7eb;
        background: #f8fafc;
    }

    .form-control.border-start-0 {
        border-radius: 0 16px 16px 0;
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

    .user-avatar-lg {
        width: 45px;
        height: 45px;
        background: #f3e8ff;
        color: #7e22ce;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 900;
        font-size: 1.2rem;
        margin-right: 15px;
        flex-shrink: 0;
    }

    .badge-role {
        display: inline-block;
        padding: 7px 12px;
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

    .btn-icon-info {
        background: #e0f2fe;
        color: #0369a1;
    }

    .btn-icon-info:hover {
        background: #0369a1;
        color: white;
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

    .empty-state {
        padding: 50px 20px;
        text-align: center;
        color: #64748b;
    }

    .small-muted {
        color: #64748b;
        font-size: 12px;
    }

    .pagination {
        margin-bottom: 0;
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
                            Kelola Users
                        </h2>
                        <p class="mb-0 text-white-50">
                            Manajemen data pengguna dan hak akses.
                        </p>
                    </div>

                    <div class="d-none d-md-block">
                    </div>
                </div>
            </div>
        </div>

        {{-- Filter Section --}}
        <div class="card filter-card">
            <div class="card-body">
                <form action="{{ route('admin.users.index') }}" method="GET">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label">Role</label>
                            <select name="role" class="form-select">
                                <option value="">Semua Role</option>
                                <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>User</option>
                                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                        </div>

                        <div class="col-md-7">
                            <label class="form-label">Cari User</label>
                            <div class="input-group">
                                <span class="input-group-text border-end-0">
                                    <i class="bi bi-search text-muted"></i>
                                </span>
                                <input type="text"
                                       name="search"
                                       class="form-control border-start-0"
                                       placeholder="Cari berdasarkan nama atau email..."
                                       value="{{ request('search') }}">
                            </div>
                        </div>

                        <div class="col-md-2">
                            <button type="submit" class="btn btn-purple btn-rounded w-100 py-2">
                                Terapkan Filter
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Table Section --}}
        <div class="card table-card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
                    <div>
                        <h5 class="fw-bold mb-0">List Users</h5>
                        <small class="text-muted">
                            Data user yang terdaftar pada sistem rental PS.
                        </small>
                    </div>

                    @if(method_exists($users, 'total'))
                        <span class="badge bg-dark rounded-pill px-3 py-2">
                            {{ $users->total() }} Data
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
                                    <td>
                                        <strong>#{{ $user->id }}</strong>
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="user-avatar-lg">
                                                {{ substr($user->name, 0, 1) }}
                                            </div>

                                            <div>
                                                <div class="fw-bold text-dark">{{ $user->name }}</div>
                                                <div class="small-muted">User Rental PS</div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="text-muted">{{ $user->email }}</span>
                                    </td>

                                    <td>
                                        <span class="badge-role {{ $user->role == 'admin' ? 'bg-role-admin' : 'bg-role-user' }}">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <span class="badge bg-light text-dark border rounded-pill px-3 py-2">
                                            {{ $user->reserves_count }} booking
                                        </span>
                                    </td>

                                    <td>
                                        <span class="small-muted">
                                            {{ $user->created_at->format('d M Y') }}
                                        </span>
                                    </td>

                                    <td class="text-end">
                                        <div class="d-flex justify-content-end gap-2 flex-wrap">
                                            <a href="{{ route('admin.users.show', $user->id) }}"
                                               class="btn-icon btn-icon-info text-decoration-none"
                                               title="Detail User">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            <a href="{{ route('admin.users.edit', $user->id) }}"
                                               class="btn-icon btn-icon-warning text-decoration-none"
                                               title="Edit User">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            
                                            @if($user->id != auth()->id())
                                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="btn-icon btn-icon-danger"
                                                            onclick="return confirm('Yakin ingin menghapus user ini?')"
                                                            title="Hapus User">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle p-4 mb-3">
                                                <i class="bi bi-people text-muted" style="font-size: 2rem;"></i>
                                            </div>

                                            <h5 class="fw-bold mb-1">
                                                Tidak ada user ditemukan
                                            </h5>

                                            <p class="mb-0">
                                                Coba ubah filter atau kata kunci pencarian.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            @if($users->hasPages())
                <div class="card-footer bg-white border-0 p-4">
                    <div class="d-flex justify-content-end">
                        {{ $users->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection