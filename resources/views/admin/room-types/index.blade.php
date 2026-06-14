@extends('layouts.admin')

@section('title', 'Kelola Tipe Room - Admin')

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

    /* Price Badge */
    .badge-price {
        background-color: var(--c-purple-bg);
        color: var(--c-purple);
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.85rem;
    }

    /* Count Badge */
    .badge-count {
        background-color: #e0f2fe;
        color: #0369a1;
        padding: 4px 10px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
    }
</style>

<div class="dashboard-fixed-offset">
    <div class="container-fluid">
        
        {{-- Header Section --}}
        <div class="admin-header-card">
            <div style="position: absolute; top: -20px; right: -20px; width: 150px; height: 150px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
            <div class="position-relative z-2 d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-1">Kelola Tipe Room</h2>
                    <p class="mb-0 opacity-75">Atur kategori dan harga ruangan rental Anda.</p>
                </div>
                <div>
                    <a href="{{ route('admin.room-types.create') }}" class="btn btn-add text-decoration-none d-flex align-items-center gap-2">
                        <i class="bi bi-plus-circle-fill fs-5"></i> Tambah Tipe
                    </a>
                </div>
            </div>
        </div>

        {{-- Table Section --}}
        <div class="table-card">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Tipe</th>
                            <th>Harga / Jam</th>
                            <th style="width: 30%;">Deskripsi</th>
                            <th class="text-center">Total Unit</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($roomTypes as $type)
                            <tr>
                                <td><span class="text-muted small">{{ $type->id }}</span></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded-circle p-2 me-3 text-purple-600" style="color: var(--c-purple);">
                                            <i class="bi bi-grid-fill fs-5"></i>
                                        </div>
                                        <span class="fw-bold text-dark">{{ $type->type_name }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge-price">Rp {{ number_format($type->price_per_hour, 0, ',', '.') }}</span>
                                </td>
                                <td>
                                    <span class="text-muted small">{{ Str::limit($type->description, 60) }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge-count">
                                        <i class="bi bi-door-open me-1"></i> {{ $type->rooms_count }} room
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('admin.room-types.edit', $type->id) }}" class="btn-icon btn-icon-warning text-decoration-none" title="Edit Tipe">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        
                                        <form action="{{ route('admin.room-types.destroy', $type->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon btn-icon-danger" onclick="return confirm('Yakin ingin menghapus tipe room ini? Semua room dengan tipe ini juga akan terhapus!')" title="Hapus Tipe">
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
                                    <p class="text-muted mb-0">Belum ada tipe room yang ditambahkan.</p>
                                    <a href="{{ route('admin.room-types.create') }}" class="btn btn-sm btn-outline-primary mt-3 rounded-pill px-4">Tambah Sekarang</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        @if($roomTypes->hasPages())
            <div class="card-footer bg-white border-top border-light py-3 mt-3 rounded-4 shadow-sm">
                <div class="d-flex justify-content-end">
                    {{ $roomTypes->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif

    </div>
</div>
@endsection