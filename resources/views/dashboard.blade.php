@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container py-4">

    <h3 class="mb-4 fw-bold">Dashboard Aset</h3>

    <div class="row g-4">

        <!-- Card Tanah -->
        <div class="col-md-4 col-lg-3">
            <div class="card shadow border-0 dashboard-card">
                <div class="card-body text-center">
                    <div class="icon-box bg-gradient-tanah mb-3">
                        <i class="bi bi-globe-americas"></i>
                    </div>
                    <h5 class="fw-bold">Tanah</h5>
                    <p class="text-muted">Data aset tanah</p>
                    <a href="{{ url('/tanah') }}" class="btn btn-outline-primary btn-sm mt-2">Lihat</a>
                </div>
            </div>
        </div>

        <!-- Card Barang -->
        <div class="col-md-4 col-lg-3">
            <div class="card shadow border-0 dashboard-card">
                <div class="card-body text-center">
                    <div class="icon-box bg-gradient-barang mb-3">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <h5 class="fw-bold">Barang</h5>
                    <p class="text-muted">Manajemen aset barang</p>
                    <a href="{{ url('/barang') }}" class="btn btn-outline-primary btn-sm mt-2">Lihat</a>
                </div>
            </div>
        </div>

        <!-- Card Bangunan -->
        <div class="col-md-4 col-lg-3">
            <div class="card shadow border-0 dashboard-card">
                <div class="card-body text-center">
                    <div class="icon-box bg-gradient-bangunan mb-3">
                        <i class="bi bi-building"></i>
                    </div>
                    <h5 class="fw-bold">Bangunan</h5>
                    <p class="text-muted">Informasi bangunan</p>
                    <a href="{{ url('/bangunan') }}" class="btn btn-outline-primary btn-sm mt-2">Lihat</a>
                </div>
            </div>
        </div>

        <!-- Card Ruangan -->
        <div class="col-md-4 col-lg-3">
            <div class="card shadow border-0 dashboard-card">
                <div class="card-body text-center">
                    <div class="icon-box bg-gradient-ruangan mb-3">
                        <i class="bi bi-door-open"></i>
                    </div>
                    <h5 class="fw-bold">Ruangan</h5>
                    <p class="text-muted">Daftar ruangan aset</p>
                    <a href="{{ url('/ruangan') }}" class="btn btn-outline-primary btn-sm mt-2">Lihat</a>
                </div>
            </div>
        </div>

        <!-- Card Kategori -->
        <div class="col-md-4 col-lg-3">
            <div class="card shadow border-0 dashboard-card">
                <div class="card-body text-center">
                    <div class="icon-box bg-gradient-kategori mb-3">
                        <i class="bi bi-tags"></i>
                    </div>
                    <h5 class="fw-bold">Kategori</h5>
                    <p class="text-muted">Kategori aset</p>
                    <a href="{{ url('/kategori') }}" class="btn btn-outline-primary btn-sm mt-2">Lihat</a>
                </div>
            </div>
        </div>

    </div>
</div>



{{-- STYLE TAMBAHAN --}}
<style>
    .dashboard-card {
        border-radius: 18px;
        transition: 0.3s;
    }

    .dashboard-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 22px rgba(0, 0, 0, 0.15);
    }

    .icon-box {
        width: 70px;
        height: 70px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        color: white;
        margin: 0 auto;
    }

    .bg-gradient-tanah {
        background: linear-gradient(135deg, #a06c26, #c9974f);
    }

    .bg-gradient-barang {
        background: linear-gradient(135deg, #0057e7, #4aa8ff);
    }

    .bg-gradient-bangunan {
        background: linear-gradient(135deg, #6a1b9a, #ba68c8);
    }

    .bg-gradient-ruangan {
        background: linear-gradient(135deg, #00695c, #4db6ac);
    }

    .bg-gradient-kategori {
        background: linear-gradient(135deg, #d84315, #ff8a50);
    }
</style>
@endsection
