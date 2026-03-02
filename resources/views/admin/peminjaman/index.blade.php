@extends('layouts.admin')

@section('title', 'Data Peminjaman')

@section('content')

<!-- Header -->
<div class="page-header mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data Peminjaman</h4>
        <small class="text-muted">Kelola seluruh transaksi peminjaman alat</small>
    </div>
</div>

{{-- Alert Success --}}
@if(session('success'))
<div class="alert alert-success alert-modern alert-dismissible fade show">
    ✔ {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- Alert Error --}}
@if(session('error'))
<div class="alert alert-danger alert-modern alert-dismissible fade show">
    ✖ {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif


<div class="card custom-card">
    <div class="card-body">

        <div class="table-responsive">
            <table id="peminjamanTable" class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Peminjam</th>
                        <th>Tanggal</th>
                        <th>Detail Alat</th>
                        <th>Status</th>
                       
                    </tr>
                </thead>
                <tbody>
                    @foreach($peminjaman as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td class="fw-semibold">
                            👤 {{ $p->user->nama ?? '-' }}
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}
                        </td>

                        <td>
                            <ul class="list-unstyled mb-0">
                                @foreach($p->detail as $d)
                                    <li>
                                        📦 {{ $d->alat->nama_alat ?? '-' }}
                                        <span class="text-muted">
                                            ({{ $d->jumlah ?? 0 }})
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        </td>

                        <td>
                            @if($p->status == 'dipinjam')
                                <span class="badge bg-warning text-dark">
                                    Dipinjam
                                </span>
                            @elseif($p->status == 'dikembalikan')
                                <span class="badge bg-success">
                                    Dikembalikan
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    {{ ucfirst($p->status) }}
                                </span>
                            @endif
                        </td>

                        

                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>


<style>

/* Header */
.page-header {
    background: #ffffff;
    padding: 20px 25px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

/* Card */
.custom-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
}

/* Alert */
.alert-modern {
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

/* Table Hover */
.table tbody tr:hover {
    background-color: #f1f5f9;
    transition: 0.2s;
}

/* DataTables Styling */
.dataTables_wrapper .dataTables_filter input,
.dataTables_wrapper .dataTables_length select {
    border-radius: 8px;
    border: 1px solid #ddd;
    padding: 5px 10px;
}

</style>

@endsection


@section('scripts')
<script>
$(document).ready(function() {
    $('#peminjamanTable').DataTable({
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