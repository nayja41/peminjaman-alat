@extends('layouts.app')

@section('title', 'Pengembalian')

@section('content')
<div class="container">
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-light">
            <h5 class="mb-0 fw-semibold">Form Pengembalian</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('pengembalian.store') }}" method="POST">
                @csrf
                <input type="hidden" name="peminjaman_id" value="{{ $peminjaman->id }}">

                <div class="mb-3">
                    <label class="form-label"><strong>Alat:</strong></label>
                    <p class="form-control-plaintext">{{ $peminjaman->alat->nama_alat }}</p>
                </div>

                <div class="mb-3">
                    <label class="form-label"><strong>Jumlah:</strong></label>
                    <p class="form-control-plaintext">{{ $peminjaman->jumlah }}</p>
                </div>

                <div class="mb-3">
                    <label for="tanggal_kembali" class="form-label">Tanggal Kembali</label>
                    <input type="date" name="tanggal_kembali" id="tanggal_kembali" class="form-control" required>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">Simpan Pengembalian</button>
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    @media (max-width: 576px) {
        .d-flex.gap-2 {
            flex-direction: column;
        }
    }
</style>
@endsection