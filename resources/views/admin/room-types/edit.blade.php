@extends('layouts.admin')

@section('title', 'Edit Tipe Room - Admin')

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

    .form-card,
    .info-card {
        border: 0;
        border-radius: 22px;
        box-shadow: 0 10px 35px rgba(15, 23, 42, 0.08);
        overflow: hidden;
        background: white;
        height: 100%;
    }

    .form-card .card-header,
    .info-card .card-header {
        background: white;
        border-bottom: 1px solid #e5e7eb;
        padding: 20px 24px;
    }

    .form-card .card-body,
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

    .form-label {
        color: #0f172a;
        font-size: 14px;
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

    textarea.form-control {
        resize: vertical;
        min-height: 120px;
    }

    .field-title {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
    }

    .input-icon-box {
        width: 42px;
        height: 42px;
        border-radius: 14px;
        background: #f3e8ff;
        color: #7e22ce;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
        flex-shrink: 0;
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

    .type-preview {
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

    .badge-price {
        display: inline-block;
        background: #f3e8ff;
        color: #7e22ce;
        padding: 7px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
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
                            <i class="bi bi-pencil-square me-2"></i> Edit Tipe Room
                        </h2>
                        <p class="mb-0 text-white-50">
                            Perbarui kategori, harga, dan deskripsi tipe ruangan rental.
                        </p>
                    </div>

                    <a href="{{ route('admin.room-types.index') }}" class="btn btn-light btn-rounded">
                        <i class="bi bi-arrow-left-circle-fill me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>

        <div class="row justify-content-center g-4">
            <div class="col-lg-8">
                <div class="card form-card">
                    <div class="card-header">
                        <h5 class="section-title">
                            <i class="bi bi-grid-fill"></i>
                            Form Edit Tipe Room
                        </h5>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.room-types.update', $roomType->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-4">
                                <div class="field-title">
                                    <div class="input-icon-box">
                                        <i class="bi bi-grid-fill"></i>
                                    </div>
                                    <label for="type_name" class="form-label mb-0">Nama Tipe</label>
                                </div>

                                <input type="text"
                                       class="form-control form-control-lg @error('type_name') is-invalid @enderror"
                                       id="type_name"
                                       name="type_name"
                                       value="{{ old('type_name', $roomType->type_name) }}"
                                       required>

                                @error('type_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <div class="field-title">
                                    <div class="input-icon-box">
                                        <i class="bi bi-cash-stack"></i>
                                    </div>
                                    <label for="price_per_hour" class="form-label mb-0">Harga per Jam (Rp)</label>
                                </div>

                                <input type="number"
                                       class="form-control form-control-lg @error('price_per_hour') is-invalid @enderror"
                                       id="price_per_hour"
                                       name="price_per_hour"
                                       value="{{ old('price_per_hour', $roomType->price_per_hour) }}"
                                       min="0"
                                       required>

                                @error('price_per_hour')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <div class="field-title">
                                    <div class="input-icon-box">
                                        <i class="bi bi-card-text"></i>
                                    </div>
                                    <label for="description" class="form-label mb-0">Deskripsi</label>
                                </div>

                                <textarea class="form-control @error('description') is-invalid @enderror"
                                          id="description"
                                          name="description"
                                          rows="4">{{ old('description', $roomType->description) }}</textarea>

                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" class="btn btn-purple btn-lg btn-rounded">
                                    <i class="bi bi-save me-1"></i> Update
                                </button>

                                <a href="{{ route('admin.room-types.index') }}" class="btn btn-outline-dark btn-lg btn-rounded">
                                    <i class="bi bi-arrow-left me-1"></i> Kembali
                                </a>
                            </div>
                        </form>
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

                        <h6 class="fw-bold text-dark mb-2">Data Tipe Saat Ini</h6>
                        <p class="text-muted mb-0">
                            Pastikan nama tipe, harga per jam, dan deskripsi sudah sesuai sebelum disimpan.
                        </p>

                        <hr class="my-4">

                        <div class="type-preview mb-3">
                            <p class="preview-label">Nama Tipe</p>
                            <p class="preview-value">{{ $roomType->type_name }}</p>
                        </div>

                        <div class="type-preview mb-3">
                            <p class="preview-label">Harga per Jam</p>
                            <p class="preview-value">
                                <span class="badge-price">
                                    Rp {{ number_format($roomType->price_per_hour, 0, ',', '.') }}
                                </span>
                            </p>
                        </div>

                        <div class="type-preview">
                            <p class="preview-label">Deskripsi</p>
                            <p class="preview-value" style="font-size: 0.9rem; line-height: 1.5;">
                                {{ $roomType->description ?: 'Belum ada deskripsi.' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection