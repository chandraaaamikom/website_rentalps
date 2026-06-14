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
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- TAILWIND CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    
    {{-- KONFIGURASI TEMA TAILWIND --}}
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#9333ea', // Warna Ungu Utama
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
        /* Custom Styles untuk hal yang sulit di Tailwind murni */
        body {
            background: url('https://images.unsplash.com/photo-1511512578047-dfb367046420?q=80&w=2071&auto=format&fit=crop') no-repeat center center fixed;
            background-size: cover;
        }
        /* Overlay Hitam */
        body::before {
            content: "";
            position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.85);
            z-index: -1;
        }
        /* Animasi Floating Gambar */
        .animate-float { animation: float 3s ease-in-out infinite; }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-20px); } }
        
        /* Navbar Scrolled State (Tetap perlu sedikit CSS manual untuk transisi JS) */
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
    </style>
</head>
<body class="text-white font-sans antialiased overflow-x-hidden selection:bg-primary selection:text-white">

    {{-- NAVBAR --}}
    <nav id="mainNav" class="fixed top-5 left-1/2 -translate-x-1/2 w-[95%] max-w-[1200px] z-50 transition-all duration-300 bg-[#0f0f0f]/90 backdrop-blur-md border border-primary/20 rounded-xl shadow-2xl px-6 py-3 flex justify-between items-center">
        {{-- Logo --}}
        <a href="#home" class="flex items-center gap-2 text-xl font-bold tracking-widest text-white hover:opacity-80 transition">
            <i class="bi bi-controller text-primary text-2xl"></i>
            <span>Kartel Game Space</span>
        </a>

        {{-- Mobile Menu Button (Hamburger) --}}
        <button id="mobileMenuBtn" class="lg:hidden text-white text-2xl focus:outline-none">
            <i class="bi bi-list"></i>
        </button>

        {{-- Desktop Menu --}}
        <div class="hidden lg:flex items-center gap-8">
            <a href="#home" class="text-sm font-medium text-white/75 hover:text-primary transition">HOME</a>
            <a href="#location" class="text-sm font-medium text-white/75 hover:text-primary transition">LOKASI</a>
            <a href="#fitur" class="text-sm font-medium text-white/75 hover:text-primary transition">FASILITAS</a>
            <a href="#games" class="text-sm font-medium text-white/75 hover:text-primary transition">GAMES</a>
            <a href="#rooms" class="text-sm font-medium text-white/75 hover:text-primary transition">ROOMS</a>
            <a href="#kontak" class="text-sm font-medium text-white/75 hover:text-primary transition">KONTAK</a>
            
            @auth
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('home') }}" class="bg-white/10 border border-white/20 px-5 py-2 rounded-lg text-sm font-medium hover:bg-white/20 transition flex items-center gap-2">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="bg-primary hover:bg-purple-700 px-6 py-2 rounded-lg text-sm font-medium transition flex items-center gap-2 shadow-[0_0_15px_rgba(147,51,234,0.5)]">
                    <i class="bi bi-box-arrow-in-right"></i> Masuk
                </a>
            @endauth
        </div>
    </nav>

    {{-- Mobile Menu Dropdown --}}
    <div id="mobileMenu" class="fixed inset-0 bg-black/95 z-40 hidden flex-col items-center justify-center gap-8 text-center transition-opacity duration-300">
        <button id="closeMenuBtn" class="absolute top-6 right-6 text-3xl text-white"><i class="bi bi-x"></i></button>
        <a href="#home" class="text-xl font-medium hover:text-primary">HOME</a>
        <a href="#location" class="text-xl font-medium hover:text-primary">LOKASI</a>
        <a href="#fitur" class="text-xl font-medium hover:text-primary">FASILITAS</a>
        <a href="#games" class="text-xl font-medium hover:text-primary">GAMES</a>
        <a href="#rooms" class="text-xl font-medium hover:text-primary">ROOMS</a>
        <a href="#kontak" class="text-xl font-medium hover:text-primary">KONTAK</a>
        @auth
            <a href="{{ route('home') }}" class="text-xl font-medium text-primary">Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="text-xl font-medium text-primary">Masuk</a>
        @endauth
    </div>

    {{-- HERO SECTION --}}
    <section id="home" class="relative min-h-screen flex items-center pt-20">
        <div class="container mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                {{-- Left Content --}}
                <div data-aos="fade-right">
                    <h1 class="text-4xl md:text-6xl font-extrabold leading-tight mb-6 drop-shadow-[0_0_20px_rgba(147,51,234,0.5)]">
                        {{ $landing->hero_title ?? 'BOOKING Di Kartel Game Space TANPA RIBET' }}
                    </h1>
                    <p class="text-lg md:text-xl text-gray-300 mb-8 max-w-lg">
                        {{ $landing->hero_subtitle ?? 'Tanpa harus menunggu lama langsung booking di Kartel Game Space tersedia ps 4 dan 5' }}
                    </p>
                    
                    @auth
                        <a href="{{ $landing->cta_link ?? route('user.reserve') }}" class="inline-block bg-primary hover:bg-purple-800 text-white px-8 py-4 rounded-full font-semibold text-lg transition-all duration-300 hover:-translate-y-1 shadow-[0_0_30px_rgba(147,51,234,0.4)]">
                            {{ $landing->cta_text ?? 'Booking Sekarang' }}
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="inline-block bg-primary hover:bg-purple-800 text-white px-8 py-4 rounded-full font-semibold text-lg transition-all duration-300 hover:-translate-y-1 shadow-[0_0_30px_rgba(147,51,234,0.4)]">
                            {{ $landing->cta_text ?? 'Booking Sekarang' }}
                        </a>
                    @endauth
                </div>

                {{-- Right Image --}}
                <div class="text-center relative" data-aos="fade-left">
                    @if(isset($landing) && $landing->hero_image)
                        <img src="{{ asset('storage/' . $landing->hero_image) }}" 
                             class="animate-float w-full max-w-lg mx-auto drop-shadow-[0_0_30px_rgba(147,51,234,0.5)]" 
                             alt="Hero Image">
                    @else
                        <i class="bi bi-playstation animate-float text-[200px] md:text-[300px] text-white drop-shadow-[0_0_50px_rgba(147,51,234,0.5)]"></i>
                    @endif
                </div>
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
            
            <div class="w-full max-w-4xl mx-auto border border-primary rounded-2xl overflow-hidden shadow-2xl" data-aos="zoom-in">
                <div class="aspect-video w-full">
                    {!! $landing->maps_iframe ?? '<iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d247.07843940997563!2d110.42645105847785!3d-7.76275576881377!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a5b004b0b2cd3%3A0x1dd2886db3fe949d!2sBLACK%20ZONE!5e0!3m2!1sen!2sid!4v1768131279902!5m2!1sen!2sid" width="100%" height="100%" style="border:0;" allowfullscreen loading="lazy"></iframe>' !!}
                </div>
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
                        <div class="h-64 overflow-hidden bg-[#2a2a2a]">
                            <img src="{{ asset('storage/' . $facility->image_path) }}" alt="{{ $facility->title }}" 
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                 onerror="this.src='https://via.placeholder.com/600x400?text={{ $facility->title }}'">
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
                    <div class="group relative h-[350px] bg-card border border-white/10 rounded-2xl overflow-hidden cursor-pointer hover:border-primary hover:-translate-y-2 transition-all duration-300 shadow-xl" 
                         data-aos="fade-up" data-aos-delay="{{ ($loop->index + 1) * 100 }}">
                        <img src="{{ asset('storage/' . $game->image_path) }}" alt="{{ $game->title }}" 
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                             onerror="this.src='https://via.placeholder.com/300x400?text={{ $game->title }}'">
                        {{-- Hover Overlay --}}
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
                        <div class="h-64 overflow-hidden bg-[#2a2a2a]">
                            <img src="{{ asset('storage/' . $room->image_path) }}" alt="{{ $room->title }}" 
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                 onerror="this.src='https://via.placeholder.com/600x400?text={{ $room->title }}'">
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
                        <li class="flex items-center gap-2"><i class="bi bi-telephone-fill"></i> {{ $landing->footer_phone ?? '+62 812-3141-4826' }}</li>
                        <li class="flex items-center gap-2"><i class="bi bi-envelope-fill"></i> {{ $landing->footer_email ?? 'info@rentalps.com' }}</li>
                    </ul>
                </div>

                {{-- Jam Operasional --}}
                <div data-aos="fade-left">
                    <h5 class="text-xl font-bold text-primary mb-4">Jam Operasional</h5>
                    <div class="text-sm text-gray-300 space-y-2">
                        <p>Senin – Jum'at <br> <span class="text-green-400 font-bold">{{ $landing->footer_hours_weekday ?? '10.00-23.00' }}</span></p>
                        <p>Sabtu - Minggu <br> <span class="text-green-400 font-bold">{{ $landing->footer_hours_weekend ?? '24 jam' }}</span></p>
                    </div>
                </div>
            </div>

            <hr class="border-white/10 my-8">

            <div class="flex flex-col items-center">
                <div class="flex gap-6 mb-6">
                    <a href="#" class="text-2xl text-white hover:text-primary hover:-translate-y-1 transition"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-2xl text-white hover:text-primary hover:-translate-y-1 transition"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-2xl text-white hover:text-primary hover:-translate-y-1 transition"><i class="bi bi-twitter"></i></a>
                    <a href="#" class="text-2xl text-white hover:text-primary hover:-translate-y-1 transition"><i class="bi bi-youtube"></i></a>
                </div>
                <p class="text-sm text-gray-500">© {{ date('Y') }} Rental PS. All rights reserved.</p>
            </div>
        </div>
    </footer>

    {{-- SCRIPTS --}}
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });

        // Navbar Scroll Effect
        const nav = document.getElementById('mainNav');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                nav.classList.add('nav-scrolled');
                nav.classList.remove('top-5', 'w-[95%]', 'rounded-xl'); // Remove floating styles
            } else {
                nav.classList.remove('nav-scrolled');
                nav.classList.add('top-5', 'w-[95%]', 'rounded-xl'); // Restore floating styles
            }
        });

        // Mobile Menu Toggle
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

        // Close menu when link clicked
        document.querySelectorAll('#mobileMenu a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                mobileMenu.classList.remove('flex');
            });
        });
    </script>
</body>
</html>