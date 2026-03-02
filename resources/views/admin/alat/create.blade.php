@extends('layouts.admin')

@section('title', 'Tambah Alat')

@section('content')

<div class="form-card">

    <div class="form-header">
        <h4 class="fw-bold mb-1">Tambah Alat</h4>
        <small class="text-muted">Tambahkan alat baru ke sistem</small>
    </div>

    <form action="{{ route('admin.alat.store') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Alat</label>
            <input type="text" name="nama_alat"
                   class="form-control custom-input"
                   placeholder="Masukkan nama alat" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Gambar</label>
            <input type="file" name="gambar"
                   class="form-control custom-input">
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Kategori</label>
            <select name="kategori_id"
                    class="form-select custom-input">
                @foreach($kategori as $k)
                    <option value="{{ $k->id }}">
                        {{ $k->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Stok</label>
            <input type="number" name="stok"
                   class="form-control custom-input"
                   placeholder="Masukkan jumlah stok" required>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.alat.index') }}" class="btn btn-light px-4">
                Kembali
            </a>
            <button class="btn btn-primary px-4">
                Simpan
            </button>
        </div>

    </form>

</div>

@endsection