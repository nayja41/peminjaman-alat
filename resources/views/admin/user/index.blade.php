@extends('layouts.admin')
@section('title', 'Data User')

@section('content')



@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle" id="userTable">
                <thead class="bg-light">
                    <tr class="text-secondary small">
                        <th style="width:60px;">No</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th style="width:140px;">Role</th>
                        
                    </tr>
                </thead>

                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td class="fw-semibold">
                            {{ $loop->iteration }}
                        </td>

                        <td>{{ $user->nama }}</td>

                        <td>{{ $user->username }}</td>

                        <td>
                            @if($user->role == 'admin')
                                <span class="badge bg-danger">Admin</span>
                            @elseif($user->role == 'petugas')
                                <span class="badge bg-warning text-dark">Petugas</span>
                            @else
                                <span class="badge bg-info text-dark">Peminjam</span>
                            @endif
                        </td>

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
    $('#userTable').DataTable({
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