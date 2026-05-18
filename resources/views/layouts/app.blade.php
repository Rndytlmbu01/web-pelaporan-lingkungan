<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pelaporan Lingkungan')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- Leaflet CSS -->
    <link rel="stylesheet"
          href="https://unpkg.com/leaflet/dist/leaflet.css" />

    <style>
        body {
            background: #f5f6fa;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: linear-gradient(180deg, #0f5132, #198754);
            position: fixed;
            top: 0;
            left: 0;
            color: white;
            z-index: 1000;
            display: flex;
            flex-direction: column;
        }

        .sidebar .brand {
            padding: 24px;
            font-size: 28px;
            font-weight: 700;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            line-height: 1.3;
        }

        .sidebar nav {
            display: flex;
            flex-direction: column;
            flex: 1;
            padding-top: 12px;
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.9);
            padding: 14px 24px;
            border-radius: 10px;
            margin: 4px 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            transition: 0.2s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.15);
            color: white;
        }

        /* Profil di sidebar */
        .sidebar-profile {
            margin-top: auto;
            padding: 0 12px 12px;
        }

        .profile-box {
            background: rgba(255,255,255,0.12);
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 12px;
        }

        /* Main content */
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
        }

        .topbar {
            background: white;
            padding: 18px 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .content {
            padding: 30px;
        }

        /* Card */
        .card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.06);
        }

        /* Leaflet */
        #map {
            width: 100%;
            min-height: 400px;
            z-index: 1;
        }

        .leaflet-container {
            z-index: 1;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
            }

            .content {
                padding: 20px;
            }

            .topbar {
                padding: 15px 20px;
            }

            .sidebar .brand {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Brand -->
        <div class="brand">
            Pelaporan Lingkungan
        </div>

        <!-- Navigation -->
        <nav>
            @if(auth()->check() && auth()->user()->role == 'admin')
                <!-- Menu Admin -->
                <a href="{{ route('admin.index') }}"
                   class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    Dashboard Admin
                </a>

                <a href="{{ route('profile.index') }}"
                   class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <i class="bi bi-person"></i>
                    Profil Saya
                </a>
            @else
                <!-- Menu User -->
                <a href="{{ route('dashboard.index') }}"
                class="nav-link {{ request()->routeIs('dashboard.*') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    Dashboard
                </a>

                <a href="{{ route('laporan.index') }}"
                class="nav-link {{ request()->routeIs('laporan.index') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text"></i>
                    Data Laporan
                </a>

                <a href="{{ route('laporan.create') }}"
                class="nav-link {{ request()->routeIs('laporan.create') ? 'active' : '' }}">
                    <i class="bi bi-plus-circle"></i>
                    Tambah Laporan
                </a>

                <a href="{{ route('profile.index') }}"
                class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <i class="bi bi-person"></i>
                    Profil Saya
                </a>
            @endif

            <!-- Profil Ringkas + Logout -->
            <div class="sidebar-profile">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="btn btn-danger w-100 rounded-3">
                        <i class="bi bi-box-arrow-right"></i>
                        Logout
                    </button>
                </form>
            </div>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">

        <!-- Topbar -->
        <div class="topbar d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">@yield('title')</h5>

            <span class="text-muted">
                Selamat datang, {{ auth()->user()->name ?? 'User' }}
            </span>
        </div>

        <!-- Page Content -->
        <div class="content">
            @yield('content')
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Additional Scripts -->
    @stack('scripts')

</body>
</html>