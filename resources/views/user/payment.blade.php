@extends('layouts.app')

@section('title', 'Pembayaran - Rental PS')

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

    .payment-wrapper {
        max-width: 920px;
        margin: 0 auto;
    }

    .page-hero {
        background:
            radial-gradient(circle at 80% 25%, rgba(168, 85, 247, 0.35), transparent 30%),
            linear-gradient(135deg, #080808 0%, #111827 55%, #3b0764 100%);
        border-radius: 32px;
        color: white;
        padding: 38px;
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

    .payment-card {
        border: 0;
        border-radius: 30px;
        background: white;
        box-shadow: 0 18px 58px rgba(15, 23, 42, 0.11);
        overflow: hidden;
    }

    .timer-badge {
        background: #fee2e2;
        color: #b91c1c;
        padding: 10px 20px;
        border-radius: 999px;
        font-weight: 900;
        font-size: 1.05rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: 1px solid #fecaca;
    }

    .total-amount {
        font-size: clamp(2rem, 6vw, 3rem);
        font-weight: 900;
        color: var(--c-purple);
        letter-spacing: -1px;
    }

    .info-row {
        background: #f8fafc;
        border: 1px solid #eef2f7;
        border-radius: 18px;
        padding: 15px 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 10px;
    }

    .qr-container {
        background: #fff;
        padding: 22px;
        border-radius: 24px;
        border: 2px dashed #cbd5e1;
        display: inline-block;
        position: relative;
        box-shadow: 0 14px 38px rgba(15, 23, 42, 0.08);
    }

    .upload-box {
        background: #f8fafc;
        border-radius: 24px;
        padding: 22px;
        text-align: left;
        border: 1px solid #eef2f7;
    }

    .form-control,
    .form-select {
        border-radius: 16px;
        border: 1px solid var(--c-border);
        padding: 0.78rem 1rem;
        color: #0f172a;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--c-purple-light);
        box-shadow: 0 0 0 0.2rem rgba(168, 85, 247, 0.16);
    }

    .status-badge-payment {
        display: inline-block;
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 900;
        white-space: nowrap;
    }

    .status-waiting {
        background: #fef3c7;
        color: #92400e;
    }

    .status-uploaded {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .status-approved {
        background: #dcfce7;
        color: #166534;
    }

    .status-rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    .status-expired {
        background: #e5e7eb;
        color: #374151;
    }

    .pulse-ring {
        display: inline-block;
        width: 15px;
        height: 15px;
        border-radius: 50%;
        background-color: #fbbf24;
        box-shadow: 0 0 0 0 rgba(251, 191, 36, 0.7);
        animation: pulse-yellow 2s infinite;
        flex-shrink: 0;
    }

    @keyframes pulse-yellow {
        0% {
            transform: scale(0.95);
            box-shadow: 0 0 0 0 rgba(251, 191, 36, 0.7);
        }

        70% {
            transform: scale(1);
            box-shadow: 0 0 0 10px rgba(251, 191, 36, 0);
        }

        100% {
            transform: scale(0.95);
            box-shadow: 0 0 0 0 rgba(251, 191, 36, 0);
        }
    }

    .proof-preview {
        width: 100%;
        max-height: 420px;
        object-fit: contain;
        border-radius: 18px;
        border: 1px solid #e5e7eb;
        margin-top: 12px;
        background: #fff;
    }

    .btn-pill {
        border-radius: 999px;
        font-weight: 800;
        padding: 11px 22px;
        transition: all 0.25s ease;
    }

    .btn-purple {
        background: linear-gradient(135deg, var(--c-purple), var(--c-purple-light));
        color: white;
        border: none;
        box-shadow: 0 12px 28px rgba(126, 34, 206, 0.32);
    }

    .btn-purple:hover {
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 16px 34px rgba(126, 34, 206, 0.45);
    }

    @media (max-width: 576px) {
        .page-hero {
            padding: 28px;
            border-radius: 26px;
        }

        .info-row {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

@php
    $payment = $reserve->payment;
    $paymentStatus = $payment->status ?? 'waiting';

    $statusClass = match ($paymentStatus) {
        'waiting' => 'status-waiting',
        'uploaded' => 'status-uploaded',
        'approved' => 'status-approved',
        'rejected' => 'status-rejected',
        'expired' => 'status-expired',
        default => 'status-waiting',
    };

    $statusLabel = match ($paymentStatus) {
        'waiting' => 'Menunggu Pembayaran',
        'uploaded' => 'Menunggu Verifikasi Admin',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'expired' => 'Expired',
        default => ucfirst($paymentStatus),
    };

    $waText = rawurlencode(
        "Halo Admin, saya ingin konfirmasi pembayaran booking Rental PS.\n" .
        "Invoice: " . ($payment->invoice_number ?? '-') . "\n" .
        "Kode Booking: #" . $reserve->id . "\n" .
        "Nama: " . ($reserve->user->name ?? '-') . "\n" .
        "Ruangan: " . ($reserve->room->room_name ?? '-') . "\n" .
        "Tanggal: " . \Carbon\Carbon::parse($reserve->tanggal)->format('d-m-Y') . "\n" .
        "Jam: " . substr($reserve->waktu_mulai, 0, 5) . " - " . substr($reserve->waktu_selesai, 0, 5) . "\n" .
        "Total: Rp " . number_format($reserve->total_harga, 0, ',', '.') . "\n" .
        "Mohon dicek ya."
    );
@endphp

<div class="container py-5">
    <div class="payment-wrapper">

        {{-- Header --}}
        <div class="page-hero mb-4 text-center">
            <div class="position-relative z-2">
                <div class="mb-3">
                    <i class="bi bi-qr-code-scan" style="font-size: 3rem;"></i>
                </div>
                <h3 class="fw-bold mb-1">
                    Pembayaran Booking
                </h3>
                <p class="text-white-50 mb-0 small">
                    Selesaikan pembayaran dan upload bukti agar admin bisa verifikasi.
                </p>
            </div>
        </div>

        {{-- Flash Message --}}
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

        {{-- Validation Errors --}}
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

        {{-- Main Card --}}
        <div class="card payment-card p-4 p-md-5 text-center">

            {{-- Timer --}}
            @if($reserve->status === 'pending' && in_array($paymentStatus, ['waiting', 'rejected']))
                <div class="mb-4">
                    <div class="timer-badge" id="countdown-box">
                        <i class="bi bi-stopwatch"></i>
                        <span id="timer">--:--</span>
                    </div>
                </div>
            @endif

            {{-- Total --}}
            <p class="text-muted text-uppercase fw-bold small mb-1">
                Total Tagihan
            </p>

            <div class="total-amount mb-4">
                Rp {{ number_format($reserve->total_harga, 0, ',', '.') }}
            </div>

            {{-- Detail Info --}}
            <div class="info-row">
                <span class="text-muted fw-bold">Invoice</span>
                <span class="fw-bold text-dark text-end">
                    {{ $payment->invoice_number ?? 'Belum tersedia' }}
                </span>
            </div>

            <div class="info-row">
                <span class="text-muted fw-bold">Kode Booking</span>
                <span class="fw-bold text-dark">
                    #{{ $reserve->id }}
                </span>
            </div>

            <div class="info-row">
                <span class="text-muted fw-bold">Status Booking</span>
                <span class="fw-bold text-dark text-end">
                    {{ ucfirst($reserve->status) }}
                </span>
            </div>

            <div class="info-row">
                <span class="text-muted fw-bold">Status Pembayaran</span>
                <span class="status-badge-payment {{ $statusClass }}">
                    {{ $statusLabel }}
                </span>
            </div>

            <div class="info-row">
                <span class="text-muted fw-bold">Ruangan</span>
                <span class="fw-bold text-dark text-end">
                    {{ $reserve->room->room_name ?? '-' }}
                </span>
            </div>

            <div class="info-row">
                <span class="text-muted fw-bold">Tipe Ruangan</span>
                <span class="fw-bold text-dark text-end">
                    {{ $reserve->room->roomType->type_name ?? '-' }}
                </span>
            </div>

            <div class="info-row">
                <span class="text-muted fw-bold">Jadwal</span>
                <span class="fw-bold text-dark text-end">
                    {{ \Carbon\Carbon::parse($reserve->tanggal)->format('d M Y') }},
                    {{ substr($reserve->waktu_mulai, 0, 5) }} -
                    {{ substr($reserve->waktu_selesai, 0, 5) }}
                </span>
            </div>

            <div class="info-row">
                <span class="text-muted fw-bold">Durasi</span>
                <span class="fw-bold text-dark text-end">
                    {{ $reserve->durasi_jam }} Jam
                </span>
            </div>

            {{-- QR Section --}}
            @if($reserve->status === 'pending' && in_array($paymentStatus, ['waiting', 'rejected']))
                <div class="mb-4 mt-4">
                    <p class="fw-bold mb-3 text-dark">
                        Scan QRIS Dana / QR Percobaan
                    </p>

                    <div class="qr-container">
                        @isset($qrCode)
                            {!! $qrCode !!}
                        @else
                            <img src="{{ asset('images/qr.jpeg') }}"
                                 alt="QR Code"
                                 class="img-fluid"
                                 style="max-width: 220px;">
                        @endisset
                    </div>

                    <p class="text-muted mt-3 mb-0 small">
                        QR ini bisa dipakai sebagai percobaan dulu. Jika belum memakai QRIS asli, gunakan QR Dana atau QR dummy.
                    </p>
                </div>
            @endif

            {{-- Upload Bukti Pembayaran --}}
            @if($reserve->status === 'pending' && in_array($paymentStatus, ['waiting', 'rejected']))
                <div class="upload-box mt-4 mb-4">
                    <h5 class="fw-bold mb-3 text-dark text-center">
                        Upload Bukti Pembayaran
                    </h5>

                    @if($paymentStatus === 'rejected')
                        <div class="alert alert-danger rounded-4 border-0">
                            <strong>Bukti pembayaran ditolak:</strong><br>
                            {{ $payment->admin_note ?? 'Bukti pembayaran tidak valid. Silakan upload ulang.' }}
                        </div>
                    @endif

                    <form action="{{ route('user.payment.upload', $reserve->id) }}"
                          method="POST"
                          enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Metode Pembayaran
                            </label>

                            <select name="method" class="form-control" required>
                                <option value="qris" {{ old('method', $payment->method ?? 'qris') == 'qris' ? 'selected' : '' }}>
                                    QRIS / Dana
                                </option>
                                <option value="transfer" {{ old('method', $payment->method ?? '') == 'transfer' ? 'selected' : '' }}>
                                    Transfer Bank
                                </option>
                            </select>

                            @error('method')
                                <small class="text-danger d-block mt-1">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Bukti Pembayaran
                            </label>

                            <input type="file"
                                   name="proof_image"
                                   class="form-control"
                                   accept="image/*"
                                   required>

                            <small class="text-muted">
                                Format: JPG, JPEG, PNG, WEBP. Maksimal 2MB.
                            </small>

                            @error('proof_image')
                                <small class="text-danger d-block mt-1">{{ $message }}</small>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-purple btn-pill w-100">
                            <i class="bi bi-cloud-arrow-up me-2"></i>
                            Upload Bukti Pembayaran
                        </button>
                    </form>
                </div>
            @endif

            {{-- Status Uploaded --}}
            @if($paymentStatus === 'uploaded')
                <div class="alert alert-warning border-0 rounded-4 d-flex align-items-center justify-content-center gap-3 mb-4 mt-4">
                    <span class="pulse-ring"></span>
                    <div class="text-start">
                        <strong class="d-block text-dark">
                            Menunggu Konfirmasi Admin
                        </strong>
                        <small class="text-muted">
                            Bukti pembayaran sudah diupload. Silakan tunggu admin melakukan verifikasi.
                        </small>
                    </div>
                </div>

                @if($payment && $payment->proof_image)
                    <div class="text-start mb-4">
                        <strong class="text-dark">
                            Bukti Pembayaran yang Diupload:
                        </strong>

                        <img src="{{ asset('storage/' . $payment->proof_image) }}"
                             alt="Bukti Pembayaran"
                             class="proof-preview">
                    </div>
                @endif
            @endif

            {{-- Status Approved --}}
            @if($paymentStatus === 'approved')
                <div class="alert alert-success rounded-4 border-0 mt-4 mb-4">
                    <strong>Pembayaran Disetujui.</strong><br>
                    Booking kamu sudah dikonfirmasi oleh admin.
                </div>
            @endif

            {{-- Status Expired --}}
            @if($paymentStatus === 'expired')
                <div class="alert alert-secondary rounded-4 border-0 mt-4 mb-4">
                    <strong>Pembayaran Expired.</strong><br>
                    Waktu pembayaran sudah habis. Silakan lakukan booking ulang.
                </div>
            @endif

            {{-- Action Button --}}
            <div class="d-grid gap-2">
                <a href="https://wa.me/6281231414826?text={{ $waText }}"
                   target="_blank"
                   class="btn btn-success btn-pill">
                    <i class="bi bi-whatsapp me-2"></i>
                    Konfirmasi ke Admin
                </a>

                <a href="{{ route('user.history') }}"
                   class="btn btn-outline-dark btn-pill">
                    Cek Riwayat Booking
                </a>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let timeLimit = {{ (int) ($sisaWaktu ?? 0) }};
    let timerInterval = null;
    let hasExpiredAlertShown = false;

    function updateTimer() {
        const timerElement = document.getElementById('timer');
        const countdownBox = document.getElementById('countdown-box');

        if (!timerElement || !countdownBox) {
            return;
        }

        if (timeLimit <= 0) {
            clearInterval(timerInterval);

            timerElement.innerText = "WAKTU HABIS";
            countdownBox.style.backgroundColor = '#ef4444';
            countdownBox.style.color = 'white';

            if (!hasExpiredAlertShown) {
                hasExpiredAlertShown = true;

                Swal.fire({
                    icon: 'error',
                    title: 'Waktu Habis!',
                    text: 'Booking otomatis dibatalkan.',
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = "{{ route('user.history') }}";
                });
            }

            return;
        }

        const minutes = Math.floor(timeLimit / 60);
        const seconds = timeLimit % 60;

        timerElement.innerText =
            String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');

        timeLimit--;
    }

    @if($reserve->status === 'pending' && in_array($paymentStatus, ['waiting', 'rejected']))
        timerInterval = setInterval(updateTimer, 1000);
        updateTimer();
    @endif

    const checkStatusInterval = setInterval(function () {
        fetch("{{ route('user.booking.status', $reserve->id) }}")
            .then(response => response.json())
            .then(data => {
                if (data.status === 'confirmed') {
                    clearInterval(checkStatusInterval);

                    if (timerInterval) {
                        clearInterval(timerInterval);
                    }

                    Swal.fire({
                        icon: 'success',
                        title: 'Pembayaran Berhasil!',
                        text: 'Booking Anda telah dikonfirmasi.',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = "{{ route('user.history') }}";
                    });
                }

                if (data.status === 'canceled') {
                    clearInterval(checkStatusInterval);

                    if (timerInterval) {
                        clearInterval(timerInterval);
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Booking Dibatalkan',
                        text: 'Booking sudah dibatalkan atau waktu pembayaran habis.',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = "{{ route('user.history') }}";
                    });
                }
            })
            .catch(error => {
                console.error('Gagal cek status booking:', error);
            });
    }, 3000);
</script>
@endpush