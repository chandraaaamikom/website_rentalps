@extends('layouts.admin')

@section('title', 'Edit Tipe Room - Admin')

@section('content')
<div class="mb-4">
    <h1 class="page-title">
        <i class="bi bi-pencil"></i> Edit Tipe Room
    </h1>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('admin.room-types.update', $roomType->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="type_name" class="form-label fw-bold">Nama Tipe</label>
                        <input type="text" class="form-control form-control-lg @error('type_name') is-invalid @enderror" 
                               id="type_name" name="type_name" value="{{ old('type_name', $roomType->type_name) }}" required>
                        @error('type_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="price_per_hour" class="form-label fw-bold">Harga per Jam (Rp)</label>
                        <input type="number" class="form-control form-control-lg @error('price_per_hour') is-invalid @enderror" 
                               id="price_per_hour" name="price_per_hour" value="{{ old('price_per_hour', $roomType->price_per_hour) }}" min="0" required>
                        @error('price_per_hour')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-bold">Deskripsi</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="4">{{ old('description', $roomType->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-save"></i> Update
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