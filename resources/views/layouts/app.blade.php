<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title') - SIMASET</title>

{{-- Bootstrap --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

{{-- Icons --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
/* DARK MODE HITAM */
body {
    font-family: 'Poppins', sans-serif;
    background-color: #0d0d0d;
    color: #f5f5f5;
    transition: all 0.3s;
}

/* TOP NAVBAR */
.navbar-top {
    background-color: #1a1a1a;
    padding: 0.5rem 1rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.5);
}

.navbar-top .navbar-brand,
.navbar-top .nav-link {
    color: #f5f5f5;
    font-weight: 500;
}

.navbar-top .nav-link:hover,
.navbar-top .nav-link.active {
    color: #ff4d4d; /* Merah untuk link aktif */
}

/* Dropdown & Profile */
.navbar-top .dropdown-menu {
    background-color: #1a1a1a;
    color: #f5f5f5;
}

.navbar-top .dropdown-menu a {
    color: #f5f5f5;
}

.navbar-top .dropdown-menu a:hover {
    background-color: #ff4d4d;
    color: #fff;
}

/* MAIN CONTENT */
.main-content {
    padding: 2rem 1rem;
}

/* Cards */
.card {
    border-radius: 12px;
    border: none;
    box-shadow: 0 4px 12px rgba(0,0,0,0.5);
    background-color: #1a1a1a;
    color: #f5f5f5;
    transition: 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.7);
}

/* Tombol Tambah / Aksi */
.btn-primary {
    background-color: #ff4d4d;
    border-color: #ff4d4d;
}

.btn-primary:hover {
    background-color: #e60000;
    border-color: #e60000;
}

/* Links CRUD */
a.text-danger {
    color: #ff4d4d;
}

a.text-danger:hover {
    color: #e60000;
}
</style>
</head>
<body>

{{-- NAVBAR ATAS --}}
<nav class="navbar navbar-expand-lg navbar-top fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ url('/dashboard') }}">
            <i class="bi bi-boxes"></i> SIMASET
        </a>
        <button class="navbar-toggler text-light" type="button" data-bs-toggle="collapse" data-bs-target="#topNav">
            <i class="bi bi-list"></i>
        </button>

        <div class="collapse navbar-collapse" id="topNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="{{ url('/dashboard') }}">
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('tanah*') ? 'active' : '' }}" href="{{ route('tanah.index') }}">
                        Tanah
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('bangunan*') ? 'active' : '' }}" href="{{ route('bangunan.index') }}">
                        Bangunan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('ruangan*') ? 'active' : '' }}" href="{{ route('ruangan.index') }}">
                        Ruangan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('kategori*') ? 'active' : '' }}" href="{{ route('kategori.index') }}">
                        Kategori
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('barang*') ? 'active' : '' }}" href="{{ route('barang.index') }}">
                        Barang
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                @auth
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i> {{ Auth::user()->name ?? 'Admin' }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="m-0 p-0">
                                @csrf
                                <button class="dropdown-item" type="submit">Logout</button>
                            </form>
                        </li>
                    </ul>
                </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

{{-- MAIN CONTENT --}}
<div class="main-content" style="margin-top: 70px;">
    @yield('content')
</div>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
