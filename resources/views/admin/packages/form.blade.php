<style>
    body {
        background: #f8fafc;
    }

    .package-form-wrapper {
        max-width: 900px;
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

    .form-card {
        border: 0;
        border-radius: 22px;
        box-shadow: 0 10px 35px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    .form-card .card-header {
        background: white;
        border-bottom: 1px solid #e5e7eb;
        padding: 20px 24px;
    }

    .form-card .card-body {
        padding: 24px;
    }

    .form-control,
    .form-select {
        border-radius: 14px;
        padding: 12px 14px;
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
</style>

@php
    $isEdit = !is_null($package);
@endphp

<div class="container py-4">
    <div class="package-form-wrapper">

        <div class="page-header shadow-sm">
            <div class="position-relative">
                <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                    <div>
                        <h2 class="fw-bold mb-1">{{ $title }}</h2>
                        <p class="mb-0 text-white-50">{{ $subtitle }}</p>
                    </div>

                    <a href="{{ route('admin.packages.index') }}" class="btn btn-light btn-rounded">
                        Kembali
                    </a>
                </div>
            </div>
        </div>

        @if($errors->any())
            <div class="alert alert-danger rounded-4 border-0">
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card form-card">
            <div class="card-header">
                <h5 class="fw-bold mb-0">Form Paket Harga</h5>
            </div>

            <div class="card-body">
                <form action="{{ $action }}" method="POST">
                    @csrf

                    @if($method === 'PUT')
                        @method('PUT')
                    @endif

                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tipe Room</label>
                            <select name="room_type_id" class="form-select" required>
                                <option value="">Pilih Tipe Room</option>
                                @foreach($roomTypes as $type)
                                    <option value="{{ $type->id }}"
                                        {{ old('room_type_id', $package->room_type_id ?? '') == $type->id ? 'selected' : '' }}>
                                        {{ $type->type_name }} - Rp {{ number_format($type->price_per_hour, 0, ',', '.') }}/jam
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Nama Paket</label>
                            <input type="text"
                                   name="package_name"
                                   class="form-control"
                                   value="{{ old('package_name', $package->package_name ?? '') }}"
                                   placeholder="Contoh: Paket 3 Jam Platinum"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Durasi Jam</label>
                            <input type="number"
                                   name="duration_hours"
                                   class="form-control"
                                   min="1"
                                   max="24"
                                   value="{{ old('duration_hours', $package->duration_hours ?? 1) }}"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Harga Paket</label>
                            <input type="number"
                                   name="price"
                                   class="form-control"
                                   min="0"
                                   step="1000"
                                   value="{{ old('price', $package->price ?? 0) }}"
                                   required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Jenis Hari</label>
                            <select name="day_type" class="form-select" required>
                                <option value="all" {{ old('day_type', $package->day_type ?? 'all') === 'all' ? 'selected' : '' }}>
                                    Semua Hari
                                </option>
                                <option value="weekday" {{ old('day_type', $package->day_type ?? '') === 'weekday' ? 'selected' : '' }}>
                                    Weekday
                                </option>
                                <option value="weekend" {{ old('day_type', $package->day_type ?? '') === 'weekend' ? 'selected' : '' }}>
                                    Weekend
                                </option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Jam Mulai Paket</label>
                            <input type="time"
                                   name="start_time"
                                   class="form-control"
                                   value="{{ old('start_time', $package->start_time ?? '') }}">
                            <small class="text-muted">Kosongkan kalau bebas jam.</small>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Jam Selesai Paket</label>
                            <input type="time"
                                   name="end_time"
                                   class="form-control"
                                   value="{{ old('end_time', $package->end_time ?? '') }}">
                            <small class="text-muted">Kosongkan kalau bebas jam.</small>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Deskripsi</label>
                            <textarea name="description"
                                      class="form-control"
                                      rows="4"
                                      placeholder="Contoh: Paket hemat untuk main bareng 3 jam.">{{ old('description', $package->description ?? '') }}</textarea>
                        </div>

                        <div class="col-12">
                            <div class="form-check">
                                <input type="checkbox"
                                       name="is_active"
                                       value="1"
                                       class="form-check-input"
                                       id="is_active"
                                       {{ old('is_active', $package->is_active ?? true) ? 'checked' : '' }}>

                                <label for="is_active" class="form-check-label fw-bold">
                                    Paket Aktif
                                </label>
                            </div>

                            <small class="text-muted">
                                Paket aktif akan muncul di halaman booking user.
                            </small>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-purple btn-rounded px-4">
                            {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Paket' }}
                        </button>

                        <a href="{{ route('admin.packages.index') }}" class="btn btn-outline-dark btn-rounded px-4">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>