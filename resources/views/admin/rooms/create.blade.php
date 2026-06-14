@extends('layouts.admin')

@section('title', 'Tambah Room - Admin')

@section('content')
<div class="mb-4">
    <h1 class="page-title">
        <i class="bi bi-plus-circle"></i> Tambah Room
    </h1>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('admin.rooms.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="room_name" class="form-label fw-bold">Nama Room</label>
                        <input type="text" class="form-control form-control-lg @error('room_name') is-invalid @enderror" 
                               id="room_name" name="room_name" value="{{ old('room_name') }}" 
                               placeholder="Contoh: Kartel 1" required>
                        @error('room_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="type_id" class="form-label fw-bold">Tipe Room</label>
                        <select class="form-select form-select-lg @error('type_id') is-invalid @enderror" 
                                id="type_id" name="type_id" required>
                            <option value="">-- Pilih Tipe --</option>
                            @foreach($roomTypes as $type)
                                <option value="{{ $type->id }}" {{ old('type_id') == $type->id ? 'selected' : '' }}>
                                    {{ $type->type_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('type_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="status" class="form-label fw-bold">Status</label>
                        <select class="form-select form-select-lg @error('status') is-invalid @enderror" 
                                id="status" name="status" required>
                            <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>Available</option>
                            <option value="occupied" {{ old('status') == 'occupied' ? 'selected' : '' }}>Occupied</option>
                            <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-save"></i> Simpan
                        </button>
                        <a href="{{ route('admin.rooms.index') }}" class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection