@extends('layouts.app')

@section('title', 'Pembayaran - Rental PS')

@section('content')
<style>
    /* Custom CSS Tema Ungu Hitam Putih */
    :root {
        --c-dark: #0f0f0f;
        --c-purple: #7e22ce;
        --c-purple-light: #a855f7;
        --c-purple-bg: #f3e8ff;
    }

    body {
        background-color: #f8fafc;
    }

    .payment-header {
        background: linear-gradient(135deg, var(--c-dark) 0%, var(--c-purple) 100%);
        border-radius: 30px;
        position: relative;
        overflow: hidden;
    }

    .card-payment {
        border: none;
        border-radius: 25px;
        background: white;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .qr-container {
        background: #fff;
        padding: 20px;
        border-radius: 20px;
        border: 2px dashed #cbd5e1;
        display: inline-block;
        position: relative;
    }

    .timer-badge {
        background-color: #fee2e2;
        color: #b91c1c;
        padding: 8px 20px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 1.1rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .total-amount {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--c-purple);
        letter-spacing: -1px;
    }

    /* Animasi Loading */
    .pulse-ring {
        display: inline-block;
        width: 15px;
        height: 15px;
        border-radius: 50%;
        background-color: #fbbf24;
        box-shadow: 0 0 0 0 rgba(251, 191, 36, 0.7);
        animation: pulse-yellow 2s infinite;
    }

    @keyframes pulse-yellow {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(251, 191, 36, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(251, 191, 36, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(251, 191, 36, 0); }
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            
            {{-- Header Card --}}
            <div class="card payment-header text-white p-4 mb-4 text-center shadow-lg">
                <div style="position: absolute; top: -30px; left: -30px; width: 100px; height: 100px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
                
                <div class="position-relative z-2">
                    <h3 class="fw-bold mb-1">Menunggu Pembayaran</h3>
                    <p class="text-white-50 mb-0 small">Selesaikan pembayaran sebelum waktu habis</p>
                </div>
            </div>

            {{-- Main Payment Card --}}
            <div class="card card-payment p-4 p-md-5 text-center">
                
                {{-- Timer --}}
                <div class="mb-4">
                    <div class="timer-badge" id="countdown-box">
                        <i class="bi bi-stopwatch"></i> <span id="timer">--:--</span>
                    </div>
                </div>

                {{-- Detail Transaksi --}}
                <p class="text-muted text-uppercase fw-bold small mb-1">Total Tagihan</p>
                <div class="total-amount mb-4">
                    Rp {{ number_format($reserve->total_harga, 0, ',', '.') }}
                </div>

                <div class="d-flex justify-content-between px-4 mb-4 py-3 bg-light rounded-4">
                    <span class="text-muted fw-bold">Kode Booking</span>
                    <span class="fw-bold text-dark">#{{ $reserve->id }}</span>
                </div>

                {{-- QR Code Section --}}
                <div class="mb-4">
                    <p class="fw-bold mb-3 text-dark">Scan QRIS Dana:</p>
                    <div class="qr-container">
                        {{-- Ganti asset dengan lokasi gambar QR Anda --}}
                        <img src="{{ asset('images/qr.jpeg') }}" alt="QR Code" class="img-fluid" style="max-width: 200px;">
                    </div>
                </div>

                {{-- Status Indikator --}}
                <div class="alert alert-warning border-0 rounded-4 d-flex align-items-center justify-content-center gap-3 mb-4">
                    <span class="pulse-ring"></span>
                    <div class="text-start">
                        <strong class="d-block text-dark">Menunggu Konfirmasi Admin</strong>
                        <small class="text-muted">Jangan tutup halaman ini...</small>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <a href="https://wa.me/+62 812-3141-4826?text=Halo%20Admin,%20saya%20sudah%20bayar%20booking%20kode%20%23{{ $reserve->id }}" target="_blank" class="btn btn-success rounded-pill fw-bold py-2">
                        <i class="bi bi-whatsapp me-2"></i> Konfirmasi ke Admin
                    </a>
                    <a href="{{ route('user.history') }}" class="btn btn-outline-dark rounded-pill fw-bold py-2">
                        Cek Riwayat Booking
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // === 1. LOGIKA TIMER SINKRON SERVER ===
    // Mengambil sisa waktu dari Controller (dalam detik)
    let timeLimit = {{ $sisaWaktu }}; 

    function updateTimer() {
        if (timeLimit <= 0) {
            // WAKTU HABIS
            document.getElementById('timer').innerText = "WAKTU HABIS";
            document.getElementById('countdown-box').style.backgroundColor = '#ef4444';
            document.getElementById('countdown-box').style.color = 'white';
            
            // Redirect otomatis ke history setelah 1 detik
            setTimeout(() => {
                Swal.fire({
                    icon: 'error',
                    title: 'Waktu Habis!',
                    text: 'Booking otomatis dibatalkan.',
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = "{{ route('user.history') }}";
                });
            }, 1000);
            return; // Stop function
        }

        const minutes = Math.floor(timeLimit / 60);
        let seconds = timeLimit % 60;
        
        seconds = seconds < 10 ? '0' + seconds : seconds;
        document.getElementById('timer').innerText = `0${minutes}:${seconds}`;
        
        timeLimit--; // Kurangi 1 detik
    }

    // Jalankan timer setiap 1 detik
    const timerInterval = setInterval(updateTimer, 1000);
    // Jalankan sekali saat load agar tidak delay 1 detik
    updateTimer();


    // === 2. LOGIKA AUTO-REDIRECT SUKSES ===
    const checkStatusInterval = setInterval(function() {
        // Panggil route check status yang sudah dibuat di controller
        fetch('/check-booking-status/{{ $reserve->id }}') 
            .then(response => response.json())
            .then(data => {
                // KONDISI 1: SUKSES / CONFIRMED
                if (data.status === 'confirmed') {
                    clearInterval(checkStatusInterval);
                    clearInterval(timerInterval);
                    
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
                // KONDISI 2: DIBATALKAN / CANCELED (Misal dibatalin admin manual)
                else if (data.status === 'canceled') {
                    window.location.href = "{{ route('user.history') }}";
                }
            });
    }, 3000); // Cek setiap 3 detik
</script>
@endpush