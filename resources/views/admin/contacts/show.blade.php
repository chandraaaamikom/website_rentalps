@extends('layouts.admin')

@section('title', 'Detail Pesan - Admin')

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

    .message-card,
    .info-card {
        border: 0;
        border-radius: 22px;
        box-shadow: 0 10px 35px rgba(15, 23, 42, 0.08);
        overflow: hidden;
        background: white;
        height: 100%;
    }

    .message-card .card-header {
        background: white;
        border-bottom: 1px solid #e5e7eb;
        padding: 20px 24px;
    }

    .message-card .card-body,
    .info-card .card-body {
        padding: 24px;
    }

    .section-title {
        font-weight: 900;
        color: #0f172a;
        margin-bottom: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .section-title i {
        color: #7e22ce;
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

    .sender-box {
        background: #f8fafc;
        border: 1px solid #eef2f7;
        border-radius: 18px;
        padding: 18px;
        margin-bottom: 22px;
    }

    .sender-icon {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        background: #f3e8ff;
        color: #7e22ce;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-right: 16px;
        flex-shrink: 0;
    }

    .section-label {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: .04em;
        margin-bottom: 8px;
    }

    .message-box {
        background: #f8fafc;
        border: 1px solid #eef2f7;
        border-radius: 18px;
        padding: 18px;
        color: #0f172a;
        line-height: 1.7;
        min-height: 180px;
    }

    .info-icon {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        background: #f3e8ff;
        color: #7e22ce;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 16px;
    }

    .detail-preview {
        background: #f8fafc;
        border: 1px solid #eef2f7;
        border-radius: 18px;
        padding: 16px;
    }

    .preview-label {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: .04em;
        margin-bottom: 8px;
    }

    .preview-value {
        font-weight: 900;
        color: #0f172a;
        margin-bottom: 0;
        word-break: break-word;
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

    .btn-delete {
        background: #fee2e2;
        color: #991b1b;
        border: none;
        border-radius: 999px;
        padding: 12px 24px;
        font-weight: 700;
        transition: all 0.25s ease;
    }

    .btn-delete:hover {
        background: #991b1b;
        color: white;
        transform: translateY(-2px);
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
                            <i class="bi bi-envelope-open-fill me-2"></i> Detail Pesan
                        </h2>
                        <p class="mb-0 text-white-50">
                            Lihat detail pesan masuk dari user dan kelola tindak lanjutnya.
                        </p>
                    </div>

                    <a href="{{ route('admin.contacts.index') }}" class="btn btn-light btn-rounded">
                        <i class="bi bi-arrow-left-circle-fill me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>

        <div class="row justify-content-center g-4">
            <div class="col-lg-8">
                <div class="card message-card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
                            <h5 class="section-title">
                                <i class="bi bi-chat-left-text"></i>
                                {{ $contact->subject }}
                            </h5>

                            <span class="badge-date">
                                <i class="bi bi-calendar-event me-1"></i>
                                {{ $contact->created_at->format('d M Y H:i') }}
                            </span>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="sender-box">
                            <div class="d-flex align-items-center">
                                <div class="sender-icon">
                                    <i class="bi bi-person-fill"></i>
                                </div>

                                <div>
                                    <p class="section-label mb-1">Dari</p>
                                    <h5 class="mb-1 fw-bold text-dark">
                                        {{ $contact->user->name }}
                                    </h5>
                                    <p class="text-muted mb-0">
                                        <i class="bi bi-envelope me-1"></i>
                                        {{ $contact->user->email }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <p class="section-label">Pesan</p>
                            <div class="message-box">
                                <p class="mb-0" style="white-space: pre-wrap;">{{ $contact->pesan }}</p>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <a href="mailto:{{ $contact->user->email }}" class="btn btn-purple btn-lg btn-rounded">
                                <i class="bi bi-reply-fill me-1"></i> Balas via Email
                            </a>

                            <form action="{{ route('admin.contacts.destroy', $contact->id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-delete btn-lg w-100"
                                        onclick="return confirm('Yakin ingin menghapus?')">
                                    <i class="bi bi-trash me-1"></i> Hapus Pesan
                                </button>
                            </form>

                            <a href="{{ route('admin.contacts.index') }}" class="btn btn-outline-dark btn-lg btn-rounded">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Info Section --}}
            <div class="col-lg-4">
                <div class="card info-card">
                    <div class="card-body">
                        <div class="info-icon">
                            <i class="bi bi-info-circle-fill"></i>
                        </div>

                        <h6 class="fw-bold text-dark mb-2">Informasi Pesan</h6>
                        <p class="text-muted mb-0">
                            Pesan ini berasal dari user yang menghubungi admin melalui halaman kontak.
                        </p>

                        <hr class="my-4">

                        <div class="detail-preview mb-3">
                            <p class="preview-label">Subjek</p>
                            <p class="preview-value">{{ $contact->subject }}</p>
                        </div>

                        <div class="detail-preview mb-3">
                            <p class="preview-label">Nama User</p>
                            <p class="preview-value">{{ $contact->user->name }}</p>
                        </div>

                        <div class="detail-preview mb-3">
                            <p class="preview-label">Email</p>
                            <p class="preview-value">{{ $contact->user->email }}</p>
                        </div>

                        <div class="detail-preview">
                            <p class="preview-label">Tanggal Masuk</p>
                            <p class="preview-value">
                                {{ $contact->created_at->format('d M Y H:i') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection