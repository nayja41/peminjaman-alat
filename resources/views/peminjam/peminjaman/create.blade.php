@extends('layouts.peminjam')
@section('title', 'Ajukan Peminjaman')

@section('content')
<h4 class="mb-4">
    <i class="bi bi-journal-plus"></i> Form Pengajuan Peminjaman
</h4>

<div class="card border-0">
    <div class="card-body">
        <form action="{{ route('peminjam.peminjaman.store') }}" method="POST">
            @csrf

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mb-3">
                <label class="form-label">Alat</label>
                <select name="alat_id" class="form-select" required>
                    <option value="">-- Pilih Alat --</option>
                    @foreach($alat as $a)
                        <option value="{{ $a->id }}">
                            {{ $a->nama_alat }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah</label>
                <input type="number" name="jumlah" class="form-control" min="1" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save"></i> Ajukan
                </button>
                <a href="{{ route('peminjam.peminjaman.index') }}" class="btn btn-outline-secondary px-4">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection