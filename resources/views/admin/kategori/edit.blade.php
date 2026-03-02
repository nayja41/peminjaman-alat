@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')

<div class="form-card">

    <div class="form-header">
        <h4 class="fw-bold mb-1">Edit Kategori</h4>
        <small class="text-muted">Perbarui data kategori alat</small>
    </div>

    <form action="{{ route('admin.kategori.update', $kategori->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="form-label fw-semibold">Nama Kategori</label>
            <input type="text"
                   name="nama_kategori"
                   value="{{ $kategori->nama_kategori }}"
                   class="form-control custom-input"
                   placeholder="Masukkan nama kategori"
                   required>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.kategori.index') }}" class="btn btn-light px-4">
                Kembali
            </a>
            <button class="btn btn-primary px-4">
                Update
            </button>
        </div>

    </form>

</div>


<style>

.form-card {
    background: #ffffff;
    padding: 35px;
    border-radius: 18px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    max-width: 600px;
}

.form-header {
    border-left: 5px solid #2563eb;
    padding-left: 15px;
    margin-bottom: 25px;
}

.custom-input {
    border-radius: 10px;
    border: 1px solid #d1d5db;
    padding: 10px 15px;
}

.custom-input:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 0.15rem rgba(37,99,235,.2);
}

.btn-primary {
    background-color: #2563eb;
    border: none;
}

.btn-primary:hover {
    background-color: #1e40af;
}

</style>

@endsection