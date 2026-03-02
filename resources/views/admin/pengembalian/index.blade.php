@extends('layouts.admin')

@section('title', 'Data Pengembalian')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-semibold">Data Pengembalian</h4>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body">

        <div class="table-responsive">
            <table id="pengembalianTable" class="table align-middle table-hover">
                <thead class="bg-light">
                    <tr class="text-secondary small">
                        <th>No</th>
                        <th>Peminjam</th>
                        <th>Alat</th>
                        <th>Jumlah</th>
                        <th>Tanggal Kembali</th>
                        <th>Denda</th>
                        <th>Status</th>
                      
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pengembalian as $item)
                        @php
                            $p = $item->peminjaman;
                            $u = $p?->user;
                            $details = $p?->detail ?? collect();
                        @endphp

                        <tr>
                            <td class="fw-semibold">{{ $loop->iteration }}</td>

                            <td>{{ $u?->nama ?? '-' }}</td>

                            <td>
                                @forelse($details as $d)
                                    <div class="small">
                                        {{ $d->alat?->nama_alat ?? '-' }}
                                    </div>
                                @empty
                                    -
                                @endforelse
                            </td>

                            <td>
                                @forelse($details as $d)
                                    <div class="small">
                                        {{ $d->jumlah ?? '-' }}
                                    </div>
                                @empty
                                    -
                                @endforelse
                            </td>

                            <td>
                                <span class="badge bg-light text-dark border">
                                    {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y') }}
                                </span>
                            </td>

                            <td class="fw-semibold text-danger">
                                Rp {{ number_format($item->denda ?? 0, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="badge bg-success">
                                    Selesai
                                </span>
                            </td>

                           
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                Data pengembalian belum tersedia
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection


@section('scripts')
<script>
$(document).ready(function() {
    $('#pengembalianTable').DataTable({
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50],
        ordering: true,
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            paginate: {
                previous: "Sebelumnya",
                next: "Selanjutnya"
            }
        }
    });
});
</script>
@endsection