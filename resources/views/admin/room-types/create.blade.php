@extends('layouts.admin')

@section('title', 'Tambah Tipe Room - Admin')

@section('content')
<div class="mb-4">
    <h1 class="page-title">
        <i class="bi bi-plus-circle"></i> Tambah Tipe Room
    </h1>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('admin.room-types.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="type_name" class="form-label fw-bold">Nama Tipe</label>
                        <input type="text" class="form-control form-control-lg @error('type_name') is-invalid @enderror" 
                               id="type_name" name="type_name" value="{{ old('type_name') }}" 
                               placeholder="Contoh: Platinum, Gold, Diamond" required>
                        @error('type_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="price_per_hour" class="form-label fw-bold">Harga per Jam (Rp)</label>
                        <input type="number" class="form-control form-control-lg @error('price_per_hour') is-invalid @enderror" 
                               id="price_per_hour" name="price_per_hour" value="{{ old('price_per_hour') }}" 
                               placeholder="50000" min="0" required>
                        @error('price_per_hour')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-bold">Deskripsi</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="4" 
                                  placeholder="Deskripsi fasilitas...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-save"></i> Simpan
                        </button>
                        <a href="{{ route('admin.room-types.index') }}" class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection