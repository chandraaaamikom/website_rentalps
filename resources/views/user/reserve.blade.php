@extends('layouts.app')

@section('title', 'Booking - Rental PS')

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

    .user-page-wrapper {
        max-width: 1150px;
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

    .page-hero::after {
        content: "";
        position: absolute;
        bottom: -80px;
        left: 12%;
        width: 180px;
        height: 180px;
        background: rgba(126, 34, 206, 0.35);
        border-radius: 50%;
        filter: blur(55px);
    }

    .hero-icon {
        width: 82px;
        height: 82px;
        border-radius: 24px;
        background: rgba(255,255,255,0.10);
        border: 1px solid rgba(255,255,255,0.14);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        margin-bottom: 18px;
        backdrop-filter: blur(14px);
    }

    .content-card {
        border: 0;
        border-radius: 28px;
        background: white;
        box-shadow: 0 16px 48px rgba(15, 23, 42, 0.09);
        overflow: hidden;
    }

    .content-card-header {
        padding: 24px 28px;
        border-bottom: 1px solid #eef2f7;
        background: white;
    }

    .content-card-body {
        padding: 28px;
    }

    .section-title {
        font-weight: 900;
        color: #0f172a;
        margin-bottom: 0;
    }

    .form-label {
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 0.65rem;
        font-size: 0.94rem;
    }

    .form-label i {
        color: var(--c-purple);
    }

    .form-control,
    .form-select {
        border-radius: 16px;
        border: 1px solid var(--c-border);
        padding: 0.8rem 1rem;
        font-size: 1rem;
        color: #0f172a;
        transition: all 0.2s ease;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--c-purple-light);
        box-shadow: 0 0 0 0.2rem rgba(168, 85, 247, 0.16);
    }

    .form-text {
        font-size: 0.82rem;
    }

    .info-alert-modern {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
        border-radius: 22px;
        padding: 18px;
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.05);
    }

    .info-alert-icon {
        width: 46px;
        height: 46px;
        border-radius: 16px;
        background: rgba(255,255,255,0.65);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .package-info-box {
        background: #f8fafc;
        border: 1px solid #eef2f7;
        border-radius: 18px;
        padding: 16px 18px;
        color: #475569;
        font-size: 14px;
        display: none;
    }

    .availability-box {
        border-radius: 18px;
        padding: 16px 18px;
        font-weight: 700;
        display: none;
    }

    .availability-success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .availability-danger {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .availability-warning {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }

    .total-price-box {
        background:
            radial-gradient(circle at 90% 20%, rgba(168,85,247,0.20), transparent 35%),
            linear-gradient(135deg, #f3e8ff 0%, #ffffff 100%);
        border-radius: 24px;
        padding: 24px;
        color: var(--c-purple);
        border: 1px solid rgba(126, 34, 206, 0.12);
    }

    .btn-pill {
        border-radius: 999px;
        font-weight: 800;
        padding: 13px 28px;
        transition: all 0.25s ease;
    }

    .btn-purple {
        background: linear-gradient(135deg, var(--c-purple), var(--c-purple-light));
        color: white;
        border: none;
        box-shadow: 0 14px 30px rgba(126, 34, 206, 0.32);
    }

    .btn-purple:hover {
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 18px 38px rgba(126, 34, 206, 0.45);
    }

    .btn-back {
        background: white;
        border: 1px solid #e5e7eb;
        color: #475569;
    }

    .btn-back:hover {
        background: #f8fafc;
        color: #0f172a;
        transform: translateY(-2px);
    }

    .duration-btn {
        border-radius: 16px;
        font-weight: 900;
        min-width: 52px;
    }

    @media (max-width: 768px) {
        .page-hero {
            padding: 30px;
            border-radius: 26px;
        }

        .content-card-body {
            padding: 22px;
        }
    }
</style>

<div class="container py-5">
    <div class="user-page-wrapper">

        {{-- Header Section --}}
        <div class="page-hero mb-4 text-center">
            <div class="position-relative z-2">
                <div class="hero-icon">
                    <i class="bi bi-calendar-plus"></i>
                </div>
                <h2 class="fw-bold mb-2">Booking PlayStation</h2>
                <p class="mb-0 text-white-50">
                    Pilih room, paket, jadwal, lalu lanjutkan ke pembayaran.
                </p>
            </div>
        </div>

        {{-- Flash Message --}}
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Info Alert --}}
        <div class="info-alert-modern mb-4 d-flex align-items-center">
            <div class="info-alert-icon me-3">
                <i class="bi bi-qr-code fs-4"></i>
            </div>
            <div>
                <strong>Info Digital:</strong> Setelah booking berhasil, kamu akan diarahkan ke halaman pembayaran dan upload bukti transfer.
            </div>
        </div>

        {{-- Booking Form Card --}}
        <div class="content-card">
            <div class="content-card-header">
                <h5 class="section-title">
                    <i class="bi bi-controller me-2" style="color: var(--c-purple);"></i>
                    Form Booking
                </h5>
            </div>

            <div class="content-card-body">
                <form action="{{ route('user.reserve.store') }}" method="POST" id="bookingForm">
                    @csrf

                    {{-- Pilihan Tipe Room --}}
                    <div class="mb-4">
                        <label for="type_id" class="form-label">
                            <i class="bi bi-collection me-2"></i>Pilih Tipe Room
                        </label>

                        <select class="form-select form-select-lg" id="type_id" required>
                            <option value="">-- Pilih Tipe Room --</option>

                            @foreach($roomTypes as $type)
                                <option value="{{ $type->id }}"
                                        data-price="{{ $type->price_per_hour }}">
                                    {{ $type->type_name }} - Rp {{ number_format($type->price_per_hour, 0, ',', '.') }}/jam
                                </option>
                            @endforeach
                        </select>

                        <div class="form-text text-muted mt-2">
                            Pilih tipe room untuk menampilkan unit ruangan dan paket yang tersedia.
                        </div>
                    </div>

                    {{-- Pilihan Room Spesifik --}}
                    <div class="mb-4">
                        <label for="room_id" class="form-label">
                            <i class="bi bi-door-open me-2"></i>Pilih Unit Ruangan
                        </label>

                        <select class="form-select form-select-lg" id="room_id" name="room_id" required disabled>
                            <option value="">-- Pilih tipe room terlebih dahulu --</option>
                        </select>

                        <div class="form-text text-muted mt-2">
                            Hanya unit dengan status available yang akan muncul.
                        </div>

                        @error('room_id')
                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Pilihan Paket --}}
                    <div class="mb-4">
                        <label for="package_id" class="form-label">
                            <i class="bi bi-tags me-2"></i>Pilih Paket Harga
                        </label>

                        <select class="form-select form-select-lg" id="package_id" name="package_id" disabled>
                            <option value="">-- Pilih tipe room terlebih dahulu --</option>
                        </select>

                        <div class="form-text text-muted mt-2">
                            Jika memilih paket, durasi dan total harga otomatis mengikuti paket.
                        </div>

                        <div class="package-info-box mt-3" id="packageInfoBox">
                            <strong id="packageInfoTitle">Paket dipilih</strong>
                            <div id="packageInfoDetail" class="mt-1"></div>
                        </div>

                        @error('package_id')
                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="row g-4 mb-4">
                        {{-- Tanggal --}}
                        <div class="col-md-6">
                            <label for="tanggal" class="form-label">
                                <i class="bi bi-calendar-event me-2"></i>Tanggal Main
                            </label>

                            <input type="date"
                                   class="form-control form-control-lg"
                                   id="tanggal"
                                   name="tanggal"
                                   min="{{ date('Y-m-d') }}"
                                   value="{{ old('tanggal', date('Y-m-d')) }}"
                                   required>

                            @error('tanggal')
                                <small class="text-danger d-block mt-1">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Waktu Mulai --}}
                        <div class="col-md-6">
                            <label for="waktu_mulai" class="form-label">
                                <i class="bi bi-clock me-2"></i>Jam Mulai
                            </label>

                            <input type="time"
                                   class="form-control form-control-lg"
                                   id="waktu_mulai"
                                   name="waktu_mulai"
                                   value="{{ old('waktu_mulai', '10:00') }}"
                                   required>

                            @error('waktu_mulai')
                                <small class="text-danger d-block mt-1">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    {{-- Durasi --}}
                    <div class="mb-4">
                        <label for="durasi_jam" class="form-label">
                            <i class="bi bi-hourglass-split me-2"></i>Durasi (Jam)
                        </label>

                        <div class="input-group input-group-lg">
                            <button class="btn btn-outline-secondary duration-btn"
                                    type="button"
                                    id="btnMinus"
                                    onclick="adjustDuration(-1)">
                                -
                            </button>

                            <input type="number"
                                   class="form-control text-center"
                                   id="durasi_jam"
                                   name="durasi_jam"
                                   min="1"
                                   max="12"
                                   value="{{ old('durasi_jam', 2) }}"
                                   required>

                            <button class="btn btn-outline-secondary duration-btn"
                                    type="button"
                                    id="btnPlus"
                                    onclick="adjustDuration(1)">
                                +
                            </button>
                        </div>

                        <div class="form-text text-muted mt-2">
                            Minimal 1 jam, maksimal 12 jam. Jika paket dipilih, durasi otomatis terkunci.
                        </div>

                        @error('durasi_jam')
                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Availability --}}
                    <div class="availability-box mb-4" id="availabilityBox"></div>

                    {{-- Total Harga Section --}}
                    <div class="total-price-box mb-4">
                        <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
                            <div>
                                <span class="d-block text-uppercase fw-bold small text-muted mb-1" style="letter-spacing: 1px;">
                                    Estimasi Biaya
                                </span>
                                <h5 class="mb-0 fw-bold" style="color: var(--c-dark);">
                                    Total Pembayaran
                                </h5>
                                <small class="text-muted" id="priceDescription">
                                    Pilih tipe room dan durasi terlebih dahulu.
                                </small>
                            </div>

                            <div class="text-end">
                                <span class="display-6 fw-bold" id="totalHarga">
                                    Rp 0
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="d-grid gap-3">
                        <button type="submit" class="btn btn-purple btn-pill btn-lg" id="submitBtn">
                            <i class="bi bi-check-circle-fill me-2"></i>Konfirmasi Booking
                        </button>

                        <a href="{{ route('home') }}" class="btn btn-back btn-pill btn-lg text-center text-decoration-none">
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
    let pricePerHour = 0;
    let selectedPackagePrice = null;
    let selectedPackageDuration = null;
    let isPackageSelected = false;

    const typeSelect = document.getElementById('type_id');
    const roomSelect = document.getElementById('room_id');
    const packageSelect = document.getElementById('package_id');
    const durasiInput = document.getElementById('durasi_jam');
    const tanggalInput = document.getElementById('tanggal');
    const waktuInput = document.getElementById('waktu_mulai');
    const totalHargaEl = document.getElementById('totalHarga');
    const priceDescriptionEl = document.getElementById('priceDescription');
    const packageInfoBox = document.getElementById('packageInfoBox');
    const packageInfoTitle = document.getElementById('packageInfoTitle');
    const packageInfoDetail = document.getElementById('packageInfoDetail');
    const availabilityBox = document.getElementById('availabilityBox');
    const btnMinus = document.getElementById('btnMinus');
    const btnPlus = document.getElementById('btnPlus');

    function formatRupiah(value) {
        return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
    }

    function setAvailability(type, message) {
        availabilityBox.style.display = 'block';
        availabilityBox.className = 'availability-box mb-4';

        if (type === 'success') {
            availabilityBox.classList.add('availability-success');
        } else if (type === 'danger') {
            availabilityBox.classList.add('availability-danger');
        } else {
            availabilityBox.classList.add('availability-warning');
        }

        availabilityBox.innerHTML = message;
    }

    function hideAvailability() {
        availabilityBox.style.display = 'none';
        availabilityBox.innerHTML = '';
    }

    function adjustDuration(val) {
        if (isPackageSelected) {
            return;
        }

        let currentVal = parseInt(durasiInput.value) || 1;
        let newVal = currentVal + val;

        if (newVal >= 1 && newVal <= 12) {
            durasiInput.value = newVal;
            calculateTotal();
            checkAvailability();
        }
    }

    function lockDurationByPackage(lock) {
        durasiInput.readOnly = lock;
        btnMinus.disabled = lock;
        btnPlus.disabled = lock;
    }

    function calculateTotal() {
        const durasi = parseInt(durasiInput.value) || 0;
        let total = 0;

        if (isPackageSelected && selectedPackagePrice !== null) {
            total = Number(selectedPackagePrice);
            totalHargaEl.textContent = formatRupiah(total);
            priceDescriptionEl.textContent = 'Harga mengikuti paket yang dipilih.';
            return;
        }

        total = Number(pricePerHour || 0) * durasi;
        totalHargaEl.textContent = formatRupiah(total);

        if (pricePerHour > 0) {
            priceDescriptionEl.textContent = formatRupiah(pricePerHour) + ' x ' + durasi + ' jam';
        } else {
            priceDescriptionEl.textContent = 'Pilih tipe room dan durasi terlebih dahulu.';
        }
    }

    function resetRooms() {
        roomSelect.innerHTML = '<option value="">-- Pilih tipe room terlebih dahulu --</option>';
        roomSelect.disabled = true;
    }

    function resetPackages() {
        packageSelect.innerHTML = '<option value="">-- Pilih tipe room terlebih dahulu --</option>';
        packageSelect.disabled = true;

        selectedPackagePrice = null;
        selectedPackageDuration = null;
        isPackageSelected = false;

        packageInfoBox.style.display = 'none';
        packageInfoTitle.textContent = 'Paket dipilih';
        packageInfoDetail.textContent = '';

        lockDurationByPackage(false);
    }

    function loadRooms(typeId) {
        roomSelect.disabled = true;
        roomSelect.innerHTML = '<option value="">Memuat data ruangan...</option>';

        fetch(`/reserve/rooms/${typeId}`)
            .then(response => response.json())
            .then(rooms => {
                let options = '<option value="">-- Pilih Ruangan Tersedia --</option>';

                if (rooms.length > 0) {
                    rooms.forEach(room => {
                        if (room.status === 'available') {
                            options += `<option value="${room.id}">${room.room_name}</option>`;
                        }
                    });
                } else {
                    options = '<option value="">Tidak ada ruangan tersedia untuk tipe ini</option>';
                }

                roomSelect.innerHTML = options;
                roomSelect.disabled = false;
            })
            .catch(error => {
                console.error('Gagal memuat ruangan:', error);
                roomSelect.innerHTML = '<option value="">-- Gagal memuat ruangan --</option>';
                roomSelect.disabled = true;
            });
    }

    function loadPackages(typeId) {
        packageSelect.disabled = true;
        packageSelect.innerHTML = '<option value="">Memuat paket...</option>';

        fetch(`/reserve/packages/${typeId}`)
            .then(response => response.json())
            .then(packages => {
                let options = '<option value="">Tanpa Paket / Hitung Per Jam</option>';

                if (packages.length > 0) {
                    packages.forEach(item => {
                        options += `
                            <option value="${item.id}"
                                    data-name="${item.package_name}"
                                    data-duration="${item.duration_hours}"
                                    data-price="${item.price}"
                                    data-description="${item.description ?? ''}">
                                ${item.package_name} - ${item.duration_hours} Jam - ${formatRupiah(item.price)}
                            </option>
                        `;
                    });
                } else {
                    options = '<option value="">Belum ada paket untuk tipe ini</option>';
                }

                packageSelect.innerHTML = options;
                packageSelect.disabled = false;
            })
            .catch(error => {
                console.error('Gagal memuat paket:', error);
                packageSelect.innerHTML = '<option value="">-- Gagal memuat paket --</option>';
                packageSelect.disabled = true;
            });
    }

    function checkAvailability() {
        const roomId = roomSelect.value;
        const tanggal = tanggalInput.value;
        const waktuMulai = waktuInput.value;
        const durasi = durasiInput.value;
        const packageId = packageSelect.value;

        if (!roomId || !tanggal || !waktuMulai || !durasi) {
            hideAvailability();
            return;
        }

        setAvailability('warning', '<i class="bi bi-hourglass-split me-1"></i> Mengecek ketersediaan ruangan...');

        const formData = new FormData();
        formData.append('room_id', roomId);
        formData.append('tanggal', tanggal);
        formData.append('waktu_mulai', waktuMulai);
        formData.append('durasi_jam', durasi);

        if (packageId) {
            formData.append('package_id', packageId);
        }

        fetch(`{{ route('user.reserve.check') }}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': `{{ csrf_token() }}`,
                'Accept': 'application/json',
            },
            body: formData,
        })
            .then(response => response.json())
            .then(data => {
                if (data.available) {
                    setAvailability('success', '<i class="bi bi-check-circle me-1"></i> ' + data.message);
                } else {
                    setAvailability('danger', '<i class="bi bi-x-circle me-1"></i> ' + data.message);
                }
            })
            .catch(error => {
                console.error('Gagal cek ketersediaan:', error);
                setAvailability('warning', '<i class="bi bi-exclamation-circle me-1"></i> Gagal mengecek ketersediaan. Coba lagi.');
            });
    }

    typeSelect.addEventListener('change', function () {
        const typeId = this.value;
        pricePerHour = Number(this.options[this.selectedIndex]?.dataset.price || 0);

        resetRooms();
        resetPackages();
        hideAvailability();

        if (!typeId) {
            pricePerHour = 0;
            calculateTotal();
            return;
        }

        loadRooms(typeId);
        loadPackages(typeId);
        calculateTotal();
    });

    packageSelect.addEventListener('change', function () {
        const selected = this.options[this.selectedIndex];

        if (this.value && selected) {
            selectedPackagePrice = Number(selected.dataset.price || 0);
            selectedPackageDuration = parseInt(selected.dataset.duration || 1);
            isPackageSelected = true;

            durasiInput.value = selectedPackageDuration;
            lockDurationByPackage(true);

            packageInfoBox.style.display = 'block';
            packageInfoTitle.textContent = selected.dataset.name || 'Paket dipilih';
            packageInfoDetail.textContent =
                `${selectedPackageDuration} jam • ${formatRupiah(selectedPackagePrice)}${selected.dataset.description ? ' • ' + selected.dataset.description : ''}`;
        } else {
            selectedPackagePrice = null;
            selectedPackageDuration = null;
            isPackageSelected = false;

            lockDurationByPackage(false);
            packageInfoBox.style.display = 'none';
        }

        calculateTotal();
        checkAvailability();
    });

    roomSelect.addEventListener('change', checkAvailability);
    tanggalInput.addEventListener('change', checkAvailability);
    waktuInput.addEventListener('change', checkAvailability);

    durasiInput.addEventListener('input', function () {
        if (!isPackageSelected) {
            calculateTotal();
            checkAvailability();
        }
    });

    calculateTotal();
</script>
@endpush