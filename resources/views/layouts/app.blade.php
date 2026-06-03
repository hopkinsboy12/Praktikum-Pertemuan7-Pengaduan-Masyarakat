<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - Admin</title>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* ================================
           ROOT VARIABLES — Tema Merah
        ================================ */
        :root {
            --primary: #DC2626;
            --primary-hover: #B91C1C;
            --sidebar-bg: #7f1d1d;
            --sidebar-top: #991B1B;
            --sidebar-w: 260px;
            --bg: #F8FAFC;
            --card-bg: #FFFFFF;
            --text: #1F2937;
            --text-muted: #6B7280;
            --border: #E5E7EB;
            --shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            --radius: 12px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            overflow-x: hidden;
        }

        /* ================================
           SIDEBAR
        ================================ */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            z-index: 1000;
            transition: transform 0.3s ease;
            overflow-y: auto;
        }

        /* Profil Admin di atas sidebar */
        .sidebar-profile {
            background: var(--sidebar-top);
            padding: 28px 20px 24px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-profile .avatar {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            border: 3px solid rgba(255, 255, 255, 0.3);
        }

        .sidebar-profile .avatar i {
            font-size: 2rem;
            color: #ffffff;
        }

        .sidebar-profile h6 {
            color: #ffffff;
            font-weight: 700;
            margin: 0 0 2px;
            font-size: 0.95rem;
        }

        .sidebar-profile small {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.75rem;
        }

        /* Menu label */
        .sidebar-label {
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            padding: 18px 20px 6px;
        }

        /* Menu item */
        .sidebar-menu {
            list-style: none;
            padding: 0 10px;
            margin: 0;
        }

        .sidebar-menu li a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 8px;
            color: rgba(255, 255, 255, 0.75);
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
            transition: all 0.2s ease;
            margin-bottom: 2px;
        }

        .sidebar-menu li a i {
            font-size: 1.05rem;
            width: 20px;
            text-align: center;
        }

        .sidebar-menu li a:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
        }

        .sidebar-menu li a.active {
            background: var(--primary);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.4);
        }

        /* Garis pemisah */
        .sidebar-divider {
            border-color: rgba(255, 255, 255, 0.1);
            margin: 10px 20px;
        }

        /* Tombol logout di bawah sidebar */
        .sidebar-footer {
            margin-top: auto;
            padding: 16px 10px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-footer a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 8px;
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            font-size: 0.88rem;
            transition: all 0.2s ease;
        }

        .sidebar-footer a:hover {
            background: rgba(220, 38, 38, 0.3);
            color: #ffffff;
        }

        /* ================================
           MAIN CONTENT
        ================================ */
        .main-wrapper {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Topbar tipis di atas konten */
        .topbar {
            background: var(--card-bg);
            border-bottom: 1px solid var(--border);
            padding: 0 28px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: var(--shadow);
        }

        .topbar-title {
            font-weight: 700;
            font-size: 1rem;
            color: var(--text);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .topbar-user .user-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .topbar-user .user-avatar i {
            color: white;
            font-size: 0.9rem;
        }

        /* Konten halaman */
        .page-content {
            padding: 28px;
            flex: 1;
        }

        /* ================================
           CARD
        ================================ */
        .card {
            border: none !important;
            border-radius: var(--radius) !important;
            box-shadow: var(--shadow) !important;
        }

        .card-header {
            background: var(--card-bg) !important;
            border-bottom: 1px solid var(--border) !important;
            padding: 16px 20px !important;
            font-weight: 600;
            border-radius: var(--radius) var(--radius) 0 0 !important;
        }

        /* ================================
           TOMBOL
        ================================ */
        .btn-primary {
            background: var(--primary) !important;
            border-color: var(--primary) !important;
        }

        .btn-primary:hover {
            background: var(--primary-hover) !important;
            border-color: var(--primary-hover) !important;
        }

        /* ================================
           TABEL
        ================================ */
        .table thead tr th {
            background-color: var(--primary) !important;
            color: #ffffff !important;
            font-weight: 600;
            border: none !important;
            padding: 12px 16px !important;
        }

        .table tbody tr {
            transition: background 0.15s;
        }

        .table tbody tr:hover {
            background: #fef2f2;
        }

        .table td {
            padding: 12px 16px !important;
            vertical-align: middle !important;
            border-color: var(--border) !important;
        }

        /* ================================
           BADGE STATUS
        ================================ */
        .badge-menunggu {
            background: #FEE2E2;
            color: #DC2626;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-diproses {
            background: #FEF9C3;
            color: #CA8A04;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-selesai {
            background: #DCFCE7;
            color: #16A34A;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* ================================
           FORM
        ================================ */
        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.15);
        }

        /* ================================
           PAGINATION
        ================================ */
        .pagination .page-link {
            color: var(--primary);
            border-radius: 8px !important;
            margin: 0 2px;
            border: 1px solid var(--border);
        }

        .pagination .page-item.active .page-link {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        /* ================================
           RESPONSIVE — Mobile
        ================================ */
        .sidebar-toggle {
            display: none;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-wrapper {
                margin-left: 0;
            }

            .sidebar-toggle {
                display: block;
            }

            .page-content {
                padding: 16px;
            }
        }
    </style>
</head>

<body>

    {{-- ================================
    SIDEBAR
    ================================ --}}
    <div class="sidebar" id="sidebar">

        {{-- Profil Admin --}}
        <div class="sidebar-profile">
            <div class="avatar">
                <i class="bi bi-person-fill"></i>
            </div>
            <h6>{{ Auth::check() ? Auth::user()->name : 'Admin' }}</h6>
            <small>Administrator</small>
        </div>

        {{-- Menu Utama --}}
        <div class="sidebar-label">Menu Utama</div>
        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('masyarakat.index') }}"
                    class="{{ request()->routeIs('masyarakat.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Data Masyarakat
                </a>
            </li>
            <li>
                <a href="{{ route('pengaduan.index') }}"
                    class="{{ request()->routeIs('pengaduan.*') ? 'active' : '' }}">
                    <i class="bi bi-chat-left-text"></i> Pengaduan
                </a>
            </li>
        </ul>

        <hr class="sidebar-divider">

        {{-- Menu Lainnya --}}
        <div class="sidebar-label">Lainnya</div>
        <ul class="sidebar-menu">
            <li>
                <a href="#" class="{{ request()->routeIs('profil') ? 'active' : '' }}">
                    <i class="bi bi-person"></i> Profil
                </a>
            </li>
            <li>
                <a href="#" class="{{ request()->routeIs('kontak') ? 'active' : '' }}">
                    <i class="bi bi-envelope"></i> Kontak
                </a>
            </li>
        </ul>

        {{-- Logout di bawah sidebar --}}
        <div class="sidebar-footer">
            <a href="{{ route('logout') }}"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-left"></i> Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>

    </div>

    {{-- ================================
    MAIN WRAPPER
    ================================ --}}
    <div class="main-wrapper">

        {{-- Topbar --}}
        <div class="topbar">
            <div class="d-flex align-items-center gap-3">
                {{-- Tombol toggle sidebar (mobile) --}}
                <button class="btn btn-sm sidebar-toggle border-0 p-1"
                    onclick="document.getElementById('sidebar').classList.toggle('show')">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <span class="topbar-title">
                    @yield('page-title', config('app.name'))
                </span>
            </div>

            <div class="topbar-right">
                <div class="topbar-user">
                    <div class="user-avatar">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <span>{{ Auth::check() ? Auth::user()->name : 'Admin' }}</span>
                </div>
            </div>
        </div>

        {{-- Konten Halaman --}}
        <div class="page-content">
            @yield('content')
        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Tutup sidebar saat klik di luar (mobile) --}}
    <script>
        document.addEventListener('click', function (e) {
            const sidebar = document.getElementById('sidebar');
            const toggle = document.querySelector('.sidebar-toggle');
            if (
                window.innerWidth <= 768 &&
                sidebar.classList.contains('show') &&
                !sidebar.contains(e.target) &&
                !toggle.contains(e.target)
            ) {
                sidebar.classList.remove('show');
            }
        });
    </script>

</body>

</html>