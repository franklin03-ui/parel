<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #eef2f7;
        }

        /* SIDEBAR */
        .sidebar {
            height: 100vh;
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            background: #0d6efd;
            color: #fff;
            padding-top: 25px;
            border-radius: 0 18px 18px 0;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
        }

        .sidebar .brand {
            font-size: 1.6rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 25px;
            letter-spacing: 1px;
        }

        .sidebar .nav-link {
            color: #e8e8e8;
            font-weight: 500;
            padding: 12px 22px;
            border-radius: 10px;
            margin: 6px 15px;
            transition: all 0.28s ease;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.95rem;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.25);
            color: #fff;
            transform: translateX(5px);
        }

        /* LOGOUT Button */
        .sidebar button.nav-link {
            margin-top: 25px;
            color: #ffe082 !important;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        /* TOPBAR */
        .topbar {
            background: #fff;
            padding: 14px 25px;
            margin-bottom: 20px;
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
        }

        .topbar h4 {
            font-weight: 600;
        }

        .topbar .profile-icon {
            font-size: 1.9rem;
            color: #0d6efd;
        }

        /* CARD BASE STYLE */
        .card {
            border-radius: 18px;
            border: none;
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.07);
            transition: 0.25s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        /* Smooth Scroll */
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body>

    {{-- SIDEBAR --}}
    <div class="sidebar">

        <div class="brand">
            <i class="bi bi-boxes"></i> SIMASET
        </div>

        <a href="{{ url('/dashboard') }}"
            class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <a href="{{ route('tanah.index') }}" class="nav-link {{ request()->is('tanah*') ? 'active' : '' }}">
            <i class="bi bi-globe-americas"></i> Tanah
        </a>

        <a href="{{ route('ruangan.index') }}" class="nav-link {{ request()->is('ruangan*') ? 'active' : '' }}">
            <i class="bi bi-door-open"></i> Ruangan
        </a>

        <a href="{{ route('barang.index') }}" class="nav-link {{ request()->is('barang*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Barang
        </a>

        <a href="{{ url('/bangunan') }}" class="nav-link {{ request()->is('bangunan*') ? 'active' : '' }}">
            <i class="bi bi-building"></i> Bangunan
        </a>

        <a href="{{ url('/kategori') }}" class="nav-link {{ request()->is('kategori*') ? 'active' : '' }}">
            <i class="bi bi-tags"></i> Kategori
        </a>

        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="nav-link text-warning border-0 bg-transparent w-100 text-start">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>

    {{-- MAIN CONTENT --}}
    <div class="main-content">

        {{-- TOPBAR --}}
        <div class="topbar d-flex justify-content-between align-items-center">
            <h4>@yield('title')</h4>
            <i class="bi bi-person-circle profile-icon"></i>
        </div>

        @yield('content')

    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
