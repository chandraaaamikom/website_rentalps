@extends('layouts.admin')

@section('title', 'Kelola Pesan - Admin')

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
    .btn-icon-info { background-color: #e0f2fe; color: #0284c7; }
    .btn-icon-info:hover { background-color: #0284c7; color: white; }
    
    .btn-icon-danger { background-color: #fee2e2; color: #991b1b; }
    .btn-icon-danger:hover { background-color: #991b1b; color: white; }

    /* Avatar */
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
                    <h2 class="fw-bold mb-1">Kelola Pesan</h2>
                    <p class="mb-0 opacity-75">Daftar pesan masuk dari pengguna.</p>
                </div>
                <div class="d-none d-md-block">
                    <i class="bi bi-chat-quote" style="font-size: 3rem; opacity: 0.2;"></i>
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
                            <th>Pengirim</th>
                            <th>Subjek Pesan</th>
                            <th>Cuplikan Pesan</th>
                            <th>Waktu Kirim</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($contacts as $contact)
                            <tr>
                                <td><span class="text-muted small">#{{ $contact->id }}</span></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="user-avatar">
                                            {{ substr($contact->user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $contact->user->name }}</div>
                                            <div class="text-muted small" style="font-size: 0.8rem;">{{ $contact->user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="fw-bold text-dark">{{ $contact->subject }}</span></td>
                                <td>
                                    <span class="text-muted text-truncate d-inline-block" style="max-width: 250px;">
                                        {{ Str::limit($contact->pesan, 50) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="text-muted small">{{ $contact->created_at->format('d M Y, H:i') }}</span>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('admin.contacts.show', $contact->id) }}" class="btn-icon btn-icon-info text-decoration-none" title="Lihat Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        
                                        <form action="{{ route('admin.contacts.destroy', $contact->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon btn-icon-danger" onclick="return confirm('Yakin ingin menghapus pesan ini?')" title="Hapus Pesan">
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
                                    <p class="text-muted mb-0">Belum ada pesan masuk.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($contacts->hasPages())
                <div class="card-footer bg-white border-top border-light py-3">
                    <div class="d-flex justify-content-end">
                        {{ $contacts->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection