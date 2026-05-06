<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #f0f4f8 0%, #e8edf5 100%);
            min-height: 100vh;
        }

        /* Navbar */
        .navbar {
            background: #ffffff !important;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            padding: 0.75rem 1.5rem;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.3rem;
            color: #3b5bdb !important;
            letter-spacing: 0.5px;
        }

        .navbar-brand i {
            margin-right: 6px;
        }

        .nav-link {
            font-weight: 500;
            color: #495057 !important;
            padding: 0.5rem 0.9rem !important;
            border-radius: 8px;
            transition: all 0.2s ease;
            margin: 0 2px;
        }

        .nav-link:hover {
            background-color: #eef2ff;
            color: #3b5bdb !important;
        }

        .nav-link.active {
            background-color: #3b5bdb;
            color: #ffffff !important;
        }

        /* Dropdown */
        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            border-radius: 10px;
        }

        .dropdown-item:hover {
            background-color: #eef2ff;
            color: #3b5bdb;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-md navbar-light sticky-top">
        <div class="container">
            <!-- Brand -->
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="bi bi-hexagon-fill"></i>
                {{ config('app.name', 'Laravel') }}
            </a>

            <!-- Hamburger (mobile) -->
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">

                <!-- Kiri: kosong (brand sudah di kiri) -->
                <ul class="navbar-nav me-auto"></ul>

                <!-- Kanan: menu navigasi -->
                <ul class="navbar-nav align-items-center gap-1">

                    @guest
                        {{-- Tampil saat belum login --}}
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('/') ? 'active' : '' }}"
                               href="{{ url('/') }}">
                                <i class="bi bi-house me-1"></i>Home
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">
                                <i class="bi bi-person-plus me-1"></i>Register
                            </a>
                        </li>
                    @else
                        {{-- Tampil saat sudah login --}}
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('home') ? 'active' : '' }}"
                               href="{{ route('home') }}">
                                <i class="bi bi-house me-1"></i>Home
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('masyarakat*') ? 'active' : '' }}"
                               href="{{ route('masyarakat.index') }}">
                                <i class="bi bi-people me-1"></i>Data Masyarakat
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('kontak') ? 'active' : '' }}"
                               href="#">
                                <i class="bi bi-envelope me-1"></i>Kontak
                            </a>
                        </li>

                        <!-- Dropdown Admin -->
                        <li class="nav-item dropdown ms-2">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2"
                               href="#" role="button" data-bs-toggle="dropdown">
                                <div style="width:32px;height:32px;border-radius:50%;background:#3b5bdb;display:flex;align-items:center;justify-content:center;">
                                    <i class="bi bi-person-fill text-white" style="font-size:1rem;"></i>
                                </div>
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <span class="dropdown-item-text text-muted small px-3 pt-2">
                                        {{ Auth::user()->email }}
                                    </span>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="#">
                                        <i class="bi bi-person me-2"></i>Profil
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                                    </a>
                                </li>
                            </ul>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    @endguest

                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten Halaman -->
    <main class="py-4">
        @yield('content')
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>