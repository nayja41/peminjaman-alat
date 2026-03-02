@extends('layouts.admin')
@section('title', 'Log Aktivitas')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-semibold">Log Aktivitas</h4>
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
            <table class="table table-hover align-middle" id="logTable">
                <thead class="bg-light">
                    <tr class="text-secondary small">
                        <th style="width:60px;">No</th>
                        <th>User</th>
                        <th>Aktivitas</th>
                        <th style="width:180px;">Waktu</th>
                        <th style="width:120px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $log)
                    <tr>
                        <td class="fw-semibold">{{ $loop->iteration }}</td>
                        <td>{{ $log->user->nama ?? '-' }}</td>
                        <td>{{ $log->aktivitas }}</td>
                        <td>{{ \Carbon\Carbon::parse($log->waktu)->format('d-m-Y H:i') }}</td>
                        <td class="text-center">
                            <form action="{{ route('admin.log.destroy', $log->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus log ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection

@section('scripts')
<script>
$(document).ready(function() {
    $('#logTable').DataTable({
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