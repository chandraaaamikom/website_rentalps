@extends('layouts.admin')

@section('title', 'Edit Landing Page')

@section('content')
<div class="container-fluid px-4" style="padding-top: 2rem;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold m-0">Edit Halaman Welcome</h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success mb-4">{{ session('success') }}</div>
    @endif
    
    @if ($errors->any())
        <div class="alert alert-danger mb-4">
            <ul class="mb-0">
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
        <ul class="nav nav-tabs mb-4" id="landingTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active fw-bold" id="hero-tab" data-bs-toggle="tab" data-bs-target="#hero-pane" type="button" role="tab">Hero & Maps</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold" id="facilities-tab" data-bs-toggle="tab" data-bs-target="#facilities-pane" type="button" role="tab">Fasilitas (3)</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold" id="games-tab" data-bs-toggle="tab" data-bs-target="#games-pane" type="button" role="tab">Games (6)</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold" id="rooms-tab" data-bs-toggle="tab" data-bs-target="#rooms-pane" type="button" role="tab">Room Area (3)</button>
            </li>
             <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold" id="footer-tab" data-bs-toggle="tab" data-bs-target="#footer-pane" type="button" role="tab">Footer Info</button>
            </li>
        </ul>

        <div class="tab-content" id="landingTabContent">
            
            {{-- ================= TAB 1: HERO & MAPS ================= --}}
            <div class="tab-pane fade show active" id="hero-pane" role="tabpanel">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white py-3"><h5 class="mb-0 fw-bold text-primary">Hero Section (Bagian Atas)</h5></div>
                    <div class="card-body p-4">
                         {{-- Input Hero Title, Subtitle, Image, CTA (Sama seperti sebelumnya) --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">Judul Utama</label>
                            <input type="text" name="hero_title" class="form-control" value="{{ old('hero_title', $landing->hero_title) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Sub Judul</label>
                            <textarea name="hero_subtitle" class="form-control" rows="2">{{ old('hero_subtitle', $landing->hero_subtitle) }}</textarea>
                        </div>
                         <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Gambar Utama (Hero Image)</label>
                                @if($landing->hero_image)
                                    <div class="mb-2"><img src="{{ asset('storage/' . $landing->hero_image) }}" height="100" class="rounded"></div>
                                @endif
                                <input type="file" name="hero_image" class="form-control">
                            </div>
                             <div class="col-md-3">
                                <label class="form-label fw-bold">Teks Tombol</label>
                                <input type="text" name="cta_text" class="form-control" value="{{ old('cta_text', $landing->cta_text) }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Link Tombol</label>
                                <input type="text" name="cta_link" class="form-control" value="{{ old('cta_link', $landing->cta_link) }}">
                            </div>
                        </div>
                    </div>
                </div>
                 <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white py-3"><h5 class="mb-0 fw-bold text-primary">Google Maps Location</h5></div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Embed Code Iframe Maps</label>
                            <textarea name="maps_iframe" class="form-control" rows="4" placeholder='<iframe src="https://www.google.com/maps/embed?..." ...></iframe>'>{{ old('maps_iframe', $landing->maps_iframe) }}</textarea>
                            <small class="text-muted">Copy paste kode "Embed a map" (iframe) dari Google Maps di sini.</small>
                        </div>
                    </div>
                </div>
            </div>

             {{-- ================= TAB 2: FASILITAS ================= --}}
            <div class="tab-pane fade" id="facilities-pane" role="tabpanel">
                 <div class="alert alert-info"><i class="bi bi-info-circle me-2"></i> Edit 3 item fasilitas outlet. Gambar disarankan ukuran seragam (persegi/landscape).</div>
                <div class="row g-3">
                    @for($i = 0; $i < 3; $i++)
                        @php $facility = $facilities[$i] ?? null; $id = $facility ? $facility->id : 'new_'.$i; @endphp
                        <div class="col-md-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-header bg-light fw-bold">Fasilitas #{{ $i+1 }}</div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Judul Fasilitas</label>
                                        <input type="text" name="facilities[{{ $id }}][title]" class="form-control" value="{{ $facility->title ?? '' }}" placeholder="Contoh: Parking Area">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small fw-bold">Gambar</label>
                                        @if($facility && $facility->image_path)
                                             <div class="mb-2 text-center bg-dark rounded p-1"><img src="{{ asset('storage/' . $facility->image_path) }}" style="height: 120px; object-fit: cover;" class="rounded"></div>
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
                <div class="alert alert-info"><i class="bi bi-info-circle me-2"></i> Edit 6 item game favorit. Gambar disarankan orientasi Portrait (tegak) untuk tampilan hover card.</div>
                <div class="row g-3">
                    @for($i = 0; $i < 6; $i++)
                        @php $game = $games[$i] ?? null; $id = $game ? $game->id : 'new_'.$i; @endphp
                        <div class="col-md-4 col-lg-2"> {{-- Grid lebih kecil untuk 6 item --}}
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-header bg-light fw-bold small text-center">Game #{{ $i+1 }}</div>
                                <div class="card-body p-2">
                                    <div class="mb-2">
                                        <input type="text" name="games[{{ $id }}][title]" class="form-control form-control-sm mb-2" value="{{ $game->title ?? '' }}" placeholder="Judul Game">
                                         @if($game && $game->image_path)
                                             <div class="mb-2 text-center"><img src="{{ asset('storage/' . $game->image_path) }}" style="width: 100%; height: 150px; object-fit: cover;" class="rounded"></div>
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
                 <div class="alert alert-info"><i class="bi bi-info-circle me-2"></i> Edit 3 item preview ruangan. Gambar disarankan Landscape (lebar).</div>
                <div class="row g-3">
                    @for($i = 0; $i < 3; $i++)
                        @php $room = $rooms[$i] ?? null; $id = $room ? $room->id : 'new_'.$i; @endphp
                        <div class="col-md-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-header bg-light fw-bold">Room #{{ $i+1 }}</div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Nama Ruangan</label>
                                        <input type="text" name="rooms[{{ $id }}][title]" class="form-control" value="{{ $room->title ?? '' }}" placeholder="Contoh: Platinum Room">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small fw-bold">Gambar Preview</label>
                                        @if($room && $room->image_path)
                                             <div class="mb-2 text-center bg-dark rounded p-1"><img src="{{ asset('storage/' . $room->image_path) }}" style="height: 120px; width: 100%; object-fit: cover;" class="rounded"></div>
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
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Alamat Lengkap</label>
                                <textarea name="footer_address" class="form-control" rows="3">{{ old('footer_address', $landing->footer_address) }}</textarea>
                            </div>
                            <div class="col-md-6">
                                 <div class="mb-3">
                                    <label class="form-label fw-bold">Nomor Telepon/WA</label>
                                    <input type="text" name="footer_phone" class="form-control" value="{{ old('footer_phone', $landing->footer_phone) }}">
                                </div>
                                 <div class="mb-3">
                                    <label class="form-label fw-bold">Email</label>
                                    <input type="email" name="footer_email" class="form-control" value="{{ old('footer_email', $landing->footer_email) }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                             <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Jam Operasional (Senin - Jumat)</label>
                                <input type="text" name="footer_hours_weekday" class="form-control" value="{{ old('footer_hours_weekday', $landing->footer_hours_weekday) }}" placeholder="Contoh: 10.00-23.00">
                            </div>
                             <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Jam Operasional (Sabtu - Minggu)</label>
                                <input type="text" name="footer_hours_weekend" class="form-control" value="{{ old('footer_hours_weekend', $landing->footer_hours_weekend) }}" placeholder="Contoh: 24 Jam">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div> {{-- End Tab Content --}}

        {{-- Tombol Simpan Floating --}}
        <div class="fixed-bottom bg-white p-3 shadow-lg border-top" style="left: 250px; z-index: 99;">
             <div class="container-fluid d-flex justify-content-between align-items-center px-4">
                 <span class="text-muted small">Pastikan semua perubahan di semua tab sudah benar sebelum menyimpan.</span>
                <button type="submit" class="btn btn-primary px-5 fw-bold btn-lg rounded-pill">
                    <i class="bi bi-save me-2"></i> Simpan Semua Perubahan
                </button>
             </div>
        </div>
        
    </form>
    {{-- Spacer agar konten tidak tertutup tombol simpan --}}
    <div style="height: 100px;"></div> 
</div>
@endsection