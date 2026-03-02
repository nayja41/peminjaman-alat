@extends('layouts.petugas')

@section('title', 'Persetujuan Peminjaman')

@section('content')
<div class="container">

  

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Detail Alat</th>
                <th>Tanggal Pinjam</th>
                <th>Status</th>
                <th width="180">Aksi</th>
            </tr>
        </thead>
        <tbody>

        @forelse($peminjaman as $p)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $p->user->nama }}</td>

                {{-- DETAIL ALAT --}}
                <td>
                    <ul class="mb-0">
                        @foreach($p->detail as $d)
                            <li>
                                {{ $d->alat->nama_alat }}
                                ({{ $d->jumlah }})
                            </li>
                        @endforeach
                    </ul>
                </td>

                <td>{{ $p->tanggal_pinjam->format('d-m-Y') }}</td>

                <td>
                    <span class="badge bg-warning">
                        {{ ucfirst($p->status) }}
                    </span>
                </td>

                <td class="d-flex gap-2">

                    {{-- SETUJUI --}}
                    <form action="{{ route('petugas.peminjaman.approve', $p->id) }}"
                          method="POST">
                        @csrf
                        <button class="btn btn-success btn-sm"
                            onclick="return confirm('Setujui peminjaman ini?')">
                            ✅ Setujui
                        </button>
                    </form>

                    {{-- TOLAK (opsional tapi disarankan) --}}
                    <form action="{{ route('petugas.peminjaman.reject', $p->id) }}"
                          method="POST">
                        @csrf
                        <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Tolak peminjaman ini?')">
                            ❌ Tolak
                        </button>
                    </form>

                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center text-muted">
                    Tidak ada peminjaman menunggu
                </td>
            </tr>
        @endforelse

        </tbody>
    </table>

</div>
@endsection

