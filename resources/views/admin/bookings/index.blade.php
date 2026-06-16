@extends('layouts.admin')

@section('title', 'Data Booking - Admin Rental PS')

@section('content')
<style>
    body {
        background: #f8fafc;
    }

    .admin-booking-wrapper {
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

    .filter-card {
        border: 0;
        border-radius: 22px;
        box-shadow: 0 10px 35px rgba(15, 23, 42, 0.08);
        margin-bottom: 22px;
    }

    .booking-card {
        border: 0;
        border-radius: 22px;
        box-shadow: 0 10px 35px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    .booking-card .card-header {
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
        text-transform: capitalize;
        white-space: nowrap;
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

    .proof-thumb {
        width: 52px;
        height: 52px;
        object-fit: cover;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        background: white;
    }

    .empty-state {
        padding: 50px 20px;
        text-align: center;
        color: #64748b;
    }

    .customer-name {
        font-weight: 800;
        color: #0f172a;
    }

    .customer-email {
        color: #64748b;
        font-size: 12px;
    }

    .invoice-text {
        font-weight: 800;
        color: #7e22ce;
        font-size: 13px;
        white-space: nowrap;
    }

    .dropdown-menu {
        border-radius: 16px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 16px 40px rgba(15, 23, 42, 0.12);
    }

    .dropdown-item {
        font-size: 14px;
        padding: 9px 16px;
    }

    .pagination {
        margin-bottom: 0;
    }

    .small-muted {
        color: #64748b;
        font-size: 12px;
    }

    .stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 22px;
    }

    .stat-card-mini {
    background: white;
    border-radius: 18px;
    padding: 18px;
    box-shadow: 0 10px 35px rgba(15, 23, 42, 0.08);
    border: 1px solid #eef2f7;
    }

    .stat-card-mini .stat-label {
    font-size: 11px;
    font-weight: 800;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: .04em;
    margin-bottom: 8px;
    }

    .stat-card-mini .stat-value {
    font-size: 28px;
    font-weight: 900;
    color: #0f172a;
    line-height: 1;
    }

    .stat-card-mini .stat-sub {
    font-size: 12px;
    color: #64748b;
    margin-top: 8px;
    }

    .stat-table-card {
    border: 0;
    border-radius: 22px;
    box-shadow: 0 10px 35px rgba(15, 23, 42, 0.08);
    overflow: hidden;
    margin-bottom: 22px;
    }

    .stat-table-card .card-header {
    background: white;
    border-bottom: 1px solid #e5e7eb;
    padding: 20px 24px;
    }

    .stat-table-card .table td,
    .stat-table-card .table th {
    vertical-align: middle;
    }

    .stat-keterangan {
    color: #64748b;
    font-size: 13px;
    }

    @media (max-width: 992px) {
    .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    }

    @media (max-width: 576px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    }
</style>

@php
    $dataReserves = $reserves ?? $bookings ?? collect();
@endphp

<div class="container py-4">
    <div class="admin-booking-wrapper">

        {{-- Header --}}
        <div class="page-header shadow-sm">
            <div class="position-relative">
                <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                    <div>
                        <h2 class="fw-bold mb-1">
                            Data Booking
                        </h2>
                        <p class="mb-0 text-white-50">
                            Kelola booking, pembayaran, bukti transfer, dan status reservasi customer.
                        </p>
                    </div>

                    <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-rounded">
                        Dashboard
                    </a>
                </div>
            </div>
        </div>

        {{-- Alert --}}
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

                {{-- Statistik Booking --}}
        @php
            $totalBooking = $stats['total_booking'] ?? 0;

            $statRows = [
                [
                    'label' => 'Total Booking',
                    'jumlah' => $stats['total_booking'] ?? 0,
                    'nominal' => null,
                    'persen' => $totalBooking > 0 ? '100%' : '0%',
                    'keterangan' => 'Semua data booking yang masuk ke sistem.'
                ],
                [
                    'label' => 'Pending',
                    'jumlah' => $stats['pending'] ?? 0,
                    'nominal' => null,
                    'persen' => $totalBooking > 0 ? round((($stats['pending'] ?? 0) / $totalBooking) * 100, 1) . '%' : '0%',
                    'keterangan' => 'Booking yang masih menunggu pembayaran atau verifikasi.'
                ],
                [
                    'label' => 'Confirmed',
                    'jumlah' => $stats['confirmed'] ?? 0,
                    'nominal' => null,
                    'persen' => $totalBooking > 0 ? round((($stats['confirmed'] ?? 0) / $totalBooking) * 100, 1) . '%' : '0%',
                    'keterangan' => 'Booking yang sudah dikonfirmasi admin.'
                ],
                [
                    'label' => 'Finished',
                    'jumlah' => $stats['finished'] ?? 0,
                    'nominal' => null,
                    'persen' => $totalBooking > 0 ? round((($stats['finished'] ?? 0) / $totalBooking) * 100, 1) . '%' : '0%',
                    'keterangan' => 'Booking yang sudah selesai digunakan customer.'
                ],
                [
                    'label' => 'Canceled',
                    'jumlah' => $stats['canceled'] ?? 0,
                    'nominal' => null,
                    'persen' => $totalBooking > 0 ? round((($stats['canceled'] ?? 0) / $totalBooking) * 100, 1) . '%' : '0%',
                    'keterangan' => 'Booking yang dibatalkan user, admin, atau sistem.'
                ],
                [
                    'label' => 'No Show',
                    'jumlah' => $stats['no_show'] ?? 0,
                    'nominal' => null,
                    'persen' => $totalBooking > 0 ? round((($stats['no_show'] ?? 0) / $totalBooking) * 100, 1) . '%' : '0%',
                    'keterangan' => 'Customer tidak datang sesuai jadwal.'
                ],
                [
                    'label' => 'Bukti Masuk',
                    'jumlah' => $stats['payment_uploaded'] ?? 0,
                    'nominal' => $stats['nominal_bukti_masuk'] ?? 0,
                    'persen' => $totalBooking > 0 ? round((($stats['payment_uploaded'] ?? 0) / $totalBooking) * 100, 1) . '%' : '0%',
                    'keterangan' => 'Customer sudah upload bukti pembayaran dan menunggu approve.'
                ],
                [
                    'label' => 'Payment Approved',
                    'jumlah' => $stats['payment_approved'] ?? 0,
                    'nominal' => $stats['nominal_payment_approved'] ?? 0,
                    'persen' => $totalBooking > 0 ? round((($stats['payment_approved'] ?? 0) / $totalBooking) * 100, 1) . '%' : '0%',
                    'keterangan' => 'Pembayaran yang sudah disetujui admin.'
                ],
                [
                    'label' => 'Payment Waiting',
                    'jumlah' => $stats['payment_waiting'] ?? 0,
                    'nominal' => null,
                    'persen' => $totalBooking > 0 ? round((($stats['payment_waiting'] ?? 0) / $totalBooking) * 100, 1) . '%' : '0%',
                    'keterangan' => 'Pembayaran masih menunggu upload bukti.'
                ],
                [
                    'label' => 'Payment Rejected',
                    'jumlah' => $stats['payment_rejected'] ?? 0,
                    'nominal' => null,
                    'persen' => $totalBooking > 0 ? round((($stats['payment_rejected'] ?? 0) / $totalBooking) * 100, 1) . '%' : '0%',
                    'keterangan' => 'Bukti pembayaran ditolak admin.'
                ],
                [
                    'label' => 'Payment Expired',
                    'jumlah' => $stats['payment_expired'] ?? 0,
                    'nominal' => null,
                    'persen' => $totalBooking > 0 ? round((($stats['payment_expired'] ?? 0) / $totalBooking) * 100, 1) . '%' : '0%',
                    'keterangan' => 'Pembayaran melewati batas waktu.'
                ],
                [
                    'label' => 'Total Tagihan',
                    'jumlah' => '-',
                    'nominal' => $stats['total_tagihan'] ?? 0,
                    'persen' => '-',
                    'keterangan' => 'Total nilai semua booking, termasuk yang belum berhasil.'
                ],
                [
                    'label' => 'Omzet Berhasil',
                    'jumlah' => '-',
                    'nominal' => $stats['omzet_berhasil'] ?? 0,
                    'persen' => '-',
                    'keterangan' => 'Total omzet dari booking confirmed dan finished.'
                ],
            ];
        @endphp

        <div class="stats-grid">
            <div class="stat-card-mini">
                <div class="stat-label">Total Booking</div>
                <div class="stat-value">{{ $stats['total_booking'] ?? 0 }}</div>
                <div class="stat-sub">Semua reservasi</div>
            </div>

            <div class="stat-card-mini">
                <div class="stat-label">Pending</div>
                <div class="stat-value text-warning">{{ $stats['pending'] ?? 0 }}</div>
                <div class="stat-sub">Menunggu proses</div>
            </div>

            <div class="stat-card-mini">
                <div class="stat-label">Confirmed</div>
                <div class="stat-value text-success">{{ $stats['confirmed'] ?? 0 }}</div>
                <div class="stat-sub">Sudah dikonfirmasi</div>
            </div>

            <div class="stat-card-mini">
                <div class="stat-label">Bukti Masuk</div>
                <div class="stat-value text-primary">{{ $stats['payment_uploaded'] ?? 0 }}</div>
                <div class="stat-sub">Menunggu approve</div>
            </div>
        </div>

        {{-- Filter --}}
        <div class="card filter-card">
            <div class="card-body p-4">
                <form action="{{ route('admin.bookings.index') }}" method="GET">
                    <div class="row g-3 align-items-end">
                        <div class="col-lg-5">
                            <label class="form-label fw-bold">
                                Cari Booking
                            </label>
                            <input type="text"
                                   name="search"
                                   value="{{ request('search') }}"
                                   class="form-control rounded-4"
                                   placeholder="Cari nama, email, room, tipe room, tanggal, atau status...">
                        </div>

                        <div class="col-lg-3">
                            <label class="form-label fw-bold">
                                Status Booking
                            </label>
                            <select name="status" class="form-control rounded-4">
                                <option value="">Semua Status</option>
                                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>
                                <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>
                                    Confirmed
                                </option>
                                <option value="finished" {{ request('status') === 'finished' ? 'selected' : '' }}>
                                    Finished
                                </option>
                                <option value="canceled" {{ request('status') === 'canceled' ? 'selected' : '' }}>
                                    Canceled
                                </option>
                                <option value="no-show" {{ request('status') === 'no-show' ? 'selected' : '' }}>
                                    No Show
                                </option>
                            </select>
                        </div>

                        <div class="col-lg-4">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-purple btn-rounded flex-fill">
                                    Cari / Filter
                                </button>

                                <a href="{{ route('admin.bookings.index') }}"
                                   class="btn btn-outline-dark btn-rounded">
                                    Reset
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Table --}}
        <div class="card booking-card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
                    <div>
                        <h5 class="fw-bold mb-0">
                            List Booking
                        </h5>
                        <small class="text-muted">
                            Total data mengikuti hasil filter yang aktif.
                        </small>
                    </div>

                    @if(method_exists($dataReserves, 'total'))
                        <span class="badge bg-dark rounded-pill px-3 py-2">
                            {{ $dataReserves->total() }} Data
                        </span>
                    @endif
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 70px;">ID</th>
                                <th>Invoice</th>
                                <th>Customer</th>
                                <th>Room</th>
                                <th>Jadwal</th>
                                <th>Total</th>
                                <th>Status Booking</th>
                                <th>Status Payment</th>
                                <th>Bukti</th>
                                <th style="width: 180px;">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($dataReserves as $reserve)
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
                                        'waiting' => 'Waiting',
                                        'uploaded' => 'Uploaded',
                                        'approved' => 'Approved',
                                        'rejected' => 'Rejected',
                                        'expired' => 'Expired',
                                        default => ucfirst($paymentStatus),
                                    };
                                @endphp

                                <tr>
                                    <td>
                                        <strong>#{{ $reserve->id }}</strong>
                                    </td>

                                    <td>
                                        @if($payment)
                                            <div class="invoice-text">
                                                {{ $payment->invoice_number }}
                                            </div>
                                            <div class="small-muted text-uppercase">
                                                {{ $payment->method }}
                                            </div>
                                        @else
                                            <span class="text-muted">Belum ada</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="customer-name">
                                            {{ $reserve->user->name ?? '-' }}
                                        </div>
                                        <div class="customer-email">
                                            {{ $reserve->user->email ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        <strong>{{ $reserve->room->room_name ?? '-' }}</strong>
                                        <div class="small-muted">
                                            {{ $reserve->room->roomType->type_name ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        <strong>
                                            {{ \Carbon\Carbon::parse($reserve->tanggal)->format('d M Y') }}
                                        </strong>
                                        <div class="small-muted">
                                            {{ substr($reserve->waktu_mulai, 0, 5) }}
                                            -
                                            {{ substr($reserve->waktu_selesai, 0, 5) }}
                                            WIB
                                        </div>
                                    </td>

                                    <td>
                                        <strong class="text-success">
                                            Rp {{ number_format($reserve->total_harga, 0, ',', '.') }}
                                        </strong>
                                        <div class="small-muted">
                                            {{ $reserve->durasi_jam }} Jam
                                        </div>
                                    </td>

                                    <td>
                                        <span class="badge-status {{ $bookingBadgeClass }}">
                                            {{ str_replace('-', ' ', $bookingStatus) }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="badge-status {{ $paymentBadgeClass }}">
                                            {{ $paymentLabel }}
                                        </span>
                                    </td>

                                    <td>
                                        @if($payment && $payment->proof_image)
                                            <a href="{{ asset('storage/' . $payment->proof_image) }}"
                                               target="_blank">
                                                <img src="{{ asset('storage/' . $payment->proof_image) }}"
                                                     alt="Bukti Pembayaran"
                                                     class="proof-thumb">
                                            </a>
                                        @else
                                            <span class="text-muted small">
                                                Belum upload
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="d-flex gap-2 flex-wrap">
                                            <a href="{{ route('admin.bookings.show', $reserve->id) }}"
                                               class="btn btn-sm btn-purple btn-rounded">
                                                Detail
                                            </a>

                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-outline-dark btn-rounded dropdown-toggle"
                                                        type="button"
                                                        data-bs-toggle="dropdown"
                                                        aria-expanded="false">
                                                    Aksi
                                                </button>

                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    @if($payment && $payment->status === 'uploaded')
                                                        <li>
                                                            <form action="{{ route('admin.bookings.approve-payment', $reserve->id) }}"
                                                                  method="POST"
                                                                  onsubmit="return confirm('Approve pembayaran ini?')">
                                                                @csrf
                                                                <button type="submit" class="dropdown-item text-success fw-bold">
                                                                    Approve Payment
                                                                </button>
                                                            </form>
                                                        </li>

                                                        <li>
                                                            <a class="dropdown-item text-danger fw-bold"
                                                               href="{{ route('admin.bookings.show', $reserve->id) }}">
                                                                Reject Payment
                                                            </a>
                                                        </li>

                                                        <li><hr class="dropdown-divider"></li>
                                                    @endif

                                                    @if($reserve->status === 'pending')
                                                        <li>
                                                            <form action="{{ route('admin.bookings.confirm', $reserve->id) }}"
                                                                  method="POST"
                                                                  onsubmit="return confirm('Konfirmasi booking ini secara manual?')">
                                                                @csrf
                                                                <button type="submit" class="dropdown-item">
                                                                    Confirm Manual
                                                                </button>
                                                            </form>
                                                        </li>
                                                    @endif

                                                    @if(!in_array($reserve->status, ['canceled', 'finished']))
                                                        <li>
                                                            <form action="{{ route('admin.bookings.cancel', $reserve->id) }}"
                                                                  method="POST"
                                                                  onsubmit="return confirm('Batalkan booking ini?')">
                                                                @csrf
                                                                <button type="submit" class="dropdown-item text-warning fw-bold">
                                                                    Cancel Booking
                                                                </button>
                                                            </form>
                                                        </li>
                                                    @endif

                                                    <li>
                                                        <a href="{{ route('admin.bookings.show', $reserve->id) }}"
                                                           class="dropdown-item">
                                                            Lihat Detail
                                                        </a>
                                                    </li>

                                                    <li><hr class="dropdown-divider"></li>

                                                    <li>
                                                        <form action="{{ route('admin.bookings.destroy', $reserve->id) }}"
                                                              method="POST"
                                                              onsubmit="return confirm('Yakin ingin menghapus booking ini?')">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit" class="dropdown-item text-danger fw-bold">
                                                                Hapus Booking
                                                            </button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10">
                                        <div class="empty-state">
                                            <h5 class="fw-bold mb-1">
                                                Belum ada data booking
                                            </h5>
                                            <p class="mb-0">
                                                Data booking akan muncul setelah user melakukan reservasi.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if(method_exists($dataReserves, 'links'))
                <div class="card-footer bg-white border-0 p-4">
                    <div class="d-flex justify-content-end">
                        {{ $dataReserves->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection