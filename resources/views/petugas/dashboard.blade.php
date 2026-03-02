@extends('layouts.petugas')

@section('title', 'Dashboard Petugas')

@section('content')
<div class="container">

    <!-- Salam -->
    <div class="mb-4 text-center text-md-start">
        <h3 class="fw-bold">Halo, {{ auth()->user()->nama }}</h3>
        <p class="text-muted">
            Selamat datang di dashboard petugas. Kelola peminjaman, pengembalian, dan laporan alat di sini.
        </p>
    </div>

    <!-- Statistik Status -->
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center h-100">
                <div class="card-body">
                    <h6 class="text-muted">Menunggu</h6>
                    <h3 class="fw-bold text-warning">{{ $menunggu ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center h-100">
                <div class="card-body">
                    <h6 class="text-muted">Dipinjam</h6>
                    <h3 class="fw-bold text-primary">{{ $dipinjam ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center h-100">
                <div class="card-body">
                    <h6 class="text-muted">Selesai</h6>
                    <h3 class="fw-bold text-success">{{ $selesai ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center h-100">
                <div class="card-body">
                    <h6 class="text-muted">Total Alat</h6>
                    <h3 class="fw-bold text-dark">{{ $totalAlat ?? 0 }}</h3>
                </div>
            </div>
        </div>

    </div>

    <!-- Menu Utama -->
    <div class="row g-4">

        <!-- Persetujuan -->
        <div class="col-md-6 col-lg-4">
            <div class="card text-white shadow-sm hover-scale h-100"
                 style="background: linear-gradient(135deg, #6a11cb, #2575fc);">
                <div class="card-body d-flex flex-column justify-content-between text-center">
                    <div>
                        <i class="bi bi-check-circle display-4 mb-2"></i>
                        <h5 class="fw-bold">Persetujuan Peminjaman</h5>
                        <p>Setujui atau tolak peminjaman</p>
                        @if(($menunggu ?? 0) > 0)
                            <span class="badge bg-light text-dark">
                                {{ $menunggu }} perlu persetujuan
                            </span>
                        @endif
                    </div>
                    <a href="{{ route('petugas.peminjaman.index') }}"
                       class="btn btn-light mt-3 fw-semibold">
                        Kelola
                    </a>
                </div>
            </div>
        </div>

        <!-- Pengembalian -->
        <div class="col-md-6 col-lg-4">
            <div class="card text-white shadow-sm hover-scale h-100"
                 style="background: linear-gradient(135deg, #43cea2, #185a9d);">
                <div class="card-body d-flex flex-column justify-content-between text-center">
                    <div>
                        <i class="bi bi-arrow-counterclockwise display-4 mb-2"></i>
                        <h5 class="fw-bold">Pengembalian</h5>
                        <p>Pantau alat yang dikembalikan</p>
                    </div>
                    <a href="{{ route('petugas.pengembalian.index') }}"
                       class="btn btn-light mt-3 fw-semibold">
                        Lihat
                    </a>
                </div>
            </div>
        </div>

        <!-- Laporan -->
        <div class="col-md-6 col-lg-4">
            <div class="card text-dark shadow-sm hover-scale h-100"
                 style="background: linear-gradient(135deg, #ffecd2, #fcb69f);">
                <div class="card-body d-flex flex-column justify-content-between text-center">
                    <div>
                        <i class="bi bi-file-earmark-text display-4 mb-2"></i>
                        <h5 class="fw-bold">Laporan</h5>
                        <p>Cetak laporan peminjaman</p>
                        <span class="badge bg-dark text-white">Siap cetak</span>
                    </div>
                    <a href="{{ route('petugas.laporan.index') }}"
                       class="btn btn-dark mt-3 fw-semibold">
                        Cetak
                    </a>
                </div>
            </div>
        </div>

    </div>

    <!-- Aktivitas Terbaru -->
    {{-- <div class="card shadow-sm border-0 mt-5">
        <div class="card-body">
            <h5 class="fw-bold mb-3">📋 Aktivitas Peminjaman Terbaru</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>alat</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjamanTerbaru ?? [] as $item)
                        <tr>
                            <td>{{ $item->user->nama ?? '-' }}</td>
                            <td>{{ $item->alat->nama ?? '-' }}</td>
                            <td>{{ optional($item->tanggal_pinjam)->format('d-m-Y') }}</td>
                            <td>
                                <span class="badge
                                    @if($item->status == 'menunggu') bg-warning
                                    @elseif($item->status == 'dipinjam') bg-primary
                                    @elseif($item->status == 'selesai') bg-success
                                    @else bg-danger
                                    @endif">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">
                                Belum ada data peminjaman
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div> 
    {{-- </div> --}}

</div>

<style>
.hover-scale {
    transition: all 0.3s ease;
    cursor: pointer;
}

.hover-scale:hover {
    transform: translateY(-5px) scale(1.03);
    box-shadow: 0 12px 25px rgba(0,0,0,0.2);
}
</style>

@endsection