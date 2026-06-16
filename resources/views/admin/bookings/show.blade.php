@extends('layouts.admin')

@section('title', 'Detail Booking - Admin Rental PS')

@section('content')
<style>
    body {
        background: #f8fafc;
    }

    .admin-detail-wrapper {
        max-width: 1100px;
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
        top: -50px;
        right: -50px;
        width: 150px;
        height: 150px;
        background: rgba(255,255,255,0.12);
        border-radius: 50%;
    }

    .detail-card {
        border: 0;
        border-radius: 22px;
        box-shadow: 0 10px 35px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    .detail-card .card-header {
        background: white;
        border-bottom: 1px solid #e5e7eb;
        padding: 20px 24px;
    }

    .detail-card .card-body {
        padding: 24px;
    }

    .info-box {
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        padding: 16px 18px;
        margin-bottom: 12px;
    }

    .info-label {
        font-size: 13px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 4px;
    }

    .info-value {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        word-break: break-word;
    }

    .badge-status {
        display: inline-block;
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 800;
        text-transform: capitalize;
    }

    .badge-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .badge-confirmed {
        background: #dcfce7;
        color: #166534;
    }

    .badge-finished {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .badge-canceled {
        background: #fee2e2;
        color: #991b1b;
    }

    .badge-no-show {
        background: #e5e7eb;
        color: #374151;
    }

    .payment-waiting {
        background: #fef3c7;
        color: #92400e;
    }

    .payment-uploaded {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .payment-approved {
        background: #dcfce7;
        color: #166534;
    }

    .payment-rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    .payment-expired {
        background: #e5e7eb;
        color: #374151;
    }

    .proof-image {
        width: 100%;
        max-height: 520px;
        object-fit: contain;
        border-radius: 18px;
        border: 1px solid #e5e7eb;
        background: #ffffff;
        padding: 8px;
    }

    .proof-file-box {
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 14px;
        margin-top: 12px;
    }

    .action-panel {
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 20px;
        padding: 18px;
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
    $payment = $reserve->payment;
    $bookingStatus = $reserve->status ?? 'pending';
    $paymentStatus = $payment->status ?? 'waiting';

    $bookingBadgeClass = match ($bookingStatus) {
        'pending' => 'badge-pending',
        'confirmed' => 'badge-confirmed',
        'finished' => 'badge-finished',
        'canceled' => 'badge-canceled',
        'no-show' => 'badge-no-show',
        default => 'badge-pending',
    };

    $paymentBadgeClass = match ($paymentStatus) {
        'waiting' => 'payment-waiting',
        'uploaded' => 'payment-uploaded',
        'approved' => 'payment-approved',
        'rejected' => 'payment-rejected',
        'expired' => 'payment-expired',
        default => 'payment-waiting',
    };

    $paymentLabel = match ($paymentStatus) {
        'waiting' => 'Menunggu Pembayaran',
        'uploaded' => 'Bukti Diupload',
        'approved' => 'Pembayaran Disetujui',
        'rejected' => 'Pembayaran Ditolak',
        'expired' => 'Pembayaran Expired',
        default => ucfirst($paymentStatus),
    };
@endphp

<div class="container py-4">
    <div class="admin-detail-wrapper">

        <div class="page-header shadow-sm">
            <div class="position-relative">
                <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                    <div>
                        <h2 class="fw-bold mb-1">
                            Detail Booking #{{ $reserve->id }}
                        </h2>
                        <p class="mb-0 text-white-50">
                            Verifikasi data booking dan pembayaran customer.
                        </p>
                    </div>

                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-light btn-rounded">
                        Kembali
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

        <div class="row g-4">

            {{-- Data Booking --}}
            <div class="col-lg-6">
                <div class="card detail-card h-100">
                    <div class="card-header">
                        <h5 class="fw-bold mb-0">Data Booking</h5>
                    </div>

                    <div class="card-body">
                        <div class="info-box">
                            <div class="info-label">Status Booking</div>
                            <div class="info-value">
                                <span class="badge-status {{ $bookingBadgeClass }}">
                                    {{ str_replace('-', ' ', $bookingStatus) }}
                                </span>
                            </div>
                        </div>

                        <div class="info-box">
                            <div class="info-label">Nama Customer</div>
                            <div class="info-value">{{ $reserve->user->name ?? '-' }}</div>
                        </div>

                        <div class="info-box">
                            <div class="info-label">Email Customer</div>
                            <div class="info-value">{{ $reserve->user->email ?? '-' }}</div>
                        </div>

                        <div class="info-box">
                            <div class="info-label">No. HP / WhatsApp</div>
                            <div class="info-value">{{ $reserve->user->phone ?? '-' }}</div>
                        </div>

                        <div class="info-box">
                            <div class="info-label">Ruangan</div>
                            <div class="info-value">{{ $reserve->room->room_name ?? '-' }}</div>
                        </div>

                        <div class="info-box">
                            <div class="info-label">Tipe Ruangan</div>
                            <div class="info-value">{{ $reserve->room->roomType->type_name ?? '-' }}</div>
                        </div>

                        <div class="info-box">
                            <div class="info-label">Tanggal</div>
                            <div class="info-value">
                                {{ \Carbon\Carbon::parse($reserve->tanggal)->format('d M Y') }}
                            </div>
                        </div>

                        <div class="info-box">
                            <div class="info-label">Jam Main</div>
                            <div class="info-value">
                                {{ substr($reserve->waktu_mulai, 0, 5) }}
                                -
                                {{ substr($reserve->waktu_selesai, 0, 5) }}
                                WIB
                            </div>
                        </div>

                        <div class="info-box">
                            <div class="info-label">Durasi</div>
                            <div class="info-value">{{ $reserve->durasi_jam }} Jam</div>
                        </div>

                        <div class="info-box">
                            <div class="info-label">Total Harga</div>
                            <div class="info-value text-success">
                                Rp {{ number_format($reserve->total_harga, 0, ',', '.') }}
                            </div>
                        </div>

                        <div class="info-box">
                            <div class="info-label">Dibuat Pada</div>
                            <div class="info-value">
                                {{ optional($reserve->created_at)->format('d M Y H:i') ?? '-' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Data Pembayaran --}}
            <div class="col-lg-6">
                <div class="card detail-card h-100">
                    <div class="card-header">
                        <h5 class="fw-bold mb-0">Data Pembayaran</h5>
                    </div>

                    <div class="card-body">
                        @if($payment)
                            <div class="info-box">
                                <div class="info-label">Invoice</div>
                                <div class="info-value">{{ $payment->invoice_number }}</div>
                            </div>

                            <div class="info-box">
                                <div class="info-label">Status Pembayaran</div>
                                <div class="info-value">
                                    <span class="badge-status {{ $paymentBadgeClass }}">
                                        {{ $paymentLabel }}
                                    </span>
                                </div>
                            </div>

                            <div class="info-box">
                                <div class="info-label">Metode</div>
                                <div class="info-value text-uppercase">{{ $payment->method }}</div>
                            </div>

                            <div class="info-box">
                                <div class="info-label">Nominal Pembayaran</div>
                                <div class="info-value text-success">
                                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                </div>
                            </div>

                            <div class="info-box">
                                <div class="info-label">Batas Waktu Pembayaran</div>
                                <div class="info-value">
                                    {{ optional($payment->expired_at)->format('d M Y H:i') ?? '-' }}
                                </div>
                            </div>

                            <div class="info-box">
                                <div class="info-label">Waktu Disetujui</div>
                                <div class="info-value">
                                    {{ optional($payment->paid_at)->format('d M Y H:i') ?? '-' }}
                                </div>
                            </div>

                            @if($payment->admin_note)
                                <div class="alert alert-danger rounded-4 border-0">
                                    <strong>Catatan Admin:</strong><br>
                                    {{ $payment->admin_note }}
                                </div>
                            @endif

                            <div class="mt-4">
                                <h6 class="fw-bold mb-3">Bukti Pembayaran</h6>

                                @if($payment->proof_image)
                                    <a href="{{ route('admin.bookings.proof', $reserve->id) }}" target="_blank">
                                        <img src="{{ route('admin.bookings.proof', $reserve->id) }}"
                                             alt="Bukti Pembayaran"
                                             class="proof-image">
                                    </a>

                                    <div class="proof-file-box">
                                        <div class="small text-muted mb-2">
                                            File:
                                            <strong>{{ basename($payment->proof_image) }}</strong>
                                        </div>

                                        <a href="{{ route('admin.bookings.proof', $reserve->id) }}"
                                           target="_blank"
                                           class="btn btn-sm btn-outline-dark btn-rounded">
                                            Buka Bukti Ukuran Penuh
                                        </a>
                                    </div>
                                @else
                                    <div class="alert alert-warning rounded-4 border-0 mb-0">
                                        User belum upload bukti pembayaran.
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="alert alert-warning rounded-4 border-0 mb-0">
                                Data pembayaran belum tersedia untuk booking ini.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Aksi Admin --}}
            <div class="col-12">
                <div class="card detail-card">
                    <div class="card-header">
                        <h5 class="fw-bold mb-0">Aksi Admin</h5>
                    </div>

                    <div class="card-body">
                        <div class="row g-4">

                            <div class="col-lg-6">
                                <div class="action-panel h-100">
                                    <h6 class="fw-bold mb-3">Verifikasi Pembayaran</h6>

                                    @if($payment && $payment->status === 'uploaded')
                                        <form action="{{ route('admin.bookings.approve-payment', $reserve->id) }}"
                                              method="POST"
                                              class="mb-3">
                                            @csrf

                                            <button type="submit"
                                                    class="btn btn-success btn-rounded w-100"
                                                    onclick="return confirm('Setujui pembayaran dan konfirmasi booking ini?')">
                                                Approve Pembayaran
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.bookings.reject-payment', $reserve->id) }}"
                                              method="POST">
                                            @csrf

                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Alasan Reject</label>

                                                <textarea name="admin_note"
                                                          rows="3"
                                                          class="form-control rounded-4"
                                                          placeholder="Contoh: bukti transfer tidak jelas / nominal tidak sesuai"></textarea>
                                            </div>

                                            <button type="submit"
                                                    class="btn btn-danger btn-rounded w-100"
                                                    onclick="return confirm('Tolak bukti pembayaran ini?')">
                                                Reject Pembayaran
                                            </button>
                                        </form>
                                    @elseif($payment && $payment->status === 'approved')
                                        <div class="alert alert-success rounded-4 border-0 mb-0">
                                            Pembayaran sudah disetujui.
                                        </div>
                                    @elseif($payment && $payment->status === 'rejected')
                                        <div class="alert alert-danger rounded-4 border-0 mb-0">
                                            Pembayaran sudah ditolak. User dapat upload ulang bukti pembayaran.
                                        </div>
                                    @elseif($payment && $payment->status === 'waiting')
                                        <div class="alert alert-warning rounded-4 border-0 mb-0">
                                            User belum upload bukti pembayaran.
                                        </div>
                                    @elseif($payment && $payment->status === 'expired')
                                        <div class="alert alert-secondary rounded-4 border-0 mb-0">
                                            Pembayaran sudah expired.
                                        </div>
                                    @else
                                        <div class="alert alert-warning rounded-4 border-0 mb-0">
                                            Belum ada data pembayaran.
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="action-panel h-100">
                                    <h6 class="fw-bold mb-3">Update Status Booking Manual</h6>

                                    <form action="{{ route('admin.bookings.update-status', $reserve->id) }}"
                                          method="POST"
                                          class="mb-3">
                                        @csrf

                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Pilih Status</label>

                                            <select name="status" class="form-control rounded-4" required>
                                                <option value="pending" {{ $reserve->status === 'pending' ? 'selected' : '' }}>
                                                    Pending
                                                </option>
                                                <option value="confirmed" {{ $reserve->status === 'confirmed' ? 'selected' : '' }}>
                                                    Confirmed
                                                </option>
                                                <option value="finished" {{ $reserve->status === 'finished' ? 'selected' : '' }}>
                                                    Finished
                                                </option>
                                                <option value="canceled" {{ $reserve->status === 'canceled' ? 'selected' : '' }}>
                                                    Canceled
                                                </option>
                                                <option value="no-show" {{ $reserve->status === 'no-show' ? 'selected' : '' }}>
                                                    No Show
                                                </option>
                                            </select>
                                        </div>

                                        <button type="submit"
                                                class="btn btn-purple btn-rounded w-100"
                                                onclick="return confirm('Update status booking ini?')">
                                            Update Status Booking
                                        </button>
                                    </form>

                                    <div class="d-flex gap-2 flex-wrap">
                                        @if($reserve->status === 'pending')
                                            <form action="{{ route('admin.bookings.confirm', $reserve->id) }}"
                                                  method="POST"
                                                  class="flex-fill">
                                                @csrf

                                                <button type="submit"
                                                        class="btn btn-success btn-rounded w-100"
                                                        onclick="return confirm('Konfirmasi booking ini secara manual?')">
                                                    Confirm Manual
                                                </button>
                                            </form>
                                        @endif

                                        @if(!in_array($reserve->status, ['canceled', 'finished']))
                                            <form action="{{ route('admin.bookings.cancel', $reserve->id) }}"
                                                  method="POST"
                                                  class="flex-fill">
                                                @csrf

                                                <button type="submit"
                                                        class="btn btn-warning btn-rounded w-100"
                                                        onclick="return confirm('Batalkan booking ini?')">
                                                    Cancel Booking
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="action-panel border-danger">
                                    <h6 class="fw-bold text-danger mb-2">Zona Berbahaya</h6>

                                    <p class="text-muted mb-3">
                                        Hapus data booking hanya jika benar-benar diperlukan. Data pembayaran ikut terhapus karena relasi cascade.
                                    </p>

                                    <form action="{{ route('admin.bookings.destroy', $reserve->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-outline-danger btn-rounded"
                                                onclick="return confirm('Yakin ingin menghapus booking ini secara permanen?')">
                                            Hapus Booking
                                        </button>
                                    </form>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-dark btn-rounded">
                Kembali ke Data Booking
            </a>
        </div>
    </div>
</div>
@endsection