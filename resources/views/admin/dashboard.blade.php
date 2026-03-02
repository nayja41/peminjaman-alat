@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<div class="dashboard-wrapper">

    <!-- Header Section -->
    <div class="dashboard-header mb-4">
        <div>
            <h3 class="fw-bold mb-1">Dashboard Admin</h3>
            <p class="text-muted mb-0">
                Sistem Manajemen Peminjaman Alat Sekolah
            </p>
        </div>
        <div class="date-box">
            <i class="bi bi-calendar3"></i>
            <span>{{ now()->format('l, d F Y') }}</span>
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="row g-4 mb-4">

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon bg-primary">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div>
                    <h6>Total Alat</h6>
                    <h3>{{ $totalAlat ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon bg-success">
                    <i class="bi bi-tags"></i>
                </div>
                <div>
                    <h6>Total Kategori</h6>
                    <h3>{{ $totalKategori ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon bg-dark">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <h6>Total User</h6>
                    <h3>{{ $totalUser ?? 0 }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- <!-- Menu Section -->
    <div class="row g-4">

        @php
        $menus = [
            ['title'=>'Kelola Alat','route'=>'admin.alat.index','icon'=>'bi-box-seam'],
            ['title'=>'Kelola Kategori','route'=>'admin.kategori.index','icon'=>'bi-tags'],
            ['title'=>'Data Peminjaman','route'=>'admin.peminjaman.index','icon'=>'bi-journal-text'],
            ['title'=>'Data Pengembalian','route'=>'admin.pengembalian.index','icon'=>'bi-arrow-repeat'],
            ['title'=>'Manajemen User','route'=>'admin.user.index','icon'=>'bi-people'],
            ['title'=>'Log Aktivitas','route'=>'admin.log.index','icon'=>'bi-clock-history'],
        ];
        @endphp

        @foreach($menus as $menu)
        <div class="col-md-4 col-lg-3">
            <a href="{{ route($menu['route']) }}" class="menu-card">
                <i class="bi {{ $menu['icon'] }}"></i>
                <span>{{ $menu['title'] }}</span>
            </a>
        </div>
        @endforeach

    </div> --}}

</div>
@endsection


@push('styles')
<style>

/* Wrapper */
.dashboard-wrapper {
    padding: 10px 5px;
}

/* Header */
.dashboard-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.date-box {
    background: #f1f5f9;
    padding: 8px 15px;
    border-radius: 8px;
    font-size: 14px;
    color: #334155;
    display: flex;
    align-items: center;
    gap: 6px;
}

/* Stat Card */
.stat-card {
    background: #ffffff;
    border-radius: 14px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.06);
}

.stat-icon {
    width: 55px;
    height: 55px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 22px;
}

/* Menu Card */
.menu-card {
    background: #ffffff;
    border-radius: 14px;
    padding: 30px 20px;
    text-align: center;
    display: block;
    text-decoration: none;
    border: 1px solid #e2e8f0;
    color: #1e293b;
    transition: all 0.3s ease;
}

.menu-card i {
    font-size: 30px;
    margin-bottom: 12px;
    color: #2563eb;
    display: block;
}

.menu-card span {
    font-weight: 500;
}

.menu-card:hover {
    background: linear-gradient(135deg, #2563eb, #3b82f6);
    color: white;
    transform: translateY(-6px);
    box-shadow: 0 12px 30px rgba(37,99,235,0.25);
}

.menu-card:hover i {
    color: white;
}

</style>
@endpush