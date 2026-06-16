@extends('layouts.admin')

@section('title', 'Kelola Pesan - Admin')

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

    .contact-avatar {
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

    .subject-text {
        font-weight: 900;
        color: #0f172a;
    }

    .message-preview {
        color: #64748b;
        font-size: 12px;
        line-height: 1.4;
    }

    .badge-date {
        display: inline-block;
        background: #f3e8ff;
        color: #7e22ce;
        padding: 7px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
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
                            <i class="bi bi-envelope-paper-fill me-2"></i> Kelola Pesan
                        </h2>
                        <p class="mb-0 text-white-50">
                            Kelola pesan masuk dari user melalui halaman kontak.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success rounded-4 border-0">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger rounded-4 border-0">
                {{ session('error') }}
            </div>
        @endif

        {{-- Table Section --}}
        <div class="card table-card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
                    <div>
                        <h5 class="fw-bold mb-0">List Pesan Masuk</h5>
                        <small class="text-muted">
                            Pesan dari user yang masuk melalui form kontak.
                        </small>
                    </div>

                    @if(method_exists($contacts, 'total'))
                        <span class="badge bg-dark rounded-pill px-3 py-2">
                            {{ $contacts->total() }} Data
                        </span>
                    @else
                        <span class="badge bg-dark rounded-pill px-3 py-2">
                            {{ $contacts->count() }} Data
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
                                <th>Pengirim</th>
                                <th>Subjek</th>
                                <th>Pesan</th>
                                <th>Tanggal</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($contacts as $contact)
                                <tr>
                                    <td>
                                        <strong>#{{ $contact->id }}</strong>
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="contact-avatar">
                                                {{ substr($contact->user->name ?? 'U', 0, 1) }}
                                            </div>

                                            <div>
                                                <div class="fw-bold text-dark">
                                                    {{ $contact->user->name ?? '-' }}
                                                </div>
                                                <div class="small-muted">
                                                    {{ $contact->user->email ?? '-' }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="subject-text">
                                            {{ $contact->subject }}
                                        </div>
                                    </td>

                                    <td>
                                        <div class="message-preview">
                                            {{ \Illuminate\Support\Str::limit($contact->pesan, 80) }}
                                        </div>
                                    </td>

                                    <td>
                                        <span class="badge-date">
                                            <i class="bi bi-calendar-event me-1"></i>
                                            {{ $contact->created_at->format('d M Y H:i') }}
                                        </span>
                                    </td>

                                    <td class="text-end">
                                        <div class="d-flex justify-content-end gap-2 flex-wrap">
                                            <a href="{{ route('admin.contacts.show', $contact->id) }}"
                                               class="btn-icon btn-icon-info text-decoration-none"
                                               title="Detail Pesan">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            <form action="{{ route('admin.contacts.destroy', $contact->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn-icon btn-icon-danger"
                                                        onclick="return confirm('Yakin ingin menghapus pesan ini?')"
                                                        title="Hapus Pesan">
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
                                                Belum ada pesan masuk
                                            </h5>

                                            <p class="mb-0">
                                                Pesan dari user akan muncul di halaman ini.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if(method_exists($contacts, 'hasPages') && $contacts->hasPages())
                <div class="card-footer bg-white border-0 p-4">
                    <div class="d-flex justify-content-end">
                        {{ $contacts->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection