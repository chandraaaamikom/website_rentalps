@extends('layouts.app')

@section('title', 'Riwayat Booking - Rental PS')

@section('content')
<style>
    /* Custom CSS untuk History Page */
    :root {
        --c-dark: #0f0f0f;
        --c-purple: #7e22ce;
        --c-purple-light: #a855f7;
        --c-purple-bg: #f3e8ff;
    }

    body {
        background-color: #f8fafc;
    }

    /* Header Ungu Besar */
    .history-header {
        background: linear-gradient(135deg, var(--c-dark) 0%, var(--c-purple) 100%);
        border-radius: 30px;
        position: relative;
        overflow: hidden;
    }

    /* Tombol Filter */
    .btn-filter {
        border: 1px solid #e2e8f0;
        color: #64748b;
        border-radius: 50px;
        padding: 8px 20px;
        font-weight: 600;
        transition: all 0.3s;
        background: white;
    }
    .btn-filter:hover {
        background-color: #f1f5f9;
        transform: translateY(-2px);
    }
    .btn-filter.active {
        background-color: var(--c-dark);
        color: white;
        border-color: var(--c-dark);
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }

    /* Kartu Booking */
    .booking-card {
        border: none;
        border-radius: 20px;
        background: white;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
        border-left: 5px solid transparent; /* Border indikator status */
    }
    
    .booking-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }

    /* Warna Indikator Status */
    .status-indicator-pending { border-left-color: #fbbf24; }
    .status-indicator-confirmed { border-left-color: #22c55e; }
    .status-indicator-finished { border-left-color: var(--c-purple); }
    .status-indicator-canceled { border-left-color: #ef4444; }

    /* Badge Status Modern */
    .badge-status {
        padding: 6px 14px;
        border-radius: 30px;
        font-weight: 700;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }
    .bg-pending-soft { background-color: #fffbeb; color: #b45309; }
    .bg-confirmed-soft { background-color: #dcfce7; color: #15803d; }
    .bg-finished-soft { background-color: #f3e8ff; color: #6b21a8; }
    .bg-canceled-soft { background-color: #fee2e2; color: #b91c1c; }

    /* Icon Box */
    .icon-box {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
    }
</style>

<div class="container py-5">
    {{-- Header Section --}}
    <div class="row mb-5">
        <div class="col-12">
            <div class="card border-0 shadow-lg history-header text-white p-4 p-md-5">
                {{-- Dekorasi Background --}}
                <div style="position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
                <i class="bi bi-clock-history position-absolute text-white" style="font-size: 10rem; right: 20px; top: 50%; transform: translateY(-50%); opacity: 0.1;"></i>

                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center position-relative z-2">
                    <div>
                        <h2 class="fw-bold display-6 mb-2">Riwayat Booking</h2>
                        <p class="mb-0 text-white-50 lead">Kelola dan pantau semua aktivitas rental Anda.</p>
                    </div>
                    <div class="mt-4 mt-md-0">
                        <a href="{{ route('home') }}" class="btn btn-light rounded-pill px-4 fw-bold shadow-sm" style="color: var(--c-purple);">
                            <i class="bi bi-arrow-left me-2"></i> Kembali ke Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Section --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex flex-wrap gap-2 p-1 bg-white rounded-pill shadow-sm d-inline-flex" style="border: 1px solid #f1f5f9;">
                <button type="button" class="btn btn-filter active" onclick="filterStatus('all')">
                    Semua
                </button>
                <button type="button" class="btn btn-filter" onclick="filterStatus('pending')">
                    Pending
                </button>
                <button type="button" class="btn btn-filter" onclick="filterStatus('confirmed')">
                    Confirmed
                </button>
                <button type="button" class="btn btn-filter" onclick="filterStatus('finished')">
                    Selesai
                </button>
                <button type="button" class="btn btn-filter" onclick="filterStatus('canceled')">
                    Dibatalkan
                </button>
            </div>
        </div>
    </div>

    {{-- List Booking --}}
    <div class="row">
        <div class="col-12">
            @forelse($reserves as $reserve)
                @php
                    $statusClass = match($reserve->status) {
                        'pending' => 'pending',
                        'confirmed' => 'confirmed',
                        'finished' => 'finished',
                        'canceled', 'no-show' => 'canceled',
                        default => 'pending'
                    };
                    
                    $badgeClass = match($reserve->status) {
                        'pending' => 'bg-pending-soft',
                        'confirmed' => 'bg-confirmed-soft',
                        'finished' => 'bg-finished-soft',
                        'canceled' => 'bg-canceled-soft',
                        'no-show' => 'bg-canceled-soft',
                        default => 'bg-light text-dark'
                    };

                    $statusLabel = match($reserve->status) {
                        'finished' => 'Selesai',
                        'no-show' => 'No Show',
                        default => ucfirst($reserve->status)
                    };
                @endphp

                <div class="card booking-card mb-4 booking-item status-indicator-{{ $statusClass }}" data-status="{{ $reserve->status }}">
                    <div class="card-body p-4">
                        <div class="row align-items-center g-4">
                            {{-- Icon & Info Room --}}
                            <div class="col-lg-4">
                                <div class="d-flex align-items-center">
                                    <div class="icon-box me-3 flex-shrink-0" style="background-color: var(--c-purple-bg); color: var(--c-purple);">
                                        <i class="bi bi-controller"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold mb-1 text-dark">{{ $reserve->room->room_name }}</h5>
                                        <span class="text-muted small text-uppercase fw-bold">{{ $reserve->room->roomType->type_name }}</span>
                                    </div>
                                </div>
                            </div>

                            {{-- Tanggal & Waktu --}}
                            <div class="col-lg-3">
                                <div class="d-flex align-items-center">
                                    <div class="me-3 text-muted fs-4"><i class="bi bi-calendar-event"></i></div>
                                    <div>
                                        <p class="mb-0 fw-bold text-dark">{{ \Carbon\Carbon::parse($reserve->tanggal)->format('d M Y') }}</p>
                                        <small class="text-muted">
                                            {{ \Carbon\Carbon::parse($reserve->waktu_mulai)->format('H:i') }} - 
                                            {{ \Carbon\Carbon::parse($reserve->waktu_selesai)->format('H:i') }}
                                        </small>
                                    </div>
                                </div>
                            </div>

                            {{-- Harga --}}
                            <div class="col-lg-2">
                                <p class="mb-0 fw-bold text-dark fs-5">Rp {{ number_format($reserve->total_harga, 0, ',', '.') }}</p>
                                <small class="text-muted">{{ $reserve->durasi_jam }} Jam</small>
                            </div>

                            {{-- Status & Action --}}
                            <div class="col-lg-3 text-lg-end">
                                <div class="d-flex flex-column align-items-lg-end gap-2">
                                    <span class="badge badge-status {{ $badgeClass }}">
                                        {{ $statusLabel }}
                                    </span>

                                    @if($reserve->status == 'pending')
                                        <button type="button" class="btn btn-outline-danger btn-sm rounded-pill fw-bold px-3" onclick="cancelBooking({{ $reserve->id }})">
                                            Batalkan
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Alert Info Tambahan --}}
                        @if($reserve->status == 'confirmed')
                            <div class="mt-4 p-3 rounded-3 border border-success border-opacity-25 bg-success bg-opacity-10 d-flex align-items-start">
                                <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                <small class="text-success-emphasis">Booking Anda telah dikonfirmasi. Harap hadir maksimal 15 menit setelah waktu mulai.</small>
                            </div>
                        @endif

                        @if($reserve->status == 'no-show')
                            <div class="mt-4 p-3 rounded-3 border border-warning border-opacity-25 bg-warning bg-opacity-10 d-flex align-items-start">
                                <i class="bi bi-exclamation-triangle-fill text-warning me-2 mt-1"></i>
                                <small class="text-warning-emphasis">Anda tercatat tidak hadir pada jadwal ini.</small>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle mb-4" style="width: 120px; height: 120px;">
                        <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                    </div>
                    <h3 class="fw-bold text-dark">Belum Ada Riwayat</h3>
                    <p class="text-muted mb-4">Anda belum melakukan booking apapun.</p>
                    <a href="{{ route('user.reserve') }}" class="btn btn-dark rounded-pill px-5 py-2 fw-bold" style="background-color: var(--c-dark);">
                        Mulai Booking
                    </a>
                </div>
            @endforelse
        </div>
    </div>

    @if($reserves->hasPages())
        <div class="row mt-4">
            <div class="col-12 d-flex justify-content-center">
                {{ $reserves->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function filterStatus(status) {
    // Update active button style
    document.querySelectorAll('.btn-filter').forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');

    // Filter logic
    const items = document.querySelectorAll('.booking-item');
    
    if (status === 'all') {
        items.forEach(item => {
            item.style.display = 'block';
            // Reset animasi agar smooth saat muncul kembali
            item.style.opacity = '0';
            setTimeout(() => item.style.opacity = '1', 50);
        });
    } else {
        items.forEach(item => {
            if (item.getAttribute('data-status') === status) {
                item.style.display = 'block';
                item.style.opacity = '0';
                setTimeout(() => item.style.opacity = '1', 50);
            } else {
                item.style.display = 'none';
            }
        });
    }
}

function cancelBooking(id) {
    Swal.fire({
        title: 'Batalkan Booking?',
        text: "Apakah Anda yakin ingin membatalkan booking ini?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, Batalkan',
        cancelButtonText: 'Kembali',
        customClass: {
            popup: 'rounded-4',
            confirmButton: 'rounded-pill px-4',
            cancelButton: 'rounded-pill px-4'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/history/${id}/cancel`;
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            
            form.appendChild(csrfToken);
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>
@endpush
@endsection