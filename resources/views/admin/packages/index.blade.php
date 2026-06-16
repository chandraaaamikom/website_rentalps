@extends('layouts.admin')

@section('title', 'Paket Harga - Admin Rental PS')

@section('content')
<style>
    body {
        background: #f8fafc;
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

    .stat-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 22px;
    }

    .stat-card {
        background: white;
        border-radius: 18px;
        padding: 18px;
        box-shadow: 0 10px 35px rgba(15, 23, 42, 0.08);
        border: 1px solid #eef2f7;
    }

    .stat-label {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: .04em;
        margin-bottom: 8px;
    }

    .stat-value {
        font-size: 28px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1;
    }

    .filter-card,
    .table-card {
        border: 0;
        border-radius: 22px;
        box-shadow: 0 10px 35px rgba(15, 23, 42, 0.08);
        overflow: hidden;
        margin-bottom: 22px;
    }

    .table-card .card-header {
        background: white;
        border-bottom: 1px solid #e5e7eb;
        padding: 20px 24px;
    }

    .table thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .04em;
        white-space: nowrap;
        border-bottom: 1px solid #e5e7eb;
    }

    .table tbody td {
        vertical-align: middle;
        color: #0f172a;
        font-size: 14px;
    }

    .badge-status {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
    }

    .badge-active {
        background: #dcfce7;
        color: #166534;
    }

    .badge-inactive {
        background: #fee2e2;
        color: #991b1b;
    }

    .badge-day {
        background: #f3e8ff;
        color: #7e22ce;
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

    @media (max-width: 992px) {
        .stat-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 576px) {
        .stat-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="container py-4">
    <div class="package-wrapper">

        <div class="page-header shadow-sm">
            <div class="position-relative">
                <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                    <div>
                        <h2 class="fw-bold mb-1">Paket Harga</h2>
                        <p class="mb-0 text-white-50">
                            Kelola paket 1 jam, 3 jam, paket malam, dan promo harga rental.
                        </p>
                    </div>

                    <a href="{{ route('admin.packages.create') }}" class="btn btn-light btn-rounded">
                        Tambah Paket
                    </a>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success rounded-4 border-0">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger rounded-4 border-0">
                {{ session('error') }}
            </div>
        @endif

        <div class="stat-grid">
            <div class="stat-card">
                <div class="stat-label">Total Paket</div>
                <div class="stat-value">{{ $stats['total'] ?? 0 }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Aktif</div>
                <div class="stat-value text-success">{{ $stats['active'] ?? 0 }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Nonaktif</div>
                <div class="stat-value text-danger">{{ $stats['inactive'] ?? 0 }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Rata-rata Harga</div>
                <div class="stat-value" style="font-size: 22px;">
                    Rp {{ number_format($stats['avg_price'] ?? 0, 0, ',', '.') }}
                </div>
            </div>
        </div>

        <div class="card filter-card">
            <div class="card-body p-4">
                <form action="{{ route('admin.packages.index') }}" method="GET">
                    <div class="row g-3 align-items-end">
                        <div class="col-lg-4">
                            <label class="form-label fw-bold">Cari Paket</label>
                            <input type="text"
                                   name="search"
                                   value="{{ request('search') }}"
                                   class="form-control rounded-4"
                                   placeholder="Cari nama paket / tipe room...">
                        </div>

                        <div class="col-lg-3">
                            <label class="form-label fw-bold">Tipe Room</label>
                            <select name="room_type_id" class="form-control rounded-4">
                                <option value="">Semua Tipe</option>
                                @foreach($roomTypes as $type)
                                    <option value="{{ $type->id }}" {{ request('room_type_id') == $type->id ? 'selected' : '' }}>
                                        {{ $type->type_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-2">
                            <label class="form-label fw-bold">Status</label>
                            <select name="status" class="form-control rounded-4">
                                <option value="">Semua</option>
                                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>
                                    Aktif
                                </option>
                                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>
                                    Nonaktif
                                </option>
                            </select>
                        </div>

                        <div class="col-lg-3">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-purple btn-rounded flex-fill">
                                    Filter
                                </button>

                                <a href="{{ route('admin.packages.index') }}" class="btn btn-outline-dark btn-rounded">
                                    Reset
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card table-card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
                    <div>
                        <h5 class="fw-bold mb-0">List Paket Harga</h5>
                        <small class="text-muted">Paket aktif akan muncul di form booking user.</small>
                    </div>

                    <span class="badge bg-dark rounded-pill px-3 py-2">
                        {{ $packages->total() }} Data
                    </span>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Paket</th>
                                <th>Tipe Room</th>
                                <th>Durasi</th>
                                <th>Harga</th>
                                <th>Hari</th>
                                <th>Jam Paket</th>
                                <th>Status</th>
                                <th style="width: 190px;">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($packages as $package)
                                <tr>
                                    <td>
                                        <strong>#{{ $package->id }}</strong>
                                    </td>

                                    <td>
                                        <strong>{{ $package->package_name }}</strong>
                                        <div class="small-muted">
                                            {{ $package->description ?: 'Tidak ada deskripsi' }}
                                        </div>
                                    </td>

                                    <td>
                                        <strong>{{ $package->roomType->type_name ?? '-' }}</strong>
                                    </td>

                                    <td>
                                        {{ $package->duration_hours }} Jam
                                    </td>

                                    <td>
                                        <strong class="text-success">
                                            Rp {{ number_format($package->price, 0, ',', '.') }}
                                        </strong>
                                    </td>

                                    <td>
                                        <span class="badge-status badge-day">
                                            {{ ucfirst($package->day_type) }}
                                        </span>
                                    </td>

                                    <td>
                                        @if($package->start_time && $package->end_time)
                                            {{ substr($package->start_time, 0, 5) }} - {{ substr($package->end_time, 0, 5) }}
                                        @else
                                            <span class="text-muted">Bebas</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($package->is_active)
                                            <span class="badge-status badge-active">Aktif</span>
                                        @else
                                            <span class="badge-status badge-inactive">Nonaktif</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="d-flex gap-2 flex-wrap">
                                            <a href="{{ route('admin.packages.edit', $package->id) }}"
                                               class="btn btn-sm btn-purple btn-rounded">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.packages.toggle', $package->id) }}"
                                                  method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-dark btn-rounded"
                                                        onclick="return confirm('Ubah status paket ini?')">
                                                    {{ $package->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>

                                            <form action="{{ route('admin.packages.destroy', $package->id) }}"
                                                  method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger btn-rounded"
                                                        onclick="return confirm('Yakin ingin menghapus paket ini?')">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5 text-muted">
                                        Belum ada data paket harga.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-footer bg-white border-0 p-4">
                <div class="d-flex justify-content-end">
                    {{ $packages->links() }}
                </div>
            </div>
        </div>

    </div>
</div>
@endsection