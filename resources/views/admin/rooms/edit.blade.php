@extends('layouts.admin')

@section('title', 'Edit Room - Admin')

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

    .form-card .card-header {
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

    .room-preview,
    .status-info-box {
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
                            <i class="bi bi-pencil-square me-2"></i> Edit Room
                        </h2>
                        <p class="mb-0 text-white-50">
                            Perbarui data room PlayStation yang sudah tersedia.
                        </p>
                    </div>

                    <a href="{{ route('admin.rooms.index') }}" class="btn btn-light btn-rounded">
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
                            <i class="bi bi-door-open"></i>
                            Form Edit Room
                        </h5>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.rooms.update', $room->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-4">
                                <div class="field-title">
                                    <div class="input-icon-box">
                                        <i class="bi bi-display"></i>
                                    </div>
                                    <label for="room_name" class="form-label mb-0">Nama Room</label>
                                </div>

                                <input type="text"
                                       class="form-control form-control-lg @error('room_name') is-invalid @enderror"
                                       id="room_name"
                                       name="room_name"
                                       value="{{ old('room_name', $room->room_name) }}"
                                       required>

                                @error('room_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <div class="field-title">
                                    <div class="input-icon-box">
                                        <i class="bi bi-controller"></i>
                                    </div>
                                    <label for="type_id" class="form-label mb-0">Tipe Room</label>
                                </div>

                                <select class="form-select form-select-lg @error('type_id') is-invalid @enderror"
                                        id="type_id"
                                        name="type_id"
                                        required>
                                    <option value="">-- Pilih Tipe --</option>
                                    @foreach($roomTypes as $type)
                                        <option value="{{ $type->id }}" {{ old('type_id', $room->type_id) == $type->id ? 'selected' : '' }}>
                                            {{ $type->type_name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('type_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <div class="field-title">
                                    <div class="input-icon-box">
                                        <i class="bi bi-check-circle"></i>
                                    </div>
                                    <label for="status" class="form-label mb-0">Status</label>
                                </div>

                                <select class="form-select form-select-lg @error('status') is-invalid @enderror"
                                        id="status"
                                        name="status"
                                        required>
                                    <option value="available" {{ old('status', $room->status) == 'available' ? 'selected' : '' }}>Available</option>
                                    <option value="occupied" {{ old('status', $room->status) == 'occupied' ? 'selected' : '' }}>Occupied</option>
                                    <option value="maintenance" {{ old('status', $room->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                </select>

                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" class="btn btn-purple btn-lg btn-rounded">
                                    <i class="bi bi-save me-1"></i> Update
                                </button>

                                <a href="{{ route('admin.rooms.index') }}" class="btn btn-outline-dark btn-lg btn-rounded">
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

                        <h6 class="fw-bold text-dark mb-2">Data Room Saat Ini</h6>
                        <p class="text-muted mb-0">
                            Pastikan perubahan data room sudah benar sebelum menekan tombol update.
                        </p>

                        <hr class="my-4">

                        <div class="room-preview mb-3">
                            <p class="preview-label">Nama Room</p>
                            <p class="preview-value">{{ $room->room_name }}</p>
                        </div>

                        <div class="room-preview mb-3">
                            <p class="preview-label">Tipe Room</p>
                            <p class="preview-value">
                                {{ $room->roomType->type_name ?? '-' }}
                            </p>
                        </div>

                        <div class="room-preview">
                            <p class="preview-label">Status</p>
                            <p class="preview-value">
                                {{ ucfirst($room->status) }}
                            </p>
                        </div>

                        <hr class="my-4">

                        <div class="status-info-box mb-3">
                            <span class="badge rounded-pill" style="background-color: #dcfce7; color: #166534;">
                                Available
                            </span>
                            <p class="small text-muted mt-2 mb-0">Room siap digunakan untuk reservasi.</p>
                        </div>

                        <div class="status-info-box mb-3">
                            <span class="badge rounded-pill" style="background-color: #fef3c7; color: #92400e;">
                                Occupied
                            </span>
                            <p class="small text-muted mt-2 mb-0">Room sedang digunakan atau terisi.</p>
                        </div>

                        <div class="status-info-box">
                            <span class="badge rounded-pill" style="background-color: #f1f5f9; color: #475569;">
                                Maintenance
                            </span>
                            <p class="small text-muted mt-2 mb-0">Room sedang dalam perbaikan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection