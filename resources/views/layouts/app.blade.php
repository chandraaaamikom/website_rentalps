<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Rental PS')</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --admin-dark: #1f2428;
            --admin-sidebar: #2d2867;
            --admin-sidebar-soft: #373173;
            --admin-purple: #7e22ce;
            --admin-purple-light: #a855f7;
            --admin-bg: #f8fafc;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f8fafc;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #0f172a;
        }

        a {
            text-decoration: none;
        }

        /* =========================
           ADMIN LAYOUT
        ========================== */

        .admin-topbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 68px;
            background: var(--admin-dark);
            color: #ffffff;
            z-index: 1050;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 22px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.18);
        }

        .admin-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #ffffff;
            font-size: 22px;
            font-weight: 800;
        }

        .admin-brand:hover {
            color: #ffffff;
        }

        .admin-top-actions {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .admin-top-link {
            color: rgba(255, 255, 255, 0.72);
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .admin-top-link:hover {
            color: #ffffff;
        }

        .admin-user-btn {
            color: rgba(255, 255, 255, 0.75);
            background: transparent;
            border: 0;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .admin-user-btn:hover {
            color: #ffffff;
        }

        .admin-sidebar {
            position: fixed;
            top: 68px;
            left: 0;
            bottom: 0;
            width: 290px;
            background: var(--admin-sidebar);
            color: #ffffff;
            z-index: 1040;
            padding: 22px 14px;
            overflow-y: auto;
        }

        .admin-menu {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .admin-menu-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 15px 20px;
            color: rgba(255, 255, 255, 0.86);
            border-radius: 10px;
            font-size: 17px;
            font-weight: 600;
            transition: 0.2s ease;
        }

        .admin-menu-link i {
            font-size: 18px;
            width: 22px;
            text-align: center;
        }

        .admin-menu-link:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
        }

        .admin-menu-link.active {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
        }

        .admin-main {
            margin-left: 290px;
            padding-top: 68px;
            min-height: 100vh;
            background: var(--admin-bg);
        }

        .admin-main-inner {
            padding: 28px 32px;
        }

        /* =========================
           PUBLIC USER LAYOUT
        ========================== */

        .public-navbar {
            background: #1f2428;
            min-height: 68px;
            display: flex;
            align-items: center;
            padding: 0 22px;
            color: white;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.14);
        }

        .public-brand {
            color: white;
            font-size: 22px;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .public-brand:hover {
            color: white;
        }

        .public-nav-link {
            color: rgba(255, 255, 255, 0.75);
            font-weight: 600;
        }

        .public-nav-link:hover {
            color: #ffffff;
        }

        .public-content {
            min-height: calc(100vh - 68px);
        }

        @media (max-width: 992px) {
            .admin-sidebar {
                position: static;
                width: 100%;
                height: auto;
                margin-top: 68px;
            }

            .admin-topbar {
                position: fixed;
            }

            .admin-main {
                margin-left: 0;
                padding-top: 0;
            }

            .admin-main-inner {
                padding: 20px 14px;
            }

            .admin-top-actions {
                gap: 10px;
            }

            .admin-top-link span {
                display: none;
            }
        }
    </style>

    @stack('styles')
</head>

@php
    $isAdminArea = request()->routeIs('admin.*') || request()->is('admin/*');

    $adminMenus = [
        [
            'label' => 'Dashboard',
            'icon' => 'bi-speedometer2',
            'route' => 'admin.dashboard',
            'active' => 'admin.dashboard',
        ],
        [
            'label' => 'Bookings',
            'icon' => 'bi-calendar-check',
            'route' => 'admin.bookings.index',
            'active' => 'admin.bookings.*',
        ],
        [
            'label' => 'Paket Harga',
            'icon' => 'bi-tags',
            'route' => 'admin.packages.index',
            'active' => 'admin.packages.*',
        ],
        [
            'label' => 'Tipe Room',
            'icon' => 'bi-collection',
            'route' => 'admin.room-types.index',
            'active' => 'admin.room-types.*',
        ],
        [
            'label' => 'Rooms',
            'icon' => 'bi-door-open',
            'route' => 'admin.rooms.index',
            'active' => 'admin.rooms.*',
        ],
        [
            'label' => 'Users',
            'icon' => 'bi-people',
            'route' => 'admin.users.index',
            'active' => 'admin.users.*',
        ],
        [
            'label' => 'Contacts',
            'icon' => 'bi-envelope',
            'route' => 'admin.contacts.index',
            'active' => 'admin.contacts.*',
        ],
    ];
@endphp

<body>

@if($isAdminArea)

    {{-- ADMIN TOPBAR --}}
    <nav class="admin-topbar">
        <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin/dashboard') }}" class="admin-brand">
            <i class="bi bi-shield-check"></i>
            <span>Admin Panel</span>
        </a>

        <div class="admin-top-actions">
            @if(Route::has('home'))
                <a href="{{ route('home') }}" class="admin-top-link">
                    <i class="bi bi-box-arrow-up-right"></i>
                    <span>Lihat Website</span>
                </a>
            @else
                <a href="{{ url('/') }}" class="admin-top-link">
                    <i class="bi bi-box-arrow-up-right"></i>
                    <span>Lihat Website</span>
                </a>
            @endif

            <div class="dropdown">
                <button class="admin-user-btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle"></i>
                    {{ auth()->user()->name ?? 'Admin Rental' }}
                </button>

                <ul class="dropdown-menu dropdown-menu-end">
                    @if(Route::has('logout'))
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    @else
                        <li>
                            <a href="{{ url('/') }}" class="dropdown-item">
                                <i class="bi bi-house me-2"></i> Kembali ke Website
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    {{-- ADMIN SIDEBAR --}}
    <aside class="admin-sidebar">
        <div class="admin-menu">
            @foreach($adminMenus as $menu)
                @if(Route::has($menu['route']))
                    <a href="{{ route($menu['route']) }}"
                       class="admin-menu-link {{ request()->routeIs($menu['active']) ? 'active' : '' }}">
                        <i class="bi {{ $menu['icon'] }}"></i>
                        <span>{{ $menu['label'] }}</span>
                    </a>
                @endif
            @endforeach
        </div>
    </aside>

    {{-- ADMIN CONTENT --}}
    <main class="admin-main">
        <div class="admin-main-inner">
            @yield('content')
        </div>
    </main>

@else

    {{-- PUBLIC NAVBAR --}}
    <nav class="public-navbar">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <a href="{{ Route::has('home') ? route('home') : url('/') }}" class="public-brand">
                <i class="bi bi-controller"></i>
                <span>Rental PS</span>
            </a>

            <div class="d-flex align-items-center gap-3">
                @auth
                    @if(Route::has('user.reserve'))
                        <a href="{{ route('user.reserve') }}" class="public-nav-link">Booking</a>
                    @endif

                    @if(Route::has('user.history'))
                        <a href="{{ route('user.history') }}" class="public-nav-link">History</a>
                    @endif

                    @if(Route::has('user.contact'))
                        <a href="{{ route('user.contact') }}" class="public-nav-link">Contact</a>
                    @endif

                    <div class="dropdown">
                        <button class="btn btn-sm text-white dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i>
                            {{ auth()->user()->name ?? 'User' }}
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end">
                            @if(Route::has('logout'))
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            Logout
                                        </button>
                                    </form>
                                </li>
                            @endif
                        </ul>
                    </div>
                @else
                    @if(Route::has('login'))
                        <a href="{{ route('login') }}" class="public-nav-link">Login</a>
                    @endif

                    @if(Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-sm btn-light rounded-pill px-3 fw-bold">
                            Register
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    <main class="public-content">
        @yield('content')
    </main>

@endif

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')
</body>
</html>