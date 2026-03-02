@extends('layouts.admin')

@section('title', 'Data Alat')

@section('content')

<!-- Header -->
<div class="page-header mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data Alat</h4>
        <small class="text-muted">Kelola seluruh alat sekolah</small>
    </div>
    <a href="{{ route('admin.alat.create') }}" class="btn btn-primary btn-sm px-3">
        + Tambah Alat
    </a>
</div>

@if(session('success'))
<div class="alert alert-success alert-modern alert-dismissible fade show">
    ✔ {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card custom-card">
    <div class="card-body">

        <div class="table-responsive">
            <table id="example" class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Alat</th>
                        <th>Gambar</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th width="20%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($alat as $a)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $a->nama_alat }}</td>

                        <td>
                            @if($a->gambar)
                                <img src="{{ asset('storage/' . $a->gambar) }}"
                                     class="img-preview">
                            @else
                                <span class="text-muted">Tidak ada</span>
                            @endif
                        </td>

                        <td>{{ $a->kategori->nama_kategori ?? '-' }}</td>

                        <td>
                            <span class="badge bg-stock">
                                {{ $a->stok }}
                            </span>
                        </td>

                        <td class="text-center">
                            <a href="{{ route('admin.alat.edit', $a->id) }}"
                               class="btn btn-warning btn-sm px-3 me-1">
                                ✏ Edit
                            </a>

                            <form action="{{ route('admin.alat.destroy', $a->id) }}"
                                  method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm px-3"
                                        onclick="return confirm('Yakin ingin menghapus alat ini?')">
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

.page-header {
    background: #ffffff;
    padding: 20px 25px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.custom-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
}

.alert-modern {
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

.img-preview {
    width: 70px;
    height: 70px;
    object-fit: cover;
    border-radius: 10px;
    border: 2px solid #e5e7eb;
}

.badge.bg-stock {
    background: #2563eb;
    font-size: 14px;
    padding: 6px 12px;
    border-radius: 20px;
}

.table tbody tr:hover {
    background-color: #f1f5f9;
}

</style>

@endsection


@section('scripts')
<script>
$(document).ready(function() {
    $('#example').DataTable({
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