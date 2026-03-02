<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Laporan Peminjaman & Pengembalian</title>

<style>
body { 
    font-family: Arial, Helvetica, sans-serif; 
    font-size: 12px; 
    margin:0; 
    padding:0;
    color:#000;
}

.container {
    width:100%;
}

.kop {
    display:flex;
    align-items:center;
    border-bottom:3px solid #000;
    padding-bottom:10px;
    margin-bottom:15px;
}

.kop img {
    width:80px;
    height:80px;
    margin-right:15px;
}

.kop-text {
    text-align:center;
    width:100%;
}

.kop-text h3 {
    margin:0;
    font-size:16px;
    text-transform:uppercase;
}

.kop-text h2 {
    margin:3px 0;
    font-size:20px;
    text-transform:uppercase;
}

.kop-text p {
    margin:0;
    font-size:12px;
}

.judul {
    text-align:center;
    margin:15px 0;
    font-size:16px;
    font-weight:bold;
    text-transform:uppercase;
}

.meta {
    text-align:center;
    margin-bottom:15px;
    font-size:13px;
}

table {
    width:100%;
    border-collapse:collapse;
}

th, td {
    border:1.5px solid #000;
    padding:6px;
}

th {
    background:#eaeaea;
    font-weight:bold;
    text-align:center;
}

td {
    text-align:center;
}

td.text-left {
    text-align:left;
}

tbody tr:nth-child(even) {
    background:#f9f9f9;
}

.footer-sign {
    width:100%;
    margin-top:50px;
}

.ttd {
    width:250px;
    float:right;
    text-align:center;
}

.ttd p {
    margin:60px 0 0 0;
    font-weight:bold;
    text-decoration:underline;
}

.no-print {
    text-align:center;
    margin-bottom:15px;
}

.no-print button,
.no-print a {
    padding:6px 12px;
    border:none;
    border-radius:4px;
    text-decoration:none;
    color:#fff;
    margin:0 5px;
}

.no-print button {
    background:#2c3e50;
}

.no-print a {
    background:#7f8c8d;
}

@media print {


    .no-print { display:none; }

    th { 
        background:#eaeaea !important; 
        -webkit-print-color-adjust: exact; 
        print-color-adjust: exact; 
    }

    @page {
        size:A4 landscape;
        margin:15mm;
    }
}
</style>
</head>
<body>

<div class="container">

<div class="no-print">
    <button onclick="window.print()">🖨️ Print / Save as PDF</button>
    <a href="{{ route('petugas.laporan.index', request()->query()) }}">⬅ Kembali</a>
</div>



<div class="judul">
    Laporan Peminjaman & Pengembalian Alat
</div>

<div class="meta">
    Periode: {{ request('from') ?: '-' }} s/d {{ request('to') ?: '-' }} |
    Status: {{ request('status') ?: 'Semua' }}
</div>

<table>
<thead>
<tr>
    <th>No</th>
    <th>Peminjam</th>
    <th>Nama Alat</th>
    <th>jumlah</th>
    <th>Tanggal Pinjam</th>
     <th>Tanggal Kembali</th>
    
   
    <th>Denda</th>
    <th>Status</th>
</tr>
</thead>
<tbody>
@forelse($laporan as $p)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td class="text-left">{{ $p->user?->nama ?? '-' }}</td>
    <td class="text-left">
    @foreach($p->detail as $d)
         {{ $d->alat?->nama_alat ?? '-' }} <br>
    @endforeach
</td>
<td>
    @foreach($p->detail as $d)
         {{ $d->jumlah }} <br>
    @endforeach
</td>
    <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d-m-Y') }}</td>
     <td>
        {{ $p->pengembalian?->tanggal_kembali
            ? \Carbon\Carbon::parse($p->pengembalian->tanggal_kembali)->format('d-m-Y')
            : '-' }}
    </td>
    <td>Rp {{ number_format($p->pengembalian?->denda ?? 0, 0, ',', '.') }}</td>
    <td>{{ ucfirst($p->status) }}</td>
</tr>
@empty
<tr>
    <td colspan="6">Tidak ada data</td>
</tr>
@endforelse
</tbody>
</table>

</div>

<script>
window.addEventListener('load', function () {
    window.print();
});

window.addEventListener('afterprint', function () {
    window.location.href = "{{ route('petugas.laporan.index', request()->query()) }}";
});
</script>

</body>
</html>