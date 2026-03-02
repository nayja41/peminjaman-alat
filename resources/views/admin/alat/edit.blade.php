@extends('layouts.admin')

@section('title', 'Edit Alat')

@section('content')

<div class="form-card">

    <div class="form-header">
        <h4 class="fw-bold mb-1">Edit Alat</h4>
        <small class="text-muted">Perbarui data alat</small>
    </div>

    <form action="{{ route('admin.alat.update', $alat->id) }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Alat</label>
            <input type="text" name="nama_alat"
                   value="{{ $alat->nama_alat }}"
                   class="form-control custom-input">
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Gambar</label>
            <input type="file" name="gambar"
                   class="form-control custom-input">

            @if($alat->gambar)
                <div class="mt-2">
                    <img src="{{ asset('storage/' . $alat->gambar) }}"
                         class="img-preview">
                </div>
            @endif
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Kategori</label>
            <select name="kategori_id"
                    class="form-select custom-input">
                @foreach($kategori as $k)
                    <option value="{{ $k->id }}"
                        {{ $alat->kategori_id == $k->id ? 'selected' : '' }}>
                        {{ $k->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Stok</label>
            <input type="number" name="stok"
                   value="{{ $alat->stok }}"
                   class="form-control custom-input">
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.alat.index') }}" class="btn btn-light px-4">
                Kembali
            </a>
            <button class="btn btn-primary px-4">
                Update
            </button>
        </div>

    </form>

</div>

@endsection