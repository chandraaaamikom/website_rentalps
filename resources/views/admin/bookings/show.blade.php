@extends('layouts.admin')

@section('title', 'Detail Booking - Admin')

@section('content')
<div class="mb-4">
    <h1 class="page-title">
        <i class="bi bi-calendar-check"></i> Detail Booking {{ $reserve->id }}
    </h1>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Informasi Booking</h5>
            </div>
            <div class="card-body p-4">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted mb-1">User</p>
                        <h5 class="fw-bold">{{ $reserve->user->name }}</h5>
                        <p class="text-muted">{{ $reserve->user->email }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-1">Room</p>
                        <h5 class="fw-bold">{{ $reserve->room->room_name }}</h5>
                        <p class="text-muted">{{ $reserve->room->roomType->type_name }}</p>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted mb-1">Tanggal</p>
                        <p class="fw-bold">{{ \Carbon\Carbon::parse($reserve->tanggal)->format('d F Y') }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-1">Waktu</p>
                        <p class="fw-bold">
                            {{ \Carbon\Carbon::parse($reserve->waktu_mulai)->format('H:i') }} - 
                            {{ \Carbon\Carbon::parse($reserve->waktu_selesai)->format('H:i') }}
                        </p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted mb-1">Durasi</p>
                        <p class="fw-bold">{{ $reserve->durasi_jam }} Jam</p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-1">Total Harga</p>
                        <p class="fw-bold text-primary">Rp {{ number_format($reserve->total_harga, 0, ',', '.') }}</p>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <p class="text-muted mb-1">Status</p>
                        @php
                            $statusColors = [
                                'pending' => 'warning',
                                'confirmed' => 'success',
                                'finished' => 'info',
                                'canceled' => 'danger',
                                'no-show' => 'secondary'
                            ];
                        @endphp
                        <span class="badge bg-{{ $statusColors[$reserve->status] ?? 'secondary' }} p-2">
                            {{ ucfirst($reserve->status) }}
                        </span>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-1">Dibuat</p>
                        <p class="fw-bold">{{ $reserve->created_at->format('d M Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Aksi</h5>
            </div>
            <div class="card-body">
                @if($reserve->status == 'pending')
                    <form action="{{ route('admin.bookings.confirm', $reserve->id) }}" method="POST" class="mb-2">
                        @csrf
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-check-circle"></i> Konfirmasi
                        </button>
                    </form>
                @endif

                @if(in_array($reserve->status, ['pending', 'confirmed']))
                    <form action="{{ route('admin.bookings.cancel', $reserve->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Yakin ingin membatalkan?')">
                            <i class="bi bi-x-circle"></i> Batalkan
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection