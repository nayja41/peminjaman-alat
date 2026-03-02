@extends('layouts.peminjam')

@section('title', 'Data Peminjaman')

@section('content')

<h4 class="mb-4">
    <i class="bi bi-clipboard-data"></i> Riwayat Peminjaman Saya
</h4>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show border-0 shadow-sm">
    <i class="bi bi-check-circle me-2"></i>
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm">
    <i class="bi bi-x-circle me-2"></i>
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card border-0">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle text-center">
                <thead>
                    <tr class="text-secondary small">
                        <th>No</th>
                        <th>Nama Alat</th>
                        <th>Jumlah</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th>Aksi Pengembalian</th>
                        <th>Denda</th>
                        {{-- <th>Hapus</th> --}}
                    </tr>
                </thead>

                <tbody>
                @forelse($peminjaman as $p)

                    @php
                        $detail = $p->detail->first();
                    @endphp

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td class="fw-semibold">
                            {{ $detail?->alat?->nama_alat ?? '-' }}
                        </td>

                        <td>{{ $detail?->jumlah ?? '-' }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d-m-Y') }}
                        </td>

                        <td>
                            @if($p->status == 'ditolak' || !$p->tanggal_jatuh_tempo)
                                -
                            @else
                                {{ \Carbon\Carbon::parse($p->tanggal_jatuh_tempo)->format('d-m-Y') }}
                            @endif
                        </td>

                        {{-- STATUS PEMINJAMAN --}}
                        <td>
                            @if($p->status == 'menunggu')
                                <span class="badge bg-warning-subtle text-warning">
                                    <i class="bi bi-hourglass-split"></i> Menunggu
                                </span>
                            @elseif($p->status == 'disetujui')
                                <span class="badge bg-info-subtle text-info">
                                    <i class="bi bi-check2-circle"></i> Disetujui
                                </span>
                            @elseif($p->status == 'dipinjam')
                                <span class="badge bg-primary-subtle text-primary">
                                    <i class="bi bi-box-arrow-up"></i> Dipinjam
                                </span>
                            @elseif($p->status == 'selesai')
                                <span class="badge bg-success-subtle text-success">
                                    <i class="bi bi-check-circle"></i> Selesai
                                </span>
                            @elseif($p->status == 'ditolak')
                                <span class="badge bg-danger-subtle text-danger">
                                    <i class="bi bi-x-circle"></i> Ditolak
                                </span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary">
                                    {{ $p->status }}
                                </span>
                            @endif
                        </td>

                        {{-- AKSI PENGEMBALIAN --}}
                        <td>
                            @if(in_array($p->status, ['disetujui','dipinjam']))
                                <form action="{{ route('peminjam.peminjaman.requestReturn', $p->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="btn btn-sm btn-success px-3 rounded-pill"
                                            onclick="return confirm('Ajukan pengembalian sekarang?')">
                                        <i class="bi bi-arrow-return-left"></i> Kembalikan
                                    </button>
                                </form>
                            @elseif($p->status == 'minta_kembali')
                                <span class="badge bg-warning-subtle text-warning">
                                    <i class="bi bi-hourglass"></i> Menunggu Konfirmasi
                                </span>
                            @elseif($p->status == 'selesai')
                                <span class="badge bg-success-subtle text-success">
                                    <i class="bi bi-check2-all"></i> Selesai
                                </span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary">
                                    Tidak Ada Aksi
                                </span>
                            @endif
                        </td>

                        {{-- DENDA --}}
                        <td>
                            @if($p->pengembalian)

                                @if($p->pengembalian->denda > 0)
                                    <span class="badge bg-danger">
                                        Rp {{ number_format($p->pengembalian->denda, 0, ',', '.') }}
                                    </span>
                                @else
                                    <span class="badge bg-success-subtle text-success">
                                        Tidak Ada
                                    </span>
                                @endif

                                @if($p->pengembalian->kondisi == 'rusak')
                                    <div class="small text-danger mt-1">
                                        <i class="bi bi-exclamation-triangle"></i> Barang Rusak
                                    </div>
                                @endif

                                @if(
                                    $p->tanggal_jatuh_tempo &&
                                    \Carbon\Carbon::parse($p->tanggal_jatuh_tempo)
                                    ->lt(\Carbon\Carbon::parse($p->pengembalian->tanggal_kembali))
                                )
                                    <div class="small text-warning">
                                        <i class="bi bi-clock-history"></i> Terlambat
                                    </div>
                                @endif

                            @else
                                -
                            @endif
                        </td>

                        {{-- HAPUS
                        <td>
                            <form action="{{ route('peminjam.peminjaman.destroy', $p->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td> --}}

                    </tr>

                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            <i class="bi bi-inbox"></i>
                            Belum ada data peminjaman
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection