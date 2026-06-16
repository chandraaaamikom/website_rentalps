@extends('layouts.app')

@section('title', 'Contact - Rental PS')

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

    .contact-wrapper {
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

    .contact-card {
        border: 0;
        border-radius: 26px;
        background: white;
        box-shadow: 0 14px 42px rgba(15, 23, 42, 0.08);
        transition: all 0.25s ease;
        height: 100%;
        text-align: center;
        padding: 30px 22px;
        border: 1px solid #eef2f7;
    }

    .contact-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 22px 55px rgba(126, 34, 206, 0.16);
        border-color: rgba(126, 34, 206, 0.18);
    }
    
    .contact-icon {
        width: 62px;
        height: 62px;
        background: var(--c-purple-soft);
        color: var(--c-purple);
        border-radius: 18px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        margin-bottom: 18px;
    }

    .content-card {
        border: 0;
        border-radius: 28px;
        background: white;
        box-shadow: 0 16px 48px rgba(15, 23, 42, 0.09);
        overflow: hidden;
        border: 1px solid #eef2f7;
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
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-title i {
        color: var(--c-purple);
    }

    .form-label {
        font-weight: 900;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: .05em;
        font-size: 0.75rem;
        margin-bottom: 0.65rem;
    }

    .form-control {
        border-radius: 16px;
        border: 1px solid var(--c-border);
        padding: 0.85rem 1rem;
        color: #0f172a;
        transition: all 0.2s ease;
    }

    .form-control:focus {
        border-color: var(--c-purple-light);
        box-shadow: 0 0 0 0.2rem rgba(168, 85, 247, 0.16);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 150px;
    }

    .info-alert-modern {
        background: var(--c-purple-soft);
        color: #6b21a8;
        border: 1px solid rgba(126, 34, 206, 0.14);
        border-radius: 20px;
        padding: 16px 18px;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .info-alert-modern i {
        font-size: 1.4rem;
        flex-shrink: 0;
    }

    .btn-pill {
        border-radius: 999px;
        font-weight: 800;
        padding: 12px 24px;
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

    .btn-soft {
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        color: #475569;
    }

    .btn-soft:hover {
        background: #eef2f7;
        color: #0f172a;
        transform: translateY(-2px);
    }

    .accordion-item {
        border: 1px solid #eef2f7;
        border-radius: 18px !important;
        overflow: hidden;
        margin-bottom: 12px;
        background: white;
    }

    .accordion-button {
        font-weight: 800;
        color: #0f172a;
        padding: 18px 20px;
    }

    .accordion-button:not(.collapsed) {
        background: var(--c-purple-soft);
        color: var(--c-purple);
        box-shadow: none;
    }

    .accordion-button:focus {
        box-shadow: none;
        border-color: rgba(126,34,206,0.1);
    }

    .accordion-body {
        color: #64748b;
        line-height: 1.7;
    }

    @media (max-width: 768px) {
        .page-hero {
            padding: 30px;
            border-radius: 26px;
        }

        .content-card-body {
            padding: 22px;
        }

        .contact-card {
            padding: 24px 18px;
        }
    }
</style>

<div class="container py-5">
    <div class="contact-wrapper">

        {{-- Header Section --}}
        <div class="page-hero mb-5 text-center">
            <div class="position-relative z-2">
                <div class="hero-icon">
                    <i class="bi bi-chat-heart-fill"></i>
                </div>

                <h2 class="fw-bold mb-2 display-6">
                    Hubungi Kami
                </h2>

                <p class="mb-0 text-white-50 lead">
                    Ada pertanyaan atau kendala? Kirim pesan kepada admin Rental PS.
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

        {{-- Contact Info Cards --}}
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="bi bi-whatsapp"></i>
                    </div>
                    <h5 class="fw-bold mb-2">WhatsApp</h5>
                    <p class="text-muted mb-0 small">+62 812-3141-4826</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="bi bi-envelope-open"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Email</h5>
                    <p class="text-muted mb-0 small">info@rentalps.com</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Lokasi</h5>
                    <p class="text-muted mb-0 small">Yogyakarta, ID</p>
                </div>
            </div>
        </div>

        {{-- Contact Form --}}
        <div class="content-card mb-5">
            <div class="content-card-header">
                <h4 class="section-title">
                    <i class="bi bi-send-check"></i>
                    Kirim Pesan
                </h4>
            </div>

            <div class="content-card-body">
                <form action="{{ route('user.contact.store') }}" method="POST">
                    @csrf

                    {{-- Subject --}}
                    <div class="mb-4">
                        <label for="subject" class="form-label">Subjek</label>

                        <input type="text"
                               class="form-control form-control-lg @error('subject') is-invalid @enderror"
                               id="subject"
                               name="subject"
                               placeholder="Apa yang ingin kamu tanyakan?"
                               value="{{ old('subject') }}"
                               required>

                        @error('subject')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Message --}}
                    <div class="mb-4">
                        <label for="pesan" class="form-label">Pesan Kamu</label>

                        <textarea class="form-control @error('pesan') is-invalid @enderror"
                                  id="pesan"
                                  name="pesan"
                                  rows="5"
                                  placeholder="Tulis detail pertanyaan atau kendala kamu di sini..."
                                  required>{{ old('pesan') }}</textarea>

                        @error('pesan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Info Alert --}}
                    <div class="info-alert-modern mb-4">
                        <i class="bi bi-info-circle-fill"></i>
                        <small>
                            Pesan kamu akan dikirim ke admin. Balasan dapat diberikan melalui email atau WhatsApp yang terdaftar.
                        </small>
                    </div>

                    {{-- Buttons --}}
                    <div class="d-grid gap-3">
                        <button type="submit" class="btn btn-purple btn-pill btn-lg">
                            <i class="bi bi-paperplane-fill me-2"></i> Kirim Pesan
                        </button>

                        <a href="{{ route('home') }}" class="btn btn-soft btn-pill btn-lg">
                            <i class="bi bi-arrow-left me-1"></i> Batal & Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- FAQ Section --}}
        <div class="content-card">
            <div class="content-card-header">
                <h4 class="section-title">
                    <i class="bi bi-question-circle-fill"></i>
                    FAQ
                </h4>
            </div>

            <div class="content-card-body">
                <div class="accordion accordion-flush" id="faqAccordion">

                    {{-- FAQ 1 --}}
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                Bagaimana cara melakukan booking?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Kamu dapat melakukan booking melalui menu "Booking Sekarang" di dashboard. Pilih tipe room, tanggal, waktu, dan durasi yang diinginkan.
                            </div>
                        </div>
                    </div>

                    {{-- FAQ 2 --}}
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Berapa lama waktu konfirmasi booking?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Admin akan mengkonfirmasi booking setelah pembayaran dan bukti transfer dicek. Kamu bisa memantau statusnya melalui halaman riwayat booking.
                            </div>
                        </div>
                    </div>

                    {{-- FAQ 3 --}}
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Apakah bisa membatalkan booking?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Ya, kamu dapat membatalkan booking yang masih berstatus pending melalui halaman riwayat booking.
                            </div>
                        </div>
                    </div>

                    {{-- FAQ 4 --}}
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                Apa yang terjadi jika terlambat datang?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Kamu sebaiknya hadir maksimal 15 menit setelah waktu booking dimulai. Jika terlalu lama terlambat, admin bisa menandai booking sebagai no-show.
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection