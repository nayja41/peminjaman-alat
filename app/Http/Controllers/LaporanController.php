<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;
// use Symfony\Component\HttpFoundation\StreamedResponse;


class LaporanController extends Controller
{
    private function buildQuery(Request $request)
    {
        $query = Peminjaman::with(['user', 'detail.alat', 'pengembalian'])
            ->orderBy('id', 'desc');

        // filter tanggal
        if ($request->filled('from')) {
            $query->whereDate('tanggal_pinjam', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('tanggal_pinjam', '<=', $request->to);
        }

        // filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return $query;
    }

    public function index(Request $request)
    {
        // $laporan = $this->buildQuery($request)->get();
        // return view('petugas.laporan.index', compact('laporan'));
     $laporan = $this->buildQuery($request)
    ->paginate(10)
    ->appends($request->query());
        //   $laporan = $this->buildQuery($request)->paginate(15);
    return view('petugas.laporan.index', compact('laporan'));
    }
    

    // CETAK PDF
  public function print(Request $request)
{
    $query = Peminjaman::with(['user', 'detail.alat', 'pengembalian'])
        ->orderBy('id', 'desc');

    if ($request->filled('from')) {
        $query->whereDate('tanggal_pinjam', '>=', $request->from);
    }
    if ($request->filled('to')) {
        $query->whereDate('tanggal_pinjam', '<=', $request->to);
    }
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $laporan = $query->get();

    // view khusus print
    return view('petugas.laporan.print', compact('laporan'));
}

    public function destroy($id)
    {
        $laporan = Peminjaman::findOrFail($id);
        $laporan->delete();
        return redirect()->route('petugas.laporan.index')->with('success', 'Laporan berhasil dihapus.');
    }



public function export()
{
    $peminjaman = \App\Models\Peminjaman::with(
        'user',
        'detail.alat',
        'pengembalian'
    )->get();

    $filename = "laporan_peminjaman.csv";

    $headers = [
        "Content-Type" => "text/csv",
        "Content-Disposition" => "attachment; filename=$filename",
    ];

    $callback = function() use ($peminjaman) {

        $file = fopen('php://output', 'w');

        // Header kolom
        fputcsv($file, [
            'Nama Peminjam',
            'Nama Alat',
            'Jumlah',
            'Tanggal Pinjam',
            'Tanggal Kembali',
            'Denda',
            'Status'
        ]);

        foreach ($peminjaman as $p) {

            foreach ($p->detail as $d) {

                fputcsv($file, [
                    $p->user->nama ?? '-',
                    $d->alat->nama_alat ?? '-',
                    $d->jumlah ?? '-',

                    // Format tanggal pinjam
                    \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d-m-Y'),

                    // Format tanggal kembali (jika ada)
                    $p->pengembalian
                        ? \Carbon\Carbon::parse($p->pengembalian->tanggal_kembali)->format('d-m-Y')
                        : '-',

                    // Denda
                    $p->pengembalian->denda ?? '-',

                    $p->status
                ]);

            }
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}
}
