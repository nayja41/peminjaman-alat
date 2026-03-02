@extends('layouts.admin')
@section('title', 'Edit User')

@section('content')

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white border-0">
        <h5 class="mb-0 fw-semibold">Edit User</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.user.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama</label>
                <input type="text"
                       name="nama"
                       value="{{ $user->nama }}"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Username</label>
                <input type="text"
                       name="username"
                       value="{{ $user->username }}"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Password 
                    <span class="text-muted small">(Kosongkan jika tidak diubah)</span>
                </label>
                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Isi jika ingin mengganti password">
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Role</label>
                <select name="role" class="form-select" required>
                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="petugas" {{ $user->role == 'petugas' ? 'selected' : '' }}>Petugas</option>
                    <option value="peminjam" {{ $user->role == 'peminjam' ? 'selected' : '' }}>Peminjam</option>
                </select>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-primary px-4">
                    Update
                </button>
                <a href="{{ route('admin.user.index') }}" 
                   class="btn btn-outline-secondary px-4">
                    Kembali
                </a>
            </div>

        </form>
    </div>
</div>

@endsection