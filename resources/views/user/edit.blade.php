@extends('layouts.app')

@section('title', 'Edit Profil - Rental PS')

@section('content')
@php
    $profileUser = $user ?? auth()->user();

    $updateRoute = Route::has('user.profile.update')
        ? route('user.profile.update')
        : (Route::has('profile.update')
            ? route('profile.update')
            : url('/user/profile/update'));
@endphp

<style>
    :root {
        --c-dark: #0f0f0f;
        --c-dark-soft: #18181b;
        --c-purple: #7e22ce;
        --c-purple-light: #a855f7;
        --c-purple-soft: #f3e8ff;
        --c-gray: #f8fafc;
        --c-border: #e5e7eb;
    }

    body {
        background: var(--c-gray);
    }

    .edit-profile-wrapper {
        max-width: 1000px;
        margin: 0 auto;
    }

    .page-hero {
        background:
            radial-gradient(circle at 80% 25%, rgba(168, 85, 247, 0.35), transparent 30%),
            linear-gradient(135deg, #080808 0%, #111827 55%, #3b0764 100%);
        border-radius: 32px;
        color: white;
        padding: 42px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 55px rgba(15, 23, 42, 0.18);
    }

    .page-hero::before {
        content: "";
        position: absolute;
        top: -70px;
        right: -70px;
        width: 220px;
        height: 220px;
        border: 1px solid rgba(255,255,255,0.12);
        border-radius: 50%;
    }

    .page-hero::after {
        content: "";
        position: absolute;
        bottom: -80px;
        left: 12%;
        width: 180px;
        height: 180px;
        background: rgba(126, 34, 206, 0.35);
        border-radius: 50%;
        filter: blur(55px);
    }

    .hero-icon {
        width: 82px;
        height: 82px;
        border-radius: 24px;
        background: rgba(255,255,255,0.10);
        border: 1px solid rgba(255,255,255,0.14);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        margin-bottom: 18px;
        backdrop-filter: blur(14px);
    }

    .profile-card {
        border: 0;
        border-radius: 28px;
        background: white;
        box-shadow: 0 16px 48px rgba(15, 23, 42, 0.09);
        overflow: hidden;
        border: 1px solid #eef2f7;
    }

    .profile-card-header {
        padding: 24px 28px;
        border-bottom: 1px solid #eef2f7;
        background: white;
    }

    .profile-card-body {
        padding: 28px;
    }

    .section-title {
        font-weight: 900;
        color: #0f172a;
        margin-bottom: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-title i {
        color: var(--c-purple);
    }

    .profile-side-card {
        border: 0;
        border-radius: 28px;
        background: white;
        box-shadow: 0 16px 48px rgba(15, 23, 42, 0.09);
        overflow: hidden;
        border: 1px solid #eef2f7;
        height: 100%;
    }

    .profile-avatar {
        width: 115px;
        height: 115px;
        border-radius: 32px;
        background: var(--c-purple-soft);
        color: var(--c-purple);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 4rem;
        margin-bottom: 18px;
    }

    .detail-box {
        background: #f8fafc;
        border: 1px solid #eef2f7;
        border-radius: 20px;
        padding: 16px;
    }

    .detail-label {
        font-size: 11px;
        font-weight: 900;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: .05em;
        margin-bottom: 7px;
    }

    .detail-value {
        font-weight: 900;
        color: #0f172a;
        margin-bottom: 0;
    }

    .form-label {
        font-weight: 900;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: .05em;
        font-size: 0.75rem;
        margin-bottom: 0.65rem;
    }

    .form-control {
        border-radius: 16px;
        border: 1px solid var(--c-border);
        padding: 0.85rem 1rem;
        color: #0f172a;
        transition: all 0.2s ease;
    }

    .form-control:focus {
        border-color: var(--c-purple-light);
        box-shadow: 0 0 0 0.2rem rgba(168, 85, 247, 0.16);
    }

    .info-alert-modern {
        background: var(--c-purple-soft);
        color: #6b21a8;
        border: 1px solid rgba(126, 34, 206, 0.14);
        border-radius: 20px;
        padding: 16px 18px;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .info-alert-modern i {
        font-size: 1.4rem;
        flex-shrink: 0;
    }

    .btn-pill {
        border-radius: 999px;
        font-weight: 800;
        padding: 12px 24px;
        transition: all 0.25s ease;
    }

    .btn-purple {
        background: linear-gradient(135deg, var(--c-purple), var(--c-purple-light));
        color: white;
        border: none;
        box-shadow: 0 12px 28px rgba(126, 34, 206, 0.32);
    }

    .btn-purple:hover {
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 16px 34px rgba(126, 34, 206, 0.45);
    }

    .btn-soft {
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        color: #475569;
    }

    .btn-soft:hover {
        background: #eef2f7;
        color: #0f172a;
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .page-hero {
            padding: 30px;
            border-radius: 26px;
        }

        .profile-card-body {
            padding: 22px;
        }
    }
</style>

<div class="container py-5">
    <div class="edit-profile-wrapper">

        {{-- Header Section --}}
        <div class="page-hero mb-5 text-center">
            <div class="position-relative z-2">
                <div class="hero-icon">
                    <i class="bi bi-pencil-square"></i>
                </div>

                <h2 class="fw-bold mb-2 display-6">
                    Edit Profil
                </h2>

                <p class="mb-0 text-white-50 lead">
                    Perbarui data akun kamu agar informasi tetap sesuai.
                </p>
            </div>
        </div>

        {{-- Flash Message --}}
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-4">
            {{-- Profile Info --}}
            <div class="col-lg-4">
                <div class="profile-side-card">
                    <div class="p-4 text-center">
                        <div class="profile-avatar">
                            <i class="bi bi-person-circle"></i>
                        </div>

                        <h4 class="fw-bold mb-1">
                            {{ $profileUser->name }}
                        </h4>

                        <p class="text-muted mb-4">
                            {{ $profileUser->email }}
                        </p>

                        <div class="text-start d-grid gap-3">
                            <div class="detail-box">
                                <p class="detail-label">
                                    <i class="bi bi-calendar me-1"></i> Terdaftar
                                </p>
                                <p class="detail-value">
                                    {{ $profileUser->created_at->format('d M Y') }}
                                </p>
                            </div>

                            <div class="detail-box">
                                <p class="detail-label">
                                    <i class="bi bi-clock me-1"></i> Terakhir Update
                                </p>
                                <p class="detail-value">
                                    {{ $profileUser->updated_at->format('d M Y') }}
                                </p>
                            </div>

                            <div class="detail-box">
                                <p class="detail-label">
                                    <i class="bi bi-calendar-check me-1"></i> Total Booking
                                </p>
                                <p class="detail-value">
                                    {{ $profileUser->reserves->count() }} booking
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Edit Form --}}
            <div class="col-lg-8">
                <div class="profile-card">
                    <div class="profile-card-header">
                        <h4 class="section-title">
                            <i class="bi bi-person-gear"></i>
                            Form Edit Profil
                        </h4>
                    </div>

                    <div class="profile-card-body">
                        <form action="{{ $updateRoute }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-4">
                                <label for="name" class="form-label">Nama</label>

                                <input type="text"
                                       class="form-control form-control-lg @error('name') is-invalid @enderror"
                                       id="name"
                                       name="name"
                                       value="{{ old('name', $profileUser->name) }}"
                                       required>

                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="email" class="form-label">Email</label>

                                <input type="email"
                                       class="form-control form-control-lg @error('email') is-invalid @enderror"
                                       id="email"
                                       name="email"
                                       value="{{ old('email', $profileUser->email) }}"
                                       required>

                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="info-alert-modern mb-4">
                                <i class="bi bi-info-circle-fill"></i>
                                <small>
                                    Kosongkan password jika tidak ingin mengganti password akun.
                                </small>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label">Password Baru</label>

                                <input type="password"
                                       class="form-control form-control-lg @error('password') is-invalid @enderror"
                                       id="password"
                                       name="password"
                                       placeholder="Masukkan password baru">

                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>

                                <input type="password"
                                       class="form-control form-control-lg"
                                       id="password_confirmation"
                                       name="password_confirmation"
                                       placeholder="Ulangi password baru">
                            </div>

                            <div class="d-grid gap-3">
                                <button type="submit" class="btn btn-purple btn-pill btn-lg">
                                    <i class="bi bi-check-circle-fill me-2"></i> Simpan Perubahan
                                </button>

                                <a href="{{ route('home') }}" class="btn btn-soft btn-pill btn-lg">
                                    <i class="bi bi-arrow-left me-1"></i> Batal & Kembali
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection