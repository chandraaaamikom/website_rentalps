@extends('layouts.admin')

@section('title', 'Edit User - Admin')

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

    .form-card {
        border: 0;
        border-radius: 22px;
        box-shadow: 0 10px 35px rgba(15, 23, 42, 0.08);
        overflow: hidden;
        background: white;
    }

    .form-card .card-header {
        background: white;
        border-bottom: 1px solid #e5e7eb;
        padding: 20px 24px;
    }

    .form-card .card-body {
        padding: 28px;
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

    .input-group-text {
        border-radius: 16px 0 0 16px;
        border: 1px solid #e5e7eb;
        background: #f8fafc;
        color: #64748b;
    }

    .form-control.border-start-0,
    .form-select.border-start-0 {
        border-left: none;
        border-radius: 0 16px 16px 0;
    }

    .password-section {
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 18px;
        padding: 24px;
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

    .small-muted {
        color: #64748b;
        font-size: 12px;
    }

    @media (max-width: 768px) {
        .page-header {
            padding: 22px;
        }

        .form-card .card-body {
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
                            <i class="bi bi-pencil-square me-2"></i> Edit Data User
                        </h2>
                        <p class="mb-0 text-white-50">
                            Perbarui informasi profil pengguna dan role akses.
                        </p>
                    </div>

                    <a href="{{ route('admin.users.index') }}" class="btn btn-light btn-rounded">
                        <i class="bi bi-arrow-left-circle-fill me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-8">

                {{-- Form Card --}}
                <div class="card form-card">
                    <div class="card-header">
                        <h5 class="section-title">
                            <i class="bi bi-person-gear"></i>
                            Form Edit User
                        </h5>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row mb-4">
                                <div class="col-md-6 mb-4 mb-md-0">
                                    <label for="name" class="form-label">Nama Lengkap</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-person fs-5"></i>
                                        </span>
                                        <input type="text"
                                               class="form-control border-start-0 @error('name') is-invalid @enderror"
                                               id="name"
                                               name="name"
                                               value="{{ old('name', $user->name) }}"
                                               required>
                                    </div>

                                    @error('name')
                                        <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="email" class="form-label">Alamat Email</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-envelope fs-5"></i>
                                        </span>
                                        <input type="email"
                                               class="form-control border-start-0 @error('email') is-invalid @enderror"
                                               id="email"
                                               name="email"
                                               value="{{ old('email', $user->email) }}"
                                               required>
                                    </div>

                                    @error('email')
                                        <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-5">
                                <label for="role" class="form-label">Role Pengguna</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-shield-lock fs-5"></i>
                                    </span>
                                    <select class="form-select border-start-0 @error('role') is-invalid @enderror"
                                            id="role"
                                            name="role"
                                            required>
                                        <option value="" disabled {{ old('role', $user->role) == null ? 'selected' : '' }}>-- Pilih Role --</option>
                                        <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>User</option>
                                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                                    </select>
                                </div>

                                @error('role')
                                    <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="password-section mb-5">
                                <h6 class="fw-bold mb-4 text-dark d-flex align-items-center">
                                    <span class="rounded-circle p-1 me-2 d-inline-flex align-items-center justify-content-center"
                                          style="width: 24px; height: 24px; background: #fef3c7; color: #92400e;">
                                        <i class="bi bi-key-fill" style="font-size: 0.8rem;"></i>
                                    </span>
                                    Ganti Password (Opsional)
                                </h6>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="password" class="form-label small-muted">Password Baru</label>
                                        <input type="password"
                                               class="form-control @error('password') is-invalid @enderror"
                                               id="password"
                                               name="password"
                                               placeholder="Minimal 8 karakter">

                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="password_confirmation" class="form-label small-muted">Konfirmasi Password</label>
                                        <input type="password"
                                               class="form-control"
                                               id="password_confirmation"
                                               name="password_confirmation"
                                               placeholder="Ketik ulang password">
                                    </div>
                                </div>

                                <div class="form-text mt-2 text-muted fst-italic small">
                                    *Biarkan kosong jika tidak ingin mengubah password user.
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-3 pt-3 border-top flex-wrap">
                                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-dark btn-rounded px-4">
                                    Batal
                                </a>

                                <button type="submit" class="btn btn-purple btn-rounded px-4">
                                    <i class="bi bi-check-lg me-2"></i> Simpan Perubahan
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection