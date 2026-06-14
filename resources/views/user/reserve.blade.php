@extends('layouts.app')

@section('title', 'Booking - Rental PS')

@section('content')
<style>
    /* Custom CSS untuk Booking Page */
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
    .booking-header {
        background: linear-gradient(135deg, var(--c-dark) 0%, var(--c-purple) 100%);
        border-radius: 30px;
        position: relative;
        overflow: hidden;
    }

    /* Form Container */
    .form-card {
        border: none;
        border-radius: 20px;
        background: white;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
    }

    /* Form Elements */
    .form-label {
        font-weight: 600;
        color: var(--c-dark);
        margin-bottom: 0.5rem;
    }
    
    .form-control, .form-select {
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        padding: 0.75rem 1rem;
        font-size: 1rem;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: var(--c-purple-light);
        box-shadow: 0 0 0 4px rgba(126, 34, 206, 0.1);
    }

    /* Total Harga Box */
    .total-price-box {
        background-color: var(--c-purple-bg);
        border-radius: 16px;
        padding: 1.5rem;
        color: var(--c-purple);
        border: 1px solid rgba(126, 34, 206, 0.1);
    }

    /* Button Styles */
    .btn-booking {
        background-color: var(--c-purple);
        border-color: var(--c-purple);
        color: white;
        border-radius: 50px;
        font-weight: 700;
        padding: 12px 30px;
        transition: all 0.3s;
    }
    .btn-booking:hover {
        background-color: #6b21a8;
        border-color: #6b21a8;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(126, 34, 206, 0.3);
    }
    
    .btn-back {
        border-radius: 50px;
        font-weight: 600;
        padding: 12px 30px;
        border: 1px solid #cbd5e1;
        color: #64748b;
        background: white;
    }
    .btn-back:hover {
        background-color: #f1f5f9;
        color: var(--c-dark);
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            {{-- Header Section --}}
            <div class="card border-0 shadow-lg booking-header text-white p-5 mb-4 text-center">
                {{-- Dekorasi Background --}}
                <div style="position: absolute; top: -50px; left: -50px; width: 200px; height: 200px; background: rgba(255,255,255,0.05); border-radius: 50%;"></div>
                <div style="position: absolute; bottom: -30px; right: -30px; width: 150px; height: 150px; background: rgba(168, 85, 247, 0.2); border-radius: 50%;"></div>
                
                <div class="position-relative z-2">
                    <div class="bg-white bg-opacity-10 d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-calendar-plus" style="font-size: 2.5rem;"></i>
                    </div>
                    <h2 class="fw-bold mb-2">Booking PlayStation</h2>
                    <p class="mb-0 text-white-50">Lengkapi form di bawah untuk memulai sesi gaming seru Anda.</p>
                </div>
            </div>

            {{-- Info Alert --}}
            <div class="alert border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center" style="background-color: #dcfce7; color: #166534;">
                <div class="bg-white bg-opacity-50 rounded-circle p-2 me-3">
                    <i class="bi bi-qr-code fs-4"></i>
                </div>
                <div>
                    <strong>Info Digital:</strong> QR Code bukti booking akan otomatis terbit setelah proses ini berhasil.
                </div>
            </div>

            {{-- Booking Form Card --}}
            <div class="card form-card p-4 p-md-5">
                <form action="{{ route('user.reserve.store') }}" method="POST">
                    @csrf

                    {{-- Pilihan Tipe Room --}}
                    <div class="mb-4">
                        <label for="type_id" class="form-label">
                            <i class="bi bi-collection me-2 text-purple-600"></i>Pilih Tipe Room
                        </label>
                        <select class="form-select form-select-lg" id="type_id" required>
                            <option value="">-- Pilih Tipe Room --</option>
                            @foreach($roomTypes as $type)
                                <option value="{{ $type->id }}" data-price="{{ $type->price_per_hour }}">
                                    {{ $type->type_name }} - Rp {{ number_format($type->price_per_hour, 0, ',', '.') }}/jam
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Pilihan Room Spesifik --}}
                    <div class="mb-4">
                        <label for="room_id" class="form-label">
                            <i class="bi bi-door-open me-2 text-purple-600"></i>Pilih Unit Ruangan
                        </label>
                        <select class="form-select form-select-lg" id="room_id" name="room_id" required disabled>
                            <option value="">-- Pilih tipe room terlebih dahulu --</option>
                        </select>
                        <div class="form-text text-muted mt-2">
                            <i class="bi bi-info-circle me-1"></i> Hanya unit yang tersedia yang akan muncul.
                        </div>
                    </div>

                    <div class="row g-4 mb-4">
                        {{-- Tanggal --}}
                        <div class="col-md-6">
                            <label for="tanggal" class="form-label">
                                <i class="bi bi-calendar-event me-2 text-purple-600"></i>Tanggal Main
                            </label>
                            <input type="date" class="form-control form-control-lg" id="tanggal" name="tanggal"
                                min="{{ date('Y-m-d') }}" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                        </div>

                        {{-- Waktu Mulai --}}
                        <div class="col-md-6">
                            <label for="waktu_mulai" class="form-label">
                                <i class="bi bi-clock me-2 text-purple-600"></i>Jam Mulai
                            </label>
                            <input type="time" class="form-control form-control-lg" id="waktu_mulai" name="waktu_mulai"
                                value="{{ old('waktu_mulai', '10:00') }}" required>
                        </div>
                    </div>

                    {{-- Durasi --}}
                    <div class="mb-5">
                        <label for="durasi_jam" class="form-label">
                            <i class="bi bi-hourglass-split me-2 text-purple-600"></i>Durasi (Jam)
                        </label>
                        <div class="input-group input-group-lg">
                            <button class="btn btn-outline-secondary" type="button" onclick="adjustDuration(-1)">-</button>
                            <input type="number" class="form-control text-center" id="durasi_jam" name="durasi_jam"
                                min="1" max="12" value="{{ old('durasi_jam', 2) }}" required>
                            <button class="btn btn-outline-secondary" type="button" onclick="adjustDuration(1)">+</button>
                        </div>
                        <div class="form-text text-muted mt-2">Minimal 1 jam, maksimal 12 jam sewa.</div>
                    </div>

                    {{-- Total Harga Section --}}
                    <div class="total-price-box mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="d-block text-uppercase fw-bold small text-muted mb-1" style="letter-spacing: 1px;">Estimasi Biaya</span>
                                <h5 class="mb-0 fw-bold" style="color: var(--c-dark);">Total Pembayaran</h5>
                            </div>
                            <div class="text-end">
                                <span class="display-6 fw-bold" id="totalHarga">Rp 0</span>
                            </div>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="d-grid gap-3">
                        <button type="submit" class="btn btn-booking btn-lg shadow-lg">
                            <i class="bi bi-check-circle-fill me-2"></i>Konfirmasi Booking
                        </button>
                        <a href="{{ route('home') }}" class="btn btn-back btn-lg text-center text-decoration-none">
                            Batal & Kembali
                        </a>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Fungsi Helper untuk tombol plus minus durasi
    function adjustDuration(val) {
        const input = document.getElementById('durasi_jam');
        let currentVal = parseInt(input.value) || 0;
        let newVal = currentVal + val;
        
        if(newVal >= 1 && newVal <= 12) {
            input.value = newVal;
            // Trigger event input manual agar total harga terupdate
            input.dispatchEvent(new Event('input')); 
        }
    }

    $(document).ready(function () {
        let pricePerHour = 0;

        // Load rooms when type is selected
        $('#type_id').change(function () {
            const typeId = $(this).val();
            pricePerHour = $(this).find(':selected').data('price') || 0;

            if (typeId) {
                $('#room_id').prop('disabled', true).html('<option value="">Memuat data ruangan...</option>');

                $.ajax({
                    url: `/reserve/rooms/${typeId}`,
                    method: 'GET',
                    success: function (rooms) {
                        let options = '<option value="">-- Pilih Ruangan Tersedia --</option>';

                        if(rooms.length > 0) {
                            rooms.forEach(room => {
                                if (room.status === 'available') {
                                    options += `<option value="${room.id}">${room.room_name}</option>`;
                                }
                            });
                        } else {
                            options = '<option value="">Tidak ada ruangan tersedia untuk tipe ini</option>';
                        }

                        $('#room_id').html(options).prop('disabled', false);
                        calculateTotal();
                    },
                    error: function (xhr) {
                        console.error('Error:', xhr);
                        $('#room_id').html('<option value="">-- Gagal memuat ruangan --</option>').prop('disabled', true);
                    }
                });
            } else {
                $('#room_id').html('<option value="">-- Pilih tipe room terlebih dahulu --</option>').prop('disabled', true);
                pricePerHour = 0;
                calculateTotal();
            }
        });

        // Calculate total price
        function calculateTotal() {
            const durasi = parseInt($('#durasi_jam').val()) || 0;
            const total = pricePerHour * durasi;
            $('#totalHarga').text('Rp ' + total.toLocaleString('id-ID'));
        }

        // Update total when duration changes
        $('#durasi_jam').on('input', calculateTotal);

        // Initial calculation
        calculateTotal();
    });
</script>
@endpush