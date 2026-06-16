<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartel Game Space - Sewa PlayStation Terbaik di Yogyakarta</title>
    
    {{-- AOS Animation CSS --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    
    {{-- Konfigurasi Tailwind --}}
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#9333ea',
                        dark: '#0f0f0f',
                        card: 'rgba(20, 20, 20, 0.9)',
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        body {
            background: url('https://images.unsplash.com/photo-1511512578047-dfb367046420?q=80&w=2071&auto=format&fit=crop') no-repeat center center fixed;
            background-size: cover;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.85);
            z-index: -1;
        }

        .animate-float {
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        .nav-scrolled {
            top: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            border-radius: 0 !important;
            background-color: rgba(5, 5, 5, 0.98) !important;
            border: none !important;
            padding-top: 0.8rem !important;
            padding-bottom: 0.8rem !important;
        }

        .hero-noise {
            background-image: radial-gradient(rgba(255,255,255,0.08) 1px, transparent 1px);
            background-size: 22px 22px;
        }

        .hero-ps-card {
            width: 420px;
            height: 420px;
            border-radius: 3rem;
            background:
                radial-gradient(circle at 65% 35%, rgba(147, 51, 234, 0.38), transparent 34%),
                linear-gradient(135deg, rgba(255,255,255,0.08), rgba(255,255,255,0.03));
            border: 1px solid rgba(255,255,255,0.13);
            backdrop-filter: blur(14px);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 30px 100px rgba(0,0,0,0.55);
            overflow: hidden;
            position: relative;
        }

        .hero-ps-card::before {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            border-radius: 999px;
            background: rgba(147, 51, 234, 0.32);
            filter: blur(65px);
        }

        .hero-ps-icon {
            position: relative;
            z-index: 2;
            font-size: 205px;
            line-height: 1;
            color: white;
            transform: translateX(-3px) translateY(4px);
            filter: drop-shadow(0 0 45px rgba(147, 51, 234, 0.75));
        }

        .hero-ps-img {
            position: relative;
            z-index: 2;
            width: 78%;
            height: 78%;
            object-fit: contain;
            display: block;
        }

        .image-box {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, rgba(147, 51, 234, 0.18), rgba(15, 15, 15, 0.95));
        }

        .image-box img {
            display: block;
        }

        .image-fallback {
            position: absolute;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(147, 51, 234, 0.22), rgba(15, 15, 15, 0.95));
            color: white;
        }

        .image-fallback i {
            font-size: 4rem;
            color: rgba(255, 255, 255, 0.75);
            filter: drop-shadow(0 0 20px rgba(147, 51, 234, 0.5));
        }

        .map-frame {
            width: 100%;
            height: 320px;
        }

        .map-frame iframe {
            width: 100% !important;
            height: 100% !important;
            border: 0 !important;
            display: block;
        }

        @media (min-width: 768px) {
            .map-frame {
                height: 420px;
            }
        }

        @media (min-width: 1024px) {
            .map-frame {
                height: 500px;
            }
        }

        @media (max-width: 1024px) {
            .hero-ps-card {
                width: 340px;
                height: 340px;
                border-radius: 2.4rem;
            }

            .hero-ps-icon {
                font-size: 165px;
            }
        }
    </style>
</head>

<body class="text-white font-sans antialiased overflow-x-hidden selection:bg-primary selection:text-white">
    @php
        $imageUrl = function ($path, $folder = null) {
            if (!$path) {
                return null;
            }

            $cleanPath = str_replace('\\', '/', ltrim($path, '/'));

            if (preg_match('/^https?:\/\//i', $cleanPath)) {
                return $cleanPath;
            }

            if (str_starts_with($cleanPath, 'public/storage/')) {
                return asset(str_replace('public/', '', $cleanPath));
            }

            if (str_starts_with($cleanPath, 'storage/')) {
                return asset($cleanPath);
            }

            if (str_starts_with($cleanPath, 'landing/')) {
                return asset('storage/' . $cleanPath);
            }

            if ($folder && str_starts_with($cleanPath, $folder . '/')) {
                return asset('storage/landing/' . $cleanPath);
            }

            if ($folder && !str_contains($cleanPath, '/')) {
                return asset('storage/landing/' . $folder . '/' . $cleanPath);
            }

            return asset('storage/' . $cleanPath);
        };
    @endphp

    {{-- NAVBAR --}}
    <nav id="mainNav" class="fixed top-5 left-1/2 -translate-x-1/2 w-[92%] max-w-[1250px] z-50 transition-all duration-300 bg-[#0b0b0f]/80 backdrop-blur-xl border border-white/10 rounded-2xl shadow-[0_20px_80px_rgba(0,0,0,0.45)] px-6 py-4 flex justify-between items-center">
        
        {{-- Logo --}}
        <a href="#home" class="flex items-center gap-3 text-xl font-extrabold tracking-wide text-white hover:opacity-80 transition">
            <span class="w-11 h-11 rounded-2xl bg-primary/15 border border-primary/40 flex items-center justify-center shadow-[0_0_25px_rgba(147,51,234,0.35)]">
                <i class="bi bi-controller text-primary text-2xl"></i>
            </span>
            <span>Kartel Game Space</span>
        </a>

        {{-- Mobile Menu Button --}}
        <button id="mobileMenuBtn" class="lg:hidden text-white text-2xl focus:outline-none">
            <i class="bi bi-list"></i>
        </button>

        {{-- Desktop Menu --}}
        <div class="hidden lg:flex items-center gap-7">
            <a href="#home" class="text-sm font-semibold text-white/70 hover:text-primary transition">HOME</a>
            <a href="#rooms" class="text-sm font-semibold text-white/70 hover:text-primary transition">ROOM AREA</a>
            <a href="#fitur" class="text-sm font-semibold text-white/70 hover:text-primary transition">FASILITAS</a>
            <a href="#games" class="text-sm font-semibold text-white/70 hover:text-primary transition">GAMES</a>
            <a href="#location" class="text-sm font-semibold text-white/70 hover:text-primary transition">LOKASI</a>
            <a href="#kontak" class="text-sm font-semibold text-white/70 hover:text-primary transition">KONTAK</a>
            
            @auth
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('home') }}" 
                   class="bg-white/10 border border-white/20 px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-white/20 transition flex items-center gap-2">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" 
                   class="bg-primary hover:bg-purple-700 px-6 py-2.5 rounded-xl text-sm font-semibold transition flex items-center gap-2 shadow-[0_0_25px_rgba(147,51,234,0.5)]">
                    <i class="bi bi-box-arrow-in-right"></i> Masuk
                </a>
            @endauth
        </div>
    </nav>

    {{-- Mobile Menu Dropdown --}}
    <div id="mobileMenu" class="fixed inset-0 bg-black/95 z-40 hidden flex-col items-center justify-center gap-8 text-center transition-opacity duration-300">
        <button id="closeMenuBtn" class="absolute top-6 right-6 text-3xl text-white">
            <i class="bi bi-x"></i>
        </button>

        <a href="#home" class="text-xl font-medium hover:text-primary">HOME</a>
        <a href="#rooms" class="text-xl font-medium hover:text-primary">ROOM AREA</a>
        <a href="#fitur" class="text-xl font-medium hover:text-primary">FASILITAS</a>
        <a href="#games" class="text-xl font-medium hover:text-primary">GAMES</a>
        <a href="#location" class="text-xl font-medium hover:text-primary">LOKASI</a>
        <a href="#kontak" class="text-xl font-medium hover:text-primary">KONTAK</a>

        @auth
            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('home') }}" class="text-xl font-medium text-primary">
                Dashboard
            </a>
        @else
            <a href="{{ route('login') }}" class="text-xl font-medium text-primary">
                Masuk
            </a>
        @endauth
    </div>

    {{-- HERO SECTION --}}
    <section id="home" class="relative min-h-screen flex items-center pt-28 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-black via-black/85 to-black/35 z-0"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_75%_45%,rgba(147,51,234,0.35),transparent_32%)] z-0"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_80%,rgba(59,130,246,0.18),transparent_28%)] z-0"></div>

        <div class="absolute top-40 right-20 w-72 h-72 border border-primary/20 rounded-full blur-[1px] hidden lg:block"></div>
        <div class="absolute bottom-20 left-10 w-32 h-32 bg-primary/20 rounded-full blur-3xl hidden lg:block"></div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                
                {{-- Left Content --}}
                <div data-aos="fade-right">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/15 backdrop-blur-md mb-6">
                        <span class="w-2.5 h-2.5 rounded-full bg-green-400 shadow-[0_0_15px_rgba(74,222,128,0.8)]"></span>
                        <span class="text-sm font-semibold text-white/80">PS4 & PS5 Available • Booking Online</span>
                    </div>

                    <h1 class="text-4xl md:text-6xl lg:text-7xl font-extrabold leading-[1.05] mb-6 tracking-tight">
                        {{ $landing->hero_title ?? 'BOOKING DI RENTAL PS TANPA RIBET' }}
                    </h1>

                    <p class="text-lg md:text-xl text-gray-300 mb-8 max-w-xl leading-relaxed">
                        {{ $landing->hero_subtitle ?? 'Tanpa harus menunggu lama, langsung booking room PS4 dan PS5 secara online.' }}
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 mb-10">
                        @auth
                            <a href="{{ $landing->cta_link ?? route('user.reserve') }}" 
                               class="inline-flex items-center justify-center gap-2 bg-primary hover:bg-purple-800 text-white px-8 py-4 rounded-full font-bold text-lg transition-all duration-300 hover:-translate-y-1 shadow-[0_0_35px_rgba(147,51,234,0.45)]">
                                <i class="bi bi-calendar2-check"></i>
                                {{ $landing->cta_text ?? 'Booking Sekarang' }}
                            </a>
                        @else
                            <a href="{{ route('register') }}" 
                               class="inline-flex items-center justify-center gap-2 bg-primary hover:bg-purple-800 text-white px-8 py-4 rounded-full font-bold text-lg transition-all duration-300 hover:-translate-y-1 shadow-[0_0_35px_rgba(147,51,234,0.45)]">
                                <i class="bi bi-calendar2-check"></i>
                                {{ $landing->cta_text ?? 'Booking Sekarang' }}
                            </a>
                        @endauth

                        <a href="#rooms" 
                           class="inline-flex items-center justify-center gap-2 bg-white/10 hover:bg-white/20 text-white border border-white/15 px-8 py-4 rounded-full font-bold text-lg transition-all duration-300 backdrop-blur-md">
                            <i class="bi bi-door-open"></i>
                            Lihat Room
                        </a>
                    </div>

                    {{-- Quick Info --}}
                    <div class="grid grid-cols-3 gap-3 max-w-xl">
                        <div class="bg-white/10 border border-white/10 rounded-2xl p-4 backdrop-blur-md">
                            <div class="text-2xl font-extrabold text-white">Online</div>
                            <div class="text-xs text-white/60 font-semibold mt-1">Booking</div>
                        </div>

                        <div class="bg-white/10 border border-white/10 rounded-2xl p-4 backdrop-blur-md">
                            <div class="text-2xl font-extrabold text-white">QRIS</div>
                            <div class="text-xs text-white/60 font-semibold mt-1">Payment</div>
                        </div>

                        <div class="bg-white/10 border border-white/10 rounded-2xl p-4 backdrop-blur-md">
                            <div class="text-2xl font-extrabold text-white">Daily</div>
                            <div class="text-xs text-white/60 font-semibold mt-1">Open</div>
                        </div>
                    </div>
                </div>

                {{-- Right Image --}}
                <div class="text-center relative hidden lg:block" data-aos="fade-left">
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="w-[420px] h-[420px] rounded-full bg-primary/25 blur-3xl"></div>
                    </div>

                    <div class="hero-ps-card mx-auto animate-float">
                        @if(isset($landing) && $landing->hero_image)
                            <img src="{{ $imageUrl($landing->hero_image, 'hero') }}"
                                 class="hero-ps-img"
                                 alt="Hero Image"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">

                            <i class="bi bi-playstation hero-ps-icon" style="display: none;"></i>
                        @else
                            <i class="bi bi-playstation hero-ps-icon"></i>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ROOMS SECTION --}}
    <section id="rooms" class="py-20">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-bold mb-4 relative inline-block after:content-[''] after:absolute after:-bottom-3 after:left-1/2 after:-translate-x-1/2 after:w-20 after:h-1 after:bg-primary after:shadow-[0_0_10px_#9333ea]">
                    ROOM AREA
                </h2>
                <p class="text-gray-400 mt-4">Ruangan nyaman dengan fasilitas premium</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @forelse($rooms as $room)
                    <div class="group bg-card border border-white/10 rounded-2xl overflow-hidden hover:border-primary hover:-translate-y-2 transition-all duration-300 shadow-xl" data-aos="flip-left" data-aos-delay="{{ ($loop->index + 1) * 100 }}">
                        <div class="h-64 image-box">
                            @if($room->image_path)
                                <img src="{{ $imageUrl($room->image_path, 'rooms') }}"
                                     alt="{{ $room->title }}"
                                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                                <div class="image-fallback">
                                    <i class="bi bi-controller"></i>
                                </div>
                            @else
                                <div class="image-fallback" style="display: flex;">
                                    <i class="bi bi-controller"></i>
                                </div>
                            @endif
                        </div>

                        <div class="p-6 text-center">
                            <h4 class="text-xl font-bold">{{ $room->title }}</h4>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center text-gray-500">Belum ada preview room.</div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- FACILITIES SECTION --}}
    <section id="fitur" class="py-20">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-bold mb-4 relative inline-block after:content-[''] after:absolute after:-bottom-3 after:left-1/2 after:-translate-x-1/2 after:w-20 after:h-1 after:bg-primary after:shadow-[0_0_10px_#9333ea]">
                    Outlet Facilities
                </h2>
                <p class="text-gray-400 mt-4">Fasilitas lengkap untuk kenyamanan Anda</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @forelse($facilities as $facility)
                    <div class="group bg-card border border-white/10 rounded-2xl overflow-hidden hover:border-primary hover:-translate-y-2 transition-all duration-300 shadow-xl" data-aos="flip-left" data-aos-delay="{{ ($loop->index + 1) * 100 }}">
                        <div class="h-64 image-box">
                            @if($facility->image_path)
                                <img src="{{ $imageUrl($facility->image_path, 'facilities') }}"
                                     alt="{{ $facility->title }}"
                                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                                <div class="image-fallback">
                                    <i class="bi bi-image"></i>
                                </div>
                            @else
                                <div class="image-fallback" style="display: flex;">
                                    <i class="bi bi-image"></i>
                                </div>
                            @endif
                        </div>

                        <div class="p-6 text-center">
                            <h4 class="text-xl font-bold">{{ $facility->title }}</h4>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center text-gray-500">Belum ada data fasilitas.</div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- GAMES SECTION --}}
    <section id="games" class="py-20">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-bold mb-4 relative inline-block after:content-[''] after:absolute after:-bottom-3 after:left-1/2 after:-translate-x-1/2 after:w-20 after:h-1 after:bg-primary after:shadow-[0_0_10px_#9333ea]">
                    Main Game Favoritmu
                </h2>
                <p class="text-gray-400 mt-4">Koleksi game terlengkap untuk pengalaman gaming terbaik</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
                @forelse($games as $game)
                    <div class="group relative h-[350px] bg-card border border-white/10 rounded-2xl overflow-hidden cursor-pointer hover:border-primary hover:-translate-y-2 transition-all duration-300 shadow-xl" data-aos="fade-up" data-aos-delay="{{ ($loop->index + 1) * 100 }}">
                        @if($game->image_path)
                            <img src="{{ $imageUrl($game->image_path, 'games') }}"
                                 alt="{{ $game->title }}"
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                            <div class="image-fallback">
                                <i class="bi bi-controller"></i>
                            </div>
                        @else
                            <div class="image-fallback" style="display: flex;">
                                <i class="bi bi-controller"></i>
                            </div>
                        @endif

                        <div class="absolute inset-0 bg-gradient-to-t from-primary/90 to-transparent translate-y-full group-hover:translate-y-0 transition-transform duration-300 flex items-end justify-center pb-6">
                            <h5 class="text-white font-bold text-center drop-shadow-md">{{ $game->title }}</h5>
                        </div>
                    </div>
                @empty
                    <div class="col-span-6 text-center text-gray-500">Belum ada data game.</div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- LOCATION SECTION --}}
    <section id="location" class="py-20">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-bold mb-4 relative inline-block after:content-[''] after:absolute after:-bottom-3 after:left-1/2 after:-translate-x-1/2 after:w-20 after:h-1 after:bg-primary after:shadow-[0_0_10px_#9333ea]">
                    Outlet Location
                </h2>
                <p class="text-gray-400 mt-4">Temukan kami di lokasi strategis</p>
            </div>
            
            <div class="w-full max-w-5xl mx-auto border border-primary rounded-2xl overflow-hidden shadow-2xl bg-black/60" data-aos="zoom-in">
                <div class="map-frame">
                    {!! $landing->maps_iframe ?? '<iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d247.07843940997563!2d110.42645105847785!3d-7.76275576881377!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a5b004b0b2cd3%3A0x1dd2886db3fe949d!2sBLACK%20ZONE!5e0!3m2!1sen!2sid!4v1768131279902!5m2!1sen!2sid" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>' !!}
                </div>
            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer id="kontak" class="bg-black/90 text-white pt-16 pb-8 border-t border-white/10">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-3 gap-12 mb-12">
                
                {{-- Alamat --}}
                <div data-aos="fade-right">
                    <h5 class="text-xl font-bold text-primary mb-4">Alamat</h5>
                    <p class="text-sm text-gray-300 leading-relaxed">
                        {{ $landing->footer_address ?? 'Jl. Nangka No.189, Sanggrahan, Maguwoharjo, Kec. Depok, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55281' }}
                    </p>
                </div>

                {{-- Kontak --}}
                <div data-aos="fade-up">
                    <h5 class="text-xl font-bold text-primary mb-4">Kontak</h5>

                    <ul class="text-sm text-gray-300 space-y-2">
                        <li class="flex items-center gap-2">
                            <i class="bi bi-telephone-fill"></i>
                            {{ $landing->footer_phone ?? '+62 812-3141-4826' }}
                        </li>

                        <li class="flex items-center gap-2">
                            <i class="bi bi-envelope-fill"></i>
                            {{ $landing->footer_email ?? 'info@rentalps.com' }}
                        </li>
                    </ul>
                </div>

                {{-- Jam Operasional --}}
                <div data-aos="fade-left">
                    <h5 class="text-xl font-bold text-primary mb-4">Jam Operasional</h5>

                    <div class="text-sm text-gray-300 space-y-2">
                        <p>
                            Senin – Jum'at <br>
                            <span class="text-green-400 font-bold">
                                {{ $landing->footer_hours_weekday ?? '10.00-23.00' }}
                            </span>
                        </p>

                        <p>
                            Sabtu - Minggu <br>
                            <span class="text-green-400 font-bold">
                                {{ $landing->footer_hours_weekend ?? '24 jam' }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>

            <hr class="border-white/10 my-8">

            <div class="flex flex-col items-center">
                <div class="flex gap-6 mb-6">
                    <a href="#" class="text-2xl text-white hover:text-primary hover:-translate-y-1 transition">
                        <i class="bi bi-facebook"></i>
                    </a>

                    <a href="#" class="text-2xl text-white hover:text-primary hover:-translate-y-1 transition">
                        <i class="bi bi-instagram"></i>
                    </a>

                    <a href="#" class="text-2xl text-white hover:text-primary hover:-translate-y-1 transition">
                        <i class="bi bi-twitter"></i>
                    </a>

                    <a href="#" class="text-2xl text-white hover:text-primary hover:-translate-y-1 transition">
                        <i class="bi bi-youtube"></i>
                    </a>
                </div>

                <p class="text-sm text-gray-500">
                    © {{ date('Y') }} Rental PS. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    {{-- SCRIPTS --}}
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        AOS.init({
            duration: 800,
            once: true
        });

        const nav = document.getElementById('mainNav');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                nav.classList.add('nav-scrolled');
            } else {
                nav.classList.remove('nav-scrolled');
            }
        });

        const mobileBtn = document.getElementById('mobileMenuBtn');
        const closeBtn = document.getElementById('closeMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');

        mobileBtn.addEventListener('click', () => {
            mobileMenu.classList.remove('hidden');
            mobileMenu.classList.add('flex');
        });

        closeBtn.addEventListener('click', () => {
            mobileMenu.classList.add('hidden');
            mobileMenu.classList.remove('flex');
        });

        document.querySelectorAll('#mobileMenu a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                mobileMenu.classList.remove('flex');
            });
        });
    </script>
</body>
</html>