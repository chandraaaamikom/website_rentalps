@extends('layouts.app')

@section('title', 'Contact - Rental PS')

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

    /* Header Ungu Besar */
    .contact-header {
        background: linear-gradient(135deg, var(--c-dark) 0%, var(--c-purple) 100%);
        border-radius: 30px;
        position: relative;
        overflow: hidden;
    }

    /* Icon Box */
    .icon-box-lg {
        width: 80px;
        height: 80px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        margin-bottom: 1.5rem;
    }

    /* Contact Cards */
    .contact-card {
        border: none;
        border-radius: 20px;
        background: white;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
        text-align: center;
        padding: 2rem;
    }
    .contact-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(126, 34, 206, 0.1);
    }
    
    .contact-icon {
        width: 60px;
        height: 60px;
        background-color: var(--c-purple-bg);
        color: var(--c-purple);
        border-radius: 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        margin-bottom: 1rem;
    }

    /* Form & Accordion Style */
    .form-control {
        border-radius: 12px;
        padding: 0.8rem 1rem;
        border: 1px solid #e2e8f0;
    }
    .form-control:focus {
        border-color: var(--c-purple-light);
        box-shadow: 0 0 0 4px rgba(126, 34, 206, 0.1);
    }

    .btn-send {
        background-color: var(--c-purple);
        border: none;
        border-radius: 50px;
        padding: 12px 30px;
        font-weight: 700;
        transition: all 0.3s;
    }
    .btn-send:hover {
        background-color: #6b21a8;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(126, 34, 206, 0.3);
    }

    .accordion-button:not(.collapsed) {
        background-color: var(--c-purple-bg);
        color: var(--c-purple);
        box-shadow: none;
    }
    .accordion-button:focus {
        box-shadow: none;
        border-color: rgba(126,34,206,0.1);
    }
    .accordion-item {
        border: 1px solid #f1f5f9;
        border-radius: 12px !important;
        overflow: hidden;
        margin-bottom: 10px;
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            {{-- Header Section --}}
            <div class="card border-0 shadow-lg contact-header text-white p-5 mb-5 text-center">
                {{-- Dekorasi --}}
                <div style="position: absolute; top: -50px; left: -50px; width: 200px; height: 200px; background: rgba(255,255,255,0.05); border-radius: 50%;"></div>
                <div style="position: absolute; bottom: -30px; right: -30px; width: 150px; height: 150px; background: rgba(168, 85, 247, 0.2); border-radius: 50%;"></div>

                <div class="position-relative z-2">
                    <div class="icon-box-lg">
                        <i class="bi bi-chat-heart-fill"></i>
                    </div>
                    <h2 class="fw-bold mb-2 display-6">Hubungi Kami</h2>
                    <p class="mb-0 text-white-50 lead">Ada pertanyaan atau kendala? Kirim pesan kepada kami.</p>
                </div>
            </div>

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
            <div class="card border-0 shadow-sm rounded-4 mb-5">
                <div class="card-body p-4 p-md-5">
                    <h4 class="fw-bold mb-4 d-flex align-items-center">
                        <i class="bi bi-send-check me-3 text-purple-600"></i> Kirim Pesan
                    </h4>

                    <form action="{{ route('user.contact.store') }}" method="POST">
                        @csrf

                        {{-- Subject --}}
                        <div class="mb-4">
                            <label for="subject" class="form-label fw-bold small text-uppercase text-muted ls-1">Subjek</label>
                            <input type="text" class="form-control form-control-lg @error('subject') is-invalid @enderror" 
                                   id="subject" name="subject" placeholder="Apa yang ingin Anda tanyakan?" 
                                   value="{{ old('subject') }}" required>
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Message --}}
                        <div class="mb-4">
                            <label for="pesan" class="form-label fw-bold small text-uppercase text-muted ls-1">Pesan Anda</label>
                            <textarea class="form-control @error('pesan') is-invalid @enderror" 
                                      id="pesan" name="pesan" rows="5" 
                                      placeholder="Tulis detail pertanyaan atau kendala Anda di sini..." required>{{ old('pesan') }}</textarea>
                            @error('pesan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Info Alert --}}
                        <div class="alert border-0 bg-purple-subtle text-purple mb-4 rounded-3 d-flex align-items-center" style="background-color: #f3e8ff; color: #6b21a8;">
                            <i class="bi bi-info-circle-fill me-3 fs-5"></i>
                            <small>Pesan Anda akan dikirim ke admin dan balasan akan dikirim melalui email/WA yang terdaftar.</small>
                        </div>

                        {{-- Buttons --}}
                        <div class="d-grid gap-3">
                            <button type="submit" class="btn btn-send btn-lg text-white shadow-lg">
                                <i class="bi bi-paperplane-fill me-2"></i> Kirim Pesan
                            </button>
                            <a href="{{ route('home') }}" class="btn btn-light rounded-pill py-2 fw-bold text-muted">
                                Batal & Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            {{-- FAQ Section --}}
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                    <h4 class="fw-bold mb-4 d-flex align-items-center">
                        <i class="bi bi-question-circle-fill me-3 text-purple-600"></i> FAQ (Pertanyaan Umum)
                    </h4>

                    <div class="accordion accordion-flush" id="faqAccordion">
                        {{-- FAQ 1 --}}
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    Bagaimana cara melakukan booking?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted">
                                    Anda dapat melakukan booking melalui menu "Booking Sekarang" di dashboard. Pilih tipe room, tanggal, waktu, dan durasi yang diinginkan.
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
                                <div class="accordion-body text-muted">
                                    Admin akan mengkonfirmasi booking Anda maksimal 1 jam setelah booking dilakukan. Anda akan mendapat notifikasi melalui sistem.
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
                                <div class="accordion-body text-muted">
                                    Ya, Anda dapat membatalkan booking yang masih berstatus "Pending" melalui halaman Riwayat Booking.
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
                                <div class="accordion-body text-muted">
                                    Anda harus hadir maksimal 15 menit setelah waktu booking dimulai. Jika terlambat lebih dari itu, booking akan otomatis berubah status menjadi "No-Show".
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection