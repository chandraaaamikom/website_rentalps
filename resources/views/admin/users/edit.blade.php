@extends('layouts.admin')

@section('title', 'Edit User - Admin')

@section('content')
<style>
    /* Custom CSS Admin Theme */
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

    /* Modern Card Style */
    .form-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.05);
        overflow: hidden;
        background: white;
    }

    /* Header Gradient */
    .card-header-gradient {
        background: linear-gradient(135deg, var(--c-dark) 0%, var(--c-purple) 100%);
        padding: 2rem;
        color: white;
        border: none;
        position: relative;
        overflow: hidden;
    }

    /* Input Field Styling */
    .form-label {
        font-weight: 600;
        color: #475569;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
    }

    .form-control, .form-select {
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        padding: 0.8rem 1rem;
        font-size: 1rem;
        transition: all 0.2s;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: var(--c-purple-light);
        box-shadow: 0 0 0 4px rgba(126, 34, 206, 0.1);
    }

    .input-group-text {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-right: none;
        border-radius: 12px 0 0 12px;
        color: #94a3b8;
    }
    
    .form-control.border-start-0, .form-select.border-start-0 {
        border-left: none;
        border-radius: 0 12px 12px 0;
    }

    /* Password Section */
    .password-section {
        background-color: #f8fafc;
        border-radius: 15px;
        padding: 1.5rem;
        border: 1px dashed #cbd5e1;
    }

    /* Buttons */
    .btn-save {
        background-color: var(--c-purple);
        border: none;
        color: white;
        border-radius: 50px;
        padding: 12px 30px;
        font-weight: 600;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(126, 34, 206, 0.3);
    }
    .btn-save:hover {
        background-color: #6b21a8;
        transform: translateY(-2px);
    }

    .btn-cancel {
        border-radius: 50px;
        padding: 12px 30px;
        font-weight: 600;
        border: 1px solid #e2e8f0;
        color: #64748b;
        background: white;
    }
    .btn-cancel:hover {
        background-color: #f1f5f9;
        color: var(--c-dark);
    }
</style>

<div class="dashboard-fixed-offset">
    <div class="container-fluid px-4">
        
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-8">
                
                {{-- Form Card --}}
                <div class="card form-card">
                    {{-- Header --}}
                    <div class="card-header-gradient">
                        <div style="position: absolute; top: -30px; right: -30px; width: 150px; height: 150px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
                        <div class="position-relative z-2 d-flex align-items-center">
                            <div class="bg-white bg-opacity-20 rounded-circle p-3 me-3">
                                <i class="bi bi-pencil-square fs-3"></i>
                            </div>
                            <div>
                                <h4 class="mb-1 fw-bold">Edit Data User</h4>
                                <p class="mb-0 text-white-50 small">Perbarui informasi profil pengguna di bawah ini.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-body p-4 p-md-5">
                        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row mb-4">
                                <div class="col-md-6 mb-4 mb-md-0">
                                    <label for="name" class="form-label">Nama Lengkap</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-person fs-5"></i></span>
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
                                        <span class="input-group-text"><i class="bi bi-envelope fs-5"></i></span>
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
                                    <span class="input-group-text"><i class="bi bi-shield-lock fs-5"></i></span>
                                    <select class="form-select border-start-0 @error('role') is-invalid @enderror" id="role" name="role" required>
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
                                    <span class="bg-warning text-dark rounded-circle p-1 me-2 d-inline-flex align-items-center justify-content-center" style="width: 24px; height: 24px;">
                                        <i class="bi bi-key-fill" style="font-size: 0.8rem;"></i>
                                    </span>
                                    Ganti Password (Opsional)
                                </h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="password" class="form-label text-muted small">Password Baru</label>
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
                                        <label for="password_confirmation" class="form-label text-muted small">Konfirmasi Password</label>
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

                            <div class="d-flex justify-content-end gap-3 pt-3 border-top">
                                <a href="{{ route('admin.users.index') }}" class="btn btn-cancel">
                                    Batal
                                </a>
                                <button type="submit" class="btn btn-save">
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