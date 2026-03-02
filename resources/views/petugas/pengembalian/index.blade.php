@extends('layouts.petugas')

@section('content')
<div class="container">
    <h3 class="mb-4">Pengembalian Alat</h3>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th>No</th>
                        <th>Peminjam</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Detail Alat</th>
                        <th style="width:250px;">Proses</th>
                    </tr>
                </thead>

                <tbody>
                @forelse ($peminjaman as $p)

                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>

                        <td>{{ $p->user->nama ?? '-' }}</td>

                        <td class="text-center">
                            {{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d-m-Y') }}
                        </td>

                        <td class="text-center">
                            {{ \Carbon\Carbon::parse($p->tanggal_jatuh_tempo)->format('d-m-Y') }}
                        </td>

                        <td>
                            @foreach($p->detail as $d)
                                <div>
                                    • {{ $d->alat->nama_alat ?? '-' }} ({{ $d->jumlah }})
                                </div>
                            @endforeach
                        </td>

                        <td>
                            <form action="{{ route('petugas.pengembalian.store', $p->id) }}" method="POST">
                                @csrf

                                {{-- Pilihan Status Waktu --}}
                                <select name="status_waktu" class="form-select form-select-sm mb-2" required>
                                    <option value="">-- Status Waktu --</option>
                                    <option value="tidak_telat">Tidak Telat</option>
                                    <option value="telat">Telat</option>
                                </select>

                                {{-- Pilihan Kondisi --}}
                                <select name="kondisi" class="form-select form-select-sm mb-2" required>
                                    <option value="">-- Kondisi Alat --</option>
                                    <option value="baik">Baik</option>
                                    <option value="rusak">Rusak</option>
                                </select>

                                <button type="submit" class="btn btn-primary btn-sm w-100">
                                    Proses Pengembalian
                                </button>
                            </form>
                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Tidak ada pengembalian yang perlu diproses.
                        </td>
                    </tr>
                @endforelse
                </tbody>

            </table>
        </div>
    </div>
</div>
@endsection