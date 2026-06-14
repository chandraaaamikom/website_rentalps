@extends('layouts.admin')

@section('title', 'Detail User - Admin')

@section('content')
<div class="mb-4">
    <h1 class="page-title">
        <i class="bi bi-person"></i> Detail User
    </h1>
</div>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center p-4">
                <i class="bi bi-person-circle text-primary" style="font-size: 100px;"></i>
                <h3 class="fw-bold mt-3">{{ $user->name }}</h3>
                <p class="text-muted">{{ $user->email }}</p>
                <span class="badge bg-{{ $user->role == 'admin' ? 'danger' : 'primary' }} mb-3">
                    {{ ucfirst($user->role) }}
                </span>
                <hr>
                <div class="text-start">
                    <p class="mb-2">
                        <i class="bi bi-calendar"></i> 
                        <strong>Terdaftar:</strong> {{ $user->created_at->format('d M Y') }}
                    </p>
                    <p class="mb-0">
                        <i class="bi bi-clock"></i> 
                        <strong>Terakhir update:</strong> {{ $user->updated_at->format('d M Y') }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-calendar-check"></i> Riwayat Booking
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Room</th>
                                <th>Tanggal</th>
                                <th>Durasi</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($user->reserves as $reserve)
                                <tr>
                                    <td>
                                        <strong>{{ $reserve->room->room_name }}</strong><br>
                                        <small class="text-muted">{{ $reserve->room->roomType->type_name }}</small>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($reserve->tanggal)->format('d M Y') }}</td>
                                    <td>{{ $reserve->durasi_jam }} jam</td>
                                    <td>Rp {{ number_format($reserve->total_harga, 0, ',', '.') }}</td>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'pending' => 'warning',
                                                'confirmed' => 'success',
                                                'finished' => 'info',
                                                'canceled' => 'danger',
                                                'no-show' => 'secondary'
                                            ];
                                        @endphp
                                        <span class="badge bg-{{ $statusColors[$reserve->status] ?? 'secondary' }}">
                                            {{ ucfirst($reserve->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <p class="text-muted mb-0">Belum ada riwayat booking</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>
@endsection