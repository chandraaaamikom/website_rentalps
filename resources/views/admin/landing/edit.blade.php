@extends('layouts.admin')

@section('title', 'Edit Landing Page')

@section('content')
<style>
    body {
        background: #f8fafc;
    }

    :root {
        --c-dark: #0f0f0f;
        --c-purple: #7e22ce;
        --c-purple-light: #a855f7;
        --c-purple-bg: #f3e8ff;
    }

    .admin-landing-wrapper {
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

    .page-header::after {
        content: "";
        position: absolute;
        bottom: -45px;
        left: 22%;
        width: 120px;
        height: 120px;
        background: rgba(168, 85, 247, 0.25);
        border-radius: 50%;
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

    .btn-outline-purple {
        border-color: #7e22ce;
        color: #7e22ce;
        font-weight: 700;
    }

    .btn-outline-purple:hover {
        background: #7e22ce;
        color: white;
    }

    .small-muted {
        color: #64748b;
        font-size: 12px;
    }

    .alert {
        border-radius: 18px;
        border: 0;
        box-shadow: 0 10px 35px rgba(15, 23, 42, 0.06);
    }

    .landing-tabs-card {
        background: white;
        border-radius: 22px;
        box-shadow: 0 10px 35px rgba(15, 23, 42, 0.08);
        padding: 12px;
        margin-bottom: 22px;
        border: 1px solid #eef2f7;
    }

    .nav-tabs {
        border-bottom: 0;
        gap: 8px;
    }

    .nav-tabs .nav-link {
        border: 0;
        border-radius: 999px;
        color: #475569;
        padding: 10px 18px;
        background: #f8fafc;
        font-size: 14px;
        transition: all 0.25s ease;
    }

    .nav-tabs .nav-link:hover {
        color: #7e22ce;
        background: #f3e8ff;
    }

    .nav-tabs .nav-link.active {
        background: #7e22ce;
        color: white;
        box-shadow: 0 10px 25px rgba(126, 34, 206, 0.22);
    }

    .landing-card {
        border: 0;
        border-radius: 22px;
        box-shadow: 0 10px 35px rgba(15, 23, 42, 0.08);
        overflow: hidden;
        margin-bottom: 22px;
    }

    .landing-card .card-header {
        background: white;
        border-bottom: 1px solid #e5e7eb;
        padding: 20px 24px;
    }

    .landing-card .card-body {
        padding: 24px;
    }

    .section-title {
        font-weight: 900;
        color: #0f172a;
        margin-bottom: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .section-title i {
        color: #7e22ce;
    }

    .form-label {
        color: #0f172a;
        font-size: 14px;
        font-weight: 800;
    }

    .form-control,
    .form-select {
        border-radius: 16px;
        border: 1px solid #e5e7eb;
        padding: 10px 14px;
        color: #0f172a;
        transition: all 0.2s ease;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #a855f7;
        box-shadow: 0 0 0 0.2rem rgba(168, 85, 247, 0.16);
    }

    textarea.form-control {
        resize: vertical;
    }

    .info-alert {
        background: #f3e8ff;
        color: #6b21a8;
        border-radius: 18px;
        padding: 14px 18px;
        font-weight: 600;
        margin-bottom: 18px;
    }

    .item-card {
        border: 1px solid #eef2f7;
        border-radius: 22px;
        box-shadow: 0 10px 35px rgba(15, 23, 42, 0.08);
        overflow: hidden;
        height: 100%;
        background: white;
    }

    .item-card .card-header {
        background: #f8fafc;
        border-bottom: 1px solid #e5e7eb;
        padding: 14px 16px;
        font-weight: 900;
        color: #0f172a;
    }

    .item-card .card-body {
        padding: 16px;
    }

    .preview-box {
        background: #111827;
        border-radius: 16px;
        padding: 6px;
        text-align: center;
        margin-bottom: 10px;
    }

    .preview-box img {
        max-width: 100%;
        border-radius: 12px;
    }

    .hero-preview {
        background: #111827;
        border-radius: 16px;
        padding: 6px;
        display: inline-block;
        margin-bottom: 10px;
    }

    .hero-preview img {
        height: 100px;
        border-radius: 12px;
        object-fit: cover;
    }

    .save-bar {
        position: sticky;
        bottom: 20px;
        z-index: 99;
        background: white;
        border: 1px solid #eef2f7;
        border-radius: 22px;
        box-shadow: 0 16px 40px rgba(15, 23, 42, 0.14);
        padding: 16px 18px;
        margin-top: 24px;
    }

    @media (max-width: 768px) {
        .page-header {
            padding: 22px;
        }

        .nav-tabs .nav-link {
            width: 100%;
            text-align: center;
        }

        .save-bar {
            bottom: 10px;
        }

        .save-bar .d-flex {
            flex-direction: column;
            align-items: stretch !important;
            gap: 12px;
        }
    }
</style>

<div class="container py-4">
    <div class="admin-landing-wrapper">

        {{-- Header --}}
        <div class="page-header shadow-sm">
            <div class="position-relative">
                <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                    <div>
                        <h2 class="fw-bold mb-1">
                            <i class="bi bi-pencil-square me-2"></i> Edit Halaman Welcome
                        </h2>
                        <p class="mb-0 text-white-50">
                            Kelola tampilan landing page, hero section, fasilitas, games, room area, dan footer website.
                        </p>
                    </div>

                    <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-rounded">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success mb-4">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.landing.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Nav Tabs untuk Navigasi Antar Bagian --}}
            <div class="landing-tabs-card">
                <ul class="nav nav-tabs" id="landingTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-bold" id="hero-tab" data-bs-toggle="tab" data-bs-target="#hero-pane" type="button" role="tab">
                            <i class="bi bi-image me-1"></i> Hero & Maps
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold" id="facilities-tab" data-bs-toggle="tab" data-bs-target="#facilities-pane" type="button" role="tab">
                            <i class="bi bi-stars me-1"></i> Fasilitas (3)
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold" id="games-tab" data-bs-toggle="tab" data-bs-target="#games-pane" type="button" role="tab">
                            <i class="bi bi-controller me-1"></i> Games (6)
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold" id="rooms-tab" data-bs-toggle="tab" data-bs-target="#rooms-pane" type="button" role="tab">
                            <i class="bi bi-door-open me-1"></i> Room Area (3)
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold" id="footer-tab" data-bs-toggle="tab" data-bs-target="#footer-pane" type="button" role="tab">
                            <i class="bi bi-info-circle me-1"></i> Footer Info
                        </button>
                    </li>
                </ul>
            </div>

            <div class="tab-content" id="landingTabContent">

                {{-- ================= TAB 1: HERO & MAPS ================= --}}
                <div class="tab-pane fade show active" id="hero-pane" role="tabpanel">
                    <div class="card landing-card">
                        <div class="card-header">
                            <h5 class="section-title">
                                <i class="bi bi-image-fill"></i>
                                Hero Section
                            </h5>
                        </div>

                        <div class="card-body">
                            {{-- Input Hero Title, Subtitle, Image, CTA --}}
                            <div class="mb-3">
                                <label class="form-label">Judul Utama</label>
                                <input type="text" name="hero_title" class="form-control" value="{{ old('hero_title', $landing->hero_title) }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Sub Judul</label>
                                <textarea name="hero_subtitle" class="form-control" rows="2">{{ old('hero_subtitle', $landing->hero_subtitle) }}</textarea>
                            </div>

                            <div class="row mb-3 g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Gambar Utama (Hero Image)</label>

                                    @if($landing->hero_image)
                                        <div class="hero-preview">
                                            <img src="{{ asset('storage/' . $landing->hero_image) }}">
                                        </div>
                                    @endif

                                    <input type="file" name="hero_image" class="form-control">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Teks Tombol</label>
                                    <input type="text" name="cta_text" class="form-control" value="{{ old('cta_text', $landing->cta_text) }}">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Link Tombol</label>
                                    <input type="text" name="cta_link" class="form-control" value="{{ old('cta_link', $landing->cta_link) }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card landing-card">
                        <div class="card-header">
                            <h5 class="section-title">
                                <i class="bi bi-geo-alt-fill"></i>
                                Google Maps Location
                            </h5>
                        </div>

                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Embed Code Iframe Maps</label>
                                <textarea name="maps_iframe" class="form-control" rows="4" placeholder='<iframe src="https://www.google.com/maps/embed?..." ...></iframe>'>{{ old('maps_iframe', $landing->maps_iframe) }}</textarea>
                                <small class="small-muted">
                                    Copy paste kode "Embed a map" atau iframe dari Google Maps di sini.
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ================= TAB 2: FASILITAS ================= --}}
                <div class="tab-pane fade" id="facilities-pane" role="tabpanel">
                    <div class="info-alert">
                        <i class="bi bi-info-circle me-2"></i>
                        Edit 3 item fasilitas outlet. Gambar disarankan ukuran seragam, persegi atau landscape.
                    </div>

                    <div class="row g-3">
                        @for($i = 0; $i < 3; $i++)
                            @php $facility = $facilities[$i] ?? null; $id = $facility ? $facility->id : 'new_'.$i; @endphp

                            <div class="col-md-4">
                                <div class="card item-card">
                                    <div class="card-header">
                                        <i class="bi bi-stars me-1" style="color: var(--c-purple);"></i>
                                        Fasilitas #{{ $i+1 }}
                                    </div>

                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label small">Judul Fasilitas</label>
                                            <input type="text" name="facilities[{{ $id }}][title]" class="form-control" value="{{ $facility->title ?? '' }}" placeholder="Contoh: Parking Area">
                                        </div>

                                        <div class="mb-2">
                                            <label class="form-label small">Gambar</label>

                                            @if($facility && $facility->image_path)
                                                <div class="preview-box">
                                                    <img src="{{ asset('storage/' . $facility->image_path) }}" style="height: 120px; object-fit: cover;">
                                                </div>
                                            @endif

                                            <input type="file" name="facilities[{{ $id }}][image]" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endfor
                    </div>
                </div>

                {{-- ================= TAB 3: GAMES ================= --}}
                <div class="tab-pane fade" id="games-pane" role="tabpanel">
                    <div class="info-alert">
                        <i class="bi bi-info-circle me-2"></i>
                        Edit 6 item game favorit. Gambar disarankan orientasi portrait untuk tampilan hover card.
                    </div>

                    <div class="row g-3">
                        @for($i = 0; $i < 6; $i++)
                            @php $game = $games[$i] ?? null; $id = $game ? $game->id : 'new_'.$i; @endphp

                            <div class="col-md-4 col-lg-2">
                                <div class="card item-card">
                                    <div class="card-header text-center small">
                                        <i class="bi bi-controller me-1" style="color: var(--c-purple);"></i>
                                        Game #{{ $i+1 }}
                                    </div>

                                    <div class="card-body p-2">
                                        <div class="mb-2">
                                            <input type="text" name="games[{{ $id }}][title]" class="form-control form-control-sm mb-2" value="{{ $game->title ?? '' }}" placeholder="Judul Game">

                                            @if($game && $game->image_path)
                                                <div class="preview-box">
                                                    <img src="{{ asset('storage/' . $game->image_path) }}" style="width: 100%; height: 150px; object-fit: cover;">
                                                </div>
                                            @endif

                                            <input type="file" name="games[{{ $id }}][image]" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endfor
                    </div>
                </div>

                {{-- ================= TAB 4: ROOMS ================= --}}
                <div class="tab-pane fade" id="rooms-pane" role="tabpanel">
                    <div class="info-alert">
                        <i class="bi bi-info-circle me-2"></i>
                        Edit 3 item preview ruangan. Gambar disarankan landscape atau lebar.
                    </div>

                    <div class="row g-3">
                        @for($i = 0; $i < 3; $i++)
                            @php $room = $rooms[$i] ?? null; $id = $room ? $room->id : 'new_'.$i; @endphp

                            <div class="col-md-4">
                                <div class="card item-card">
                                    <div class="card-header">
                                        <i class="bi bi-door-open me-1" style="color: var(--c-purple);"></i>
                                        Room #{{ $i+1 }}
                                    </div>

                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label small">Nama Ruangan</label>
                                            <input type="text" name="rooms[{{ $id }}][title]" class="form-control" value="{{ $room->title ?? '' }}" placeholder="Contoh: Platinum Room">
                                        </div>

                                        <div class="mb-2">
                                            <label class="form-label small">Gambar Preview</label>

                                            @if($room && $room->image_path)
                                                <div class="preview-box">
                                                    <img src="{{ asset('storage/' . $room->image_path) }}" style="height: 120px; width: 100%; object-fit: cover;">
                                                </div>
                                            @endif

                                            <input type="file" name="rooms[{{ $id }}][image]" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endfor
                    </div>
                </div>

                {{-- ================= TAB 5: FOOTER INFO ================= --}}
                <div class="tab-pane fade" id="footer-pane" role="tabpanel">
                    <div class="card landing-card">
                        <div class="card-header">
                            <h5 class="section-title">
                                <i class="bi bi-info-circle-fill"></i>
                                Footer Info
                            </h5>
                        </div>

                        <div class="card-body">
                            <div class="row mb-3 g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Alamat Lengkap</label>
                                    <textarea name="footer_address" class="form-control" rows="3">{{ old('footer_address', $landing->footer_address) }}</textarea>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Nomor Telepon/WA</label>
                                        <input type="text" name="footer_phone" class="form-control" value="{{ old('footer_phone', $landing->footer_phone) }}">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="footer_email" class="form-control" value="{{ old('footer_email', $landing->footer_email) }}">
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Jam Operasional (Senin - Jumat)</label>
                                    <input type="text" name="footer_hours_weekday" class="form-control" value="{{ old('footer_hours_weekday', $landing->footer_hours_weekday) }}" placeholder="Contoh: 10.00-23.00">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Jam Operasional (Sabtu - Minggu)</label>
                                    <input type="text" name="footer_hours_weekend" class="form-control" value="{{ old('footer_hours_weekend', $landing->footer_hours_weekend) }}" placeholder="Contoh: 24 Jam">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Tombol Simpan --}}
            <div class="save-bar">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="small-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Pastikan semua perubahan di semua tab sudah benar sebelum menyimpan.
                    </span>

                    <button type="submit" class="btn btn-purple px-5 btn-lg btn-rounded">
                        <i class="bi bi-save me-2"></i> Simpan Semua Perubahan
                    </button>
                </div>
            </div>

        </form>

        <div style="height: 40px;"></div>
    </div>
</div>
@endsection