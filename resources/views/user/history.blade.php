@extends('layouts.app')

@section('title', 'Riwayat Booking - Rental PS')

@section('content')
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

    .history-wrapper {
        max-width: 1200px;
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

    .page-hero-icon {
        position: absolute;
        right: 28px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 10rem;
        opacity: 0.1;
    }

    .filter-shell {
        background: white;
        border: 1px solid #eef2f7;
        border-radius: 999px;
        padding: 8px;
        box-shadow: 0 14px 38px rgba(15, 23, 42, 0.08);
        display: inline-flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .btn-filter {
        border: 1px solid transparent;
        color: #64748b;
        border-radius: 999px;
        padding: 9px 20px;
        font-weight: 800;
        transition: all 0.25s ease;
        background: white;
    }

    .btn-filter:hover {
        background: #f8fafc;
        transform: translateY(-2px);
    }

    .btn-filter.active {
        background: linear-gradient(135deg, #111827, #7e22ce);
        color: white;
        border-color: transparent;
        box-shadow: 0 10px 24px rgba(126, 34, 206, 0.22);
    }

    .booking-card {
        border: none;
        border-radius: 26px;
        background: white;
        box-shadow: 0 14px 42px rgba(15, 23, 42, 0.08);
        transition: all 0.25s ease;
        overflow: hidden;
        border-left: 6px solid transparent;
    }

    .booking-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 52px rgba(15, 23, 42, 0.12);
    }

    .status-indicator-pending {
        border-left-color: #fbbf24;
    }

    .status-indicator-confirmed {
        border-left-color: #22c55e;
    }

    .status-indicator-finished {
        border-left-color: var(--c-purple);
    }

    .status-indicator-canceled {
        border-left-color: #ef4444;
    }

    .badge-status {
        padding: 7px 14px;
        border-radius: 999px;
        font-weight: 900;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .bg-pending-soft {
        background: #fffbeb;
        color: #b45309;
    }

    .bg-confirmed-soft {
        background: #dcfce7;
        color: #15803d;
    }

    .bg-finished-soft {
        background: #f3e8ff;
        color: #6b21a8;
    }

    .bg-canceled-soft {
        background: #fee2e2;
        color: #b91c1c;
    }

    .icon-box {
        width: 62px;
        height: 62px;
        border-radius: 18px;
        background: var(--c-purple-soft);
        color: var(--c-purple);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        flex-shrink: 0;
    }

    .detail-mini-icon {
        width: 42px;
        height: 42px;
        border-radius: 14px;
        background: #f8fafc;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .empty-card {
        background: white;
        border: 1px solid #eef2f7;
        border-radius: 28px;
        box-shadow: 0 14px 42px rgba(15, 23, 42, 0.08);
        padding: 60px 20px;
        text-align: center;
    }

    .btn-pill {
        border-radius: 999px;
        font-weight: 800;
        padding: 10px 24px;
    }

    @media (max-width: 768px) {
        .page-hero {
            padding: 30px;
            border-radius: 26px;
        }

        .page-hero-icon {
            display: none;
        }

        .filter-shell {
            border-radius: 24px;
        }
    }
</style>

<div class="container py-5">
    <div class="history-wrapper">

        {{-- Header Section --}}
        <div class="page-hero mb-5">
            <i class="bi bi-clock-history page-hero-icon"></i>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center position-relative z-2">
                <div>
                    <h2 class="fw-bold display-6 mb-2">Riwayat Booking</h2>
                    <p class="mb-0 text-white-50 lead">Kelola dan pantau semua aktivitas rental kamu.</p>
                </div>

                <div class="mt-4 mt-md-0">
                    <a href="{{ route('home') }}" class="btn btn-light rounded-pill px-4 fw-bold shadow-sm" style="color: var(--c-purple);">
                        <i class="bi bi-arrow-left me-2"></i> Kembali ke Home
                    </a>
                </div>
            </div>
        </div>

        {{-- Filter Section --}}
        <div class="mb-4">
            <div class="filter-shell">
                <button type="button" class="btn btn-filter active" onclick="filterStatus('all', event)">
                    Semua
                </button>
                <button type="button" class="btn btn-filter" onclick="filterStatus('pending', event)">
                    Pending
                </button>
                <button type="button" class="btn btn-filter" onclick="filterStatus('confirmed', event)">
                    Confirmed
                </button>
                <button type="button" class="btn btn-filter" onclick="filterStatus('finished', event)">
                    Selesai
                </button>
                <button type="button" class="btn btn-filter" onclick="filterStatus('canceled', event)">
                    Dibatalkan
                </button>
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
                                        <div class="icon-box me-3">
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
                                        <div class="detail-mini-icon me-3">
                                            <i class="bi bi-calendar-event"></i>
                                        </div>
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
                                <div class="mt-4 p-3 rounded-4 border border-success border-opacity-25 bg-success bg-opacity-10 d-flex align-items-start">
                                    <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                    <small class="text-success-emphasis">Booking kamu telah dikonfirmasi. Harap hadir maksimal 15 menit setelah waktu mulai.</small>
                                </div>
                            @endif

                            @if($reserve->status == 'no-show')
                                <div class="mt-4 p-3 rounded-4 border border-warning border-opacity-25 bg-warning bg-opacity-10 d-flex align-items-start">
                                    <i class="bi bi-exclamation-triangle-fill text-warning me-2 mt-1"></i>
                                    <small class="text-warning-emphasis">Kamu tercatat tidak hadir pada jadwal ini.</small>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="empty-card">
                        <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle mb-4" style="width: 120px; height: 120px;">
                            <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                        </div>
                        <h3 class="fw-bold text-dark">Belum Ada Riwayat</h3>
                        <p class="text-muted mb-4">Kamu belum melakukan booking apapun.</p>
                        <a href="{{ route('user.reserve') }}" class="btn btn-dark btn-pill px-5 py-2">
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
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function filterStatus(status, event) {
    document.querySelectorAll('.btn-filter').forEach(btn => btn.classList.remove('active'));

    if (event && event.target) {
        event.target.classList.add('active');
    }

    const items = document.querySelectorAll('.booking-item');
    
    if (status === 'all') {
        items.forEach(item => {
            item.style.display = 'block';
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
        text: "Apakah kamu yakin ingin membatalkan booking ini?",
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