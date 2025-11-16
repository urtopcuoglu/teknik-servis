<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Yönetim Paneli') - Teknik Servis</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-purple: #362c68;
            --secondary-purple: #2c2262;
            --accent-red: #e1161c;
            --white: #ffffff;
            --sidebar-width: 250px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #f5f5f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background-color: var(--primary-purple);
            padding: 0;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
            overflow-y: auto;
            z-index: 1000;
        }

        .sidebar-header {
            background-color: var(--secondary-purple);
            padding: 1.5rem 1rem;
            text-align: center;
            border-bottom: 2px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-header h4 {
            color: var(--white);
            margin: 0;
            font-size: 1.2rem;
            font-weight: bold;
        }

        .sidebar-menu {
            list-style: none;
            padding: 1rem 0;
        }

        .sidebar-menu .menu-item {
            margin: 0;
        }

        .sidebar-menu .menu-link {
            display: flex;
            align-items: center;
            padding: 1rem 1.5rem;
            color: var(--white);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .sidebar-menu .menu-link:hover {
            background-color: var(--secondary-purple);
            border-left-color: var(--accent-red);
        }

        .sidebar-menu .menu-link.active {
            background-color: var(--secondary-purple);
            border-left-color: var(--accent-red);
        }

        .sidebar-menu .menu-link i {
            margin-right: 0.75rem;
            font-size: 1.1rem;
        }

        /* Top Bar Styles */
        .top-bar {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: 60px;
            background-color: var(--white);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 2rem;
            z-index: 999;
        }

        .top-bar-user {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-info {
            color: var(--primary-purple);
            font-weight: 500;
        }

        .btn-logout {
            background-color: var(--accent-red) !important;
            color: var(--white) !important;
            border: none !important;
            padding: 0.5rem 1.5rem;
            border-radius: 4px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            background-color: #c41319 !important;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(225, 22, 28, 0.3);
        }

        /* Main Content Area */
        .main-content {
            margin-left: var(--sidebar-width);
            margin-top: 60px;
            padding: 2rem;
            min-height: calc(100vh - 60px);
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .top-bar {
                left: 0;
            }

            .main-content {
                margin-left: 0;
            }

            .mobile-toggle {
                display: block !important;
            }
        }

        .mobile-toggle {
            display: none;
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: var(--primary-purple);
            color: var(--white);
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            font-size: 1.5rem;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            z-index: 1001;
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Left Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h4>Teknik Servis<br/>Yönetim Paneli</h4>
        </div>
        <ul class="sidebar-menu">
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                   href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-house-door"></i>
                    <span>Anasayfa</span>
                </a>
            </li>
            @if (Route::has('admin.products.index'))
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"
                   href="{{ route('admin.products.index') }}">
                    <i class="bi bi-box-seam"></i>
                    <span>Ürünler</span>
                </a>
            </li>
            @endif
            @if (Route::has('admin.categories.index'))
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
                   href="{{ route('admin.categories.index') }}">
                    <i class="bi bi-grid"></i>
                    <span>Kategoriler</span>
                </a>
            </li>
            @endif
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}" href="{{ route('admin.customers.index') }}">
                    <i class="bi bi-people-fill"></i>
                    <span>Müşteriler</span>
                </a>
            </li>
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('admin.staff.*') ? 'active' : '' }}" href="{{ route('admin.staff.index') }}">
                    <i class="bi bi-people"></i>
                    <span>Personel</span>
                </a>
            </li>
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('admin.service.*') ? 'active' : '' }}" href="{{ route('admin.service.index') }}">
                    <i class="bi bi-tools"></i>
                    <span>Teknik Servis</span>
                </a>
            </li>
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}" href="{{ route('admin.contacts.index') }}">
                    <i class="bi bi-journal-bookmark"></i>
                    <span>Rehber</span>
                </a>
            </li>
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('admin.sales.*') ? 'active' : '' }}" href="{{ route('admin.sales.index') }}">
                    <i class="bi bi-currency-lira"></i>
                    <span>Satışlar</span>
                </a>
            </li>
        </ul>
    </aside>

    <!-- Top Bar -->
    <header class="top-bar">
        <div class="top-bar-user">
            <span class="user-info">
                <i class="bi bi-person-circle"></i>
                <strong>Admin:</strong> {{ auth()->user()->name ?? 'Kullanıcı' }}
            </span>
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button class="btn btn-logout">
                    <i class="bi bi-box-arrow-right"></i> Çıkış
                </button>
            </form>
        </div>
    </header>

    <!-- Mobile Toggle Button -->
    <button class="mobile-toggle" id="mobileToggle">
        <i class="bi bi-list"></i>
    </button>

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Mobile sidebar toggle
    document.getElementById('mobileToggle')?.addEventListener('click', function() {
        document.getElementById('sidebar').classList.toggle('show');
    });

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(event) {
        const sidebar = document.getElementById('sidebar');
        const toggle = document.getElementById('mobileToggle');

        if (window.innerWidth <= 768) {
            if (!sidebar.contains(event.target) && !toggle.contains(event.target)) {
                sidebar.classList.remove('show');
            }
        }
    });
</script>
@stack('scripts')
</body>
</html>
