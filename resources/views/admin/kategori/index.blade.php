@extends('layouts.admin')

@section('title', 'Data Kategori')

@section('content')

<!-- Header Section -->
<div class="page-header mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data Kategori</h4>
        <small class="text-muted">Kelola seluruh kategori alat sekolah</small>
    </div>
    <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary btn-sm px-3">
        + Tambah Kategori
    </a>
</div>


<!-- Success Alert Modern -->
@if(session('success'))
<div class="alert alert-success alert-modern alert-dismissible fade show" role="alert">
    ✔ {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif


<!-- Card Table -->
<div class="card custom-card">
    <div class="card-body">

        <div class="table-responsive">
            <table id="kategoriTable" class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Kategori</th>
                        <th width="20%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kategori as $k)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $k->nama_kategori }}</td>
                        <td class="text-center">

                            <a href="{{ route('admin.kategori.edit', $k->id) }}"
                               class="btn btn-sm btn-warning me-1 px-3">
                                ✏ Edit
                            </a>

                            <form action="{{ route('admin.kategori.destroy', $k->id) }}"
                                  method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger px-3"
                                        onclick="return confirm('Yakin hapus kategori ini?')">
                                    🗑 Hapus
                                </button>
                            </form>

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
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* Card */
.custom-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
}

/* Alert Modern */
.alert-modern {
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

/* Table */
.table thead {
    background-color: #f8fafc;
}

.table tbody tr:hover {
    background-color: #f1f5f9;
    transition: 0.2s;
}

/* DataTables Custom */
.dataTables_wrapper .dataTables_filter input {
    border-radius: 8px;
    border: 1px solid #ddd;
    padding: 5px 10px;
}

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
    $('#kategoriTable').DataTable({
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50],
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