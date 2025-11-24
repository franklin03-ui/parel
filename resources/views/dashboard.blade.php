@extends('layouts/layoutMaster')

@section('title', 'Dashboard Aset')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <!-- Header -->
    <div class="row mb-4">
        <div class="col">
            <div class="card shadow-sm border-0">
                <div class="card-body py-4">
                    <h4 class="mb-1 fw-bold">Selamat Datang, {{ Auth::user()->name }}</h4>
                    <p class="text-muted mb-0">Sistem Informasi Manajemen Aset</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Aset -->
    <div class="row g-4">

        <!-- Tanah -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="{{ route('tanah.index') }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm border-0 hover-card">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="icon-circle bg-primary text-white">
                            <i class="ri-earth-fill"></i>
                        </div>
                        <div>
                            <p class="text-muted mb-0">Tanah</p>
                            <h3 class="fw-bold">{{ $totalTanah }}</h3>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Ruangan -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="{{ route('ruangan.index') }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm border-0 hover-card">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="icon-circle bg-success text-white">
                            <i class="ri-building-fill"></i>
                        </div>
                        <div>
                            <p class="text-muted mb-0">Ruangan</p>
                            <h3 class="fw-bold">{{ $totalRuangan }}</h3>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Kategori -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="{{ route('kategori.index') }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm border-0 hover-card">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="icon-circle bg-warning text-white">
                            <i class="ri-list-check"></i>
                        </div>
                        <div>
                            <p class="text-muted mb-0">Kategori</p>
                            <h3 class="fw-bold">{{ $totalKategori }}</h3>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Barang -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="{{ route('barang.index') }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm border-0 hover-card">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="icon-circle bg-danger text-white">
                            <i class="ri-archive-fill"></i>
                        </div>
                        <div>
                            <p class="text-muted mb-0">Barang</p>
                            <h3 class="fw-bold">{{ $totalBarang }}</h3>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Bangunan -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="{{ route('bangunan.index') }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm border-0 hover-card">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="icon-circle bg-info text-white">
                            <i class="ri-government-fill"></i>
                        </div>
                        <div>
                            <p class="text-muted mb-0">Bangunan</p>
                            <h3 class="fw-bold">{{ $totalBangunan }}</h3>
                        </div>
                    </div>
                </div>
            </a>
        </div>

    </div>

    <!-- Recent Activity -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">Aktivitas Terakhir</h5>
                </div>
                <div class="card-body">

                    @if ($recentActivities->count())
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Aktivitas</th>
                                        <th>User</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($recentActivities as $activity)
                                        <tr>
                                            <td>{{ $activity->created_at->format('d/m/Y H:i') }}</td>
                                            <td>{{ $activity->description }}</td>
                                            <td>{{ $activity->user->name }}</td>
                                            <td>
                                                <span class="badge bg-primary">{{ $activity->status }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-center text-muted">Tidak ada aktivitas terbaru</p>
                    @endif

                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
    .icon-circle {
        width: 55px;
        height: 55px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 28px;
    }

    .hover-card {
        transition: 0.2s;
    }

    .hover-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 8px 22px rgba(0,0,0,0.12) !important;
    }
</style>
@endpush
