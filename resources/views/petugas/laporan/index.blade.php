@extends('layouts.petugas')

@section('title', 'Laporan Peminjaman')

@section('content')
<div class="container">

    <h4 class="mb-3">📑 Laporan Peminjaman & Pengembalian</h4>

    {{-- ================= FILTER ================= --}}
    <form method="GET" class="row g-2 mb-3">

        {{-- <div class="col-md-3">
            <input type="date" 
                   name="from" 
                   class="form-control" 
                   value="{{ request('from') }}">
        </div>

        <div class="col-md-3">
            <input type="date" 
                   name="to" 
                   class="form-control" 
                   value="{{ request('to') }}">
        </div> --}}

        <div class="col-md-3">
            <select name="status" class="form-control">
                <option value="">-- Semua Status --</option>
                <option value="menunggu"      {{ request('status')=='menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="disetujui"     {{ request('status')=='disetujui' ? 'selected' : '' }}>Disetujui</option>
                {{-- <option value="dipinjam"      {{ request('status')=='dipinjam' ? 'selected' : '' }}>Dipinjam</option> --}}
                <option value="minta_kembali" {{ request('status')=='minta_kembali' ? 'selected' : '' }}>Minta Kembali</option>
                <option value="ditolak"       {{ request('status')=='ditolak' ? 'selected' : '' }}>Ditolak</option>
                <option value="selesai"       {{ request('status')=='selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>

        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-primary w-100">Filter</button>

            <a class="btn btn-success w-100"
               href="{{ route('petugas.laporan.print', request()->query()) }}">
               Cetak (PDF)
            </a>
                <a class="btn btn-success"
       href="{{ route('petugas.laporan.export') }}">
       Donwload Exel
    </a>
        </div>
       
    </form>

    {{-- ================= ALERT ================= --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ================= TOTAL DATA ================= --}}
    <div class="mb-2 text-muted">
        Total Data: {{ $laporan->total() }}
    </div>

    {{-- ================= TABEL ================= --}}
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Peminjam</th>
                    <th>Nama Alat</th>
                    <th>Jumlah Alat</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Denda</th>
                    <th>Status</th>
                    {{-- <th>Aksi</th> --}}
                </tr>
            </thead>

            <tbody>
            @forelse($laporan as $p)
                <tr>
                    {{-- NOMOR URUT TIDAK RESET --}}
                    <td>
                        {{ ($laporan->currentPage() - 1) * $laporan->perPage() + $loop->iteration }}
                    </td>

                    <td>{{ $p->user?->nama ?? '-' }}</td>
                    <td>
                        @foreach($p->detail as $detail)
                            {{ $detail->alat?->nama_alat ?? '-' }} <br>
                        @endforeach
                    </td>
                     <td>
    @foreach($p->detail as $d)
         {{ $d->jumlah }} <br>
    @endforeach
</td>


                    <td>
                        {{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d-m-Y') }}
                    </td>

                   

                    <td>
                        {{ $p->pengembalian?->tanggal_kembali 
                            ? \Carbon\Carbon::parse($p->pengembalian->tanggal_kembali)->format('d-m-Y') 
                            : '-' }}
                    </td>

                    <td>
                        Rp {{ number_format($p->pengembalian?->denda ?? 0, 0, ',', '.') }}
                    </td>
                     <td>
                        @php
                            $statusClass = match($p->status) {
                                'menunggu' => 'bg-warning text-dark',
                                'disetujui' => 'bg-success text-white',
                                'dipinjam' => 'bg-info text-dark',
                                'minta_kembali' => 'bg-primary text-white',
                                'ditolak' => 'bg-danger text-white',
                                'selesai' => 'bg-secondary text-white',
                                default => 'bg-light text-dark',
                            };
                        @endphp
                        <span class="badge {{ $statusClass }}">
                            {{ ucfirst($p->status) }}
                        </span>
                    </td>
                    {{-- <td><form action="{{ route('petugas.laporan.destroy', $p->id) }}"
                                  method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm px-3"
                                        onclick="return confirm('Yakin ingin menghapus alat ini?')">
                                    🗑 Hapus
                                </button>
                            </form></td> --}}
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        Tidak ada data laporan
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>

    {{-- ================= PAGINATION MODERN ================= --}}
@if ($laporan->hasPages())
<div class="mt-4">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

        {{-- Info Halaman --}}
        <div class="text-muted small">
            Menampilkan 
            <strong>{{ $laporan->firstItem() }}</strong>
            sampai
            <strong>{{ $laporan->lastItem() }}</strong>
            dari
            <strong>{{ $laporan->total() }}</strong>
            data
        </div>

        {{-- Tombol Pagination --}}
        <ul class="pagination pagination-sm mb-0">

            {{-- Previous --}}
            <li class="page-item {{ $laporan->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link px-3"
                   href="{{ $laporan->previousPageUrl() ?? '#' }}">
                    ‹
                </a>
            </li>

            {{-- Nomor Halaman --}}
            @foreach ($laporan->getUrlRange(1, $laporan->lastPage()) as $page => $url)
                <li class="page-item {{ $page == $laporan->currentPage() ? 'active' : '' }}">
                    <a class="page-link px-3" href="{{ $url }}">
                        {{ $page }}
                    </a>
                </li>
            @endforeach

            {{-- Next --}}
            <li class="page-item {{ !$laporan->hasMorePages() ? 'disabled' : '' }}">
                <a class="page-link px-3"
                   href="{{ $laporan->nextPageUrl() ?? '#' }}">
                    ›
                </a>
            </li>

        </ul>

    </div>
</div>
@endif

    </div>

</div>
@endsection