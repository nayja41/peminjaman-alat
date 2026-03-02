@extends('layouts.admin')
@section('title', 'Tambah User')

@section('content')

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white border-0">
        <h5 class="mb-0 fw-semibold">Tambah User</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.user.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama</label>
                <input type="text" 
                       name="nama" 
                       class="form-control" 
                       placeholder="Masukkan nama lengkap"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Username</label>
                <input type="text" 
                       name="username" 
                       class="form-control" 
                       placeholder="Masukkan username"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" 
                       name="password" 
                       class="form-control"
                       placeholder="Masukkan password"
                       required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Role</label>
                <select name="role" class="form-select" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="admin">Admin</option>
                    <option value="petugas">Petugas</option>
                    <option value="peminjam">Peminjam</option>
                </select>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-primary px-4">
                    Simpan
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