@extends('layouts.peminjam')
@section('title', 'Daftar Alat')

@section('content')
<h4 class="mb-4">
    <i class="bi bi-box"></i> Daftar Alat Tersedia
</h4>

<div class="card border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="alatTable">
                <thead>
                    <tr class="text-secondary small">
                        <th>No</th>
                        <th>Nama Alat</th>
                        <th>Gambar</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($alat as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td class="fw-semibold">
                            {{ $item->nama_alat }}
                        </td>

                        <td>
                            @if($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}"
                                     width="70"
                                     class="rounded shadow-sm"
                                     style="transition:0.3s"
                                     onmouseover="this.style.transform='scale(1.05)'"
                                     onmouseout="this.style.transform='scale(1)'">
                            @else
                                <span class="text-muted small">Tidak ada gambar</span>
                            @endif
                        </td>

                        <td>
                            {{ $item->kategori->nama_kategori ?? '-' }}
                        </td>

                        <td>
                            <span class="fw-semibold">{{ $item->stok }}</span>
                        </td>

                        <td>
                            <span class="badge {{ $item->stok > 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                {{ $item->stok > 0 ? 'Tersedia' : 'Habis' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Data alat belum tersedia
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection