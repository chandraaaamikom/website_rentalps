<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - Rental PS')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --admin-dark: #1f2428;
            --admin-sidebar: #2d2867;
            --admin-sidebar-active: rgba(255, 255, 255, 0.14);
            --admin-bg: #f8fafc;
            --admin-purple: #7e22ce;
            --admin-purple-dark: #1b102d;
            --admin-purple-soft: #8b2dde;
            --admin-text: #0f172a;
            --admin-muted: #64748b;
            --admin-border: #e5e7eb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--admin-bg);
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: var(--admin-text);
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        .admin-topbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 74px;
            background: var(--admin-dark);
            color: white;
            z-index: 1050;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.22);
        }

        .admin-brand {
            color: white;
            font-size: 24px;
            font-weight: 900;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .admin-brand:hover {
            color: white;
        }

        .admin-brand i {
            font-size: 25px;
        }

        .admin-top-actions {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .admin-top-link {
            color: rgba(255, 255, 255, 0.72);
            font-size: 16px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .admin-top-link:hover {
            color: white;
        }

        .admin-user-btn {
            border: 0;
            background: transparent;
            color: rgba(255, 255, 255, 0.78);
            font-size: 16px;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0;
        }

        .admin-user-btn:hover {
            color: white;
        }

        .admin-sidebar {
            position: fixed;
            top: 74px;
            left: 0;
            bottom: 0;
            width: 300px;
            background: var(--admin-sidebar);
            z-index: 1040;
            padding: 30px 18px;
            overflow-y: auto;
        }

        .admin-menu {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .admin-menu-link {
            color: rgba(255, 255, 255, 0.88);
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px 22px;
            border-radius: 11px;
            font-size: 18px;
            font-weight: 750;
            transition: 0.2s ease;
        }

        .admin-menu-link i {
            width: 22px;
            font-size: 20px;
            text-align: center;
        }

        .admin-menu-link:hover {
            background: rgba(255, 255, 255, 0.08);
            color: white;
        }

        .admin-menu-link.active {
            background: var(--admin-sidebar-active);
            color: white;
        }

        .admin-main {
            min-height: 100vh;
            margin-left: 300px;
            padding-top: 74px;
            background: var(--admin-bg);
        }

        .admin-content {
            width: 100%;
            max-width: 1500px;
            margin: 0 auto;
            padding: 48px 52px;
        }

        .admin-page-header {
            background: linear-gradient(135deg, #171127 0%, #7e22ce 70%, #9333ea 100%);
            border-radius: 24px;
            color: white;
            padding: 34px 38px;
            margin-bottom: 28px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 18px 42px rgba(126, 34, 206, 0.16);
        }

        .admin-page-header::after {
            content: "";
            position: absolute;
            right: -40px;
            top: -70px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.13);
        }

        .admin-page-header h1,
        .admin-page-header h2 {
            position: relative;
            z-index: 2;
            margin: 0;
            font-size: 34px;
            font-weight: 900;
            letter-spacing: -0.04em;
        }

        .admin-page-header p {
            position: relative;
            z-index: 2;
            margin: 8px 0 0;
            color: rgba(255, 255, 255, 0.7);
            font-size: 17px;
        }

        .admin-card {
            border: 0;
            border-radius: 22px;
            background: white;
            box-shadow: 0 12px 36px rgba(15, 23, 42, 0.08);
        }

        .admin-btn-purple {
            background: var(--admin-purple);
            border-color: var(--admin-purple);
            color: white;
            border-radius: 999px;
            font-weight: 800;
        }

        .admin-btn-purple:hover {
            background: #6b21a8;
            border-color: #6b21a8;
            color: white;
        }

        .btn-rounded {
            border-radius: 999px;
            font-weight: 800;
        }

        @media (max-width: 992px) {
            .admin-sidebar {
                width: 100%;
                position: static;
                padding: 18px;
                margin-top: 74px;
            }

            .admin-main {
                margin-left: 0;
                padding-top: 0;
            }

            .admin-content {
                padding: 24px 16px;
            }

            .admin-top-link span {
                display: none;
            }

            .admin-menu-link {
                font-size: 16px;
                padding: 14px 18px;
            }
        }
    </style>

    @stack('styles')
</head>

@php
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

    <nav class="admin-topbar">
        <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin/dashboard') }}" class="admin-brand">
            <i class="bi bi-shield-check"></i>
            <span>Admin Panel</span>
        </a>

        <div class="admin-top-actions">
            <a href="{{ url('/') }}" target="_blank" class="text-decoration-none text-white-50 fw-bold d-flex align-items-center gap-2">
    <i class="bi bi-box-arrow-up-right"></i>
    Lihat Website
</a>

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

    <main class="admin-main">
        <div class="admin-content">
            @yield('content')
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>
</html>