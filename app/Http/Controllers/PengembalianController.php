<?php

namespace App\Http\Controllers;

use App\Models\Pengembalian;
use App\Models\Peminjaman;
use App\Models\Alat;
use App\Models\LogAktivitas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    // ADMIN → hanya lihat data
    public function adminIndex()
    {
        $pengembalian = Pengembalian::with([
                'peminjaman.user',
                'peminjaman.detail.alat',
            ])
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.pengembalian.index', compact('pengembalian'));
    }

    // PETUGAS → daftar pengembalian yang diajukan peminjam
    public function index()
    {
        $peminjaman = Peminjaman::with(['user','detail.alat'])
            ->where('status', 'minta_kembali')
            ->orderBy('id','desc')
            ->get();

        return view('petugas.pengembalian.index', compact('peminjaman'));
    }

 public function store(Request $request, $id)
{
    DB::beginTransaction();

    try {

        // ✅ VALIDASI
        $request->validate([
            'status_waktu' => 'required|in:tidak_telat,telat',
            'kondisi'      => 'required|in:baik,rusak'
        ]);

        // ✅ AMBIL DATA PEMINJAMAN DULU (WAJIB SEBELUM DIPAKAI)
        $peminjaman = Peminjaman::with('detail')
            ->lockForUpdate()
            ->findOrFail($id);

        // ✅ CEK STATUS
        if ($peminjaman->status !== 'minta_kembali') {
            DB::rollBack();
            return back()->with('error', 'Status tidak valid.');
        }

        // ✅ CEK SUDAH DIPROSES ATAU BELUM
        if (Pengembalian::where('peminjaman_id', $peminjaman->id)->exists()) {
            DB::rollBack();
            return back()->with('error', 'Sudah diproses.');
        }

        // =====================================
        // ✅ HITUNG DENDA
        // =====================================

       $denda = 0;
$hariTerlambat = 0;

// Hitung total alat
$totalAlat = $peminjaman->detail->sum('jumlah');

// Jika TELAT
if ($request->status_waktu === 'telat') {

    $jatuhTempo = Carbon::parse($peminjaman->tanggal_jatuh_tempo)->startOfDay();
    $kembali    = Carbon::now()->startOfDay();

    if ($kembali->gt($jatuhTempo)) {
        $hariTerlambat = $jatuhTempo->diffInDays($kembali);
    } else {
        $hariTerlambat = 1;
    }

    // 🔥 dikali jumlah alat
    $denda += $hariTerlambat * 2000 * $totalAlat;
}

// Jika RUSAK
if ($request->kondisi === 'rusak') {
    // 🔥 dikali jumlah alat
    $denda += 20000 * $totalAlat;
}

        // =====================================
        // ✅ KEMBALIKAN STOK ALAT
        // =====================================

        foreach ($peminjaman->detail as $detail) {
            $alat = Alat::lockForUpdate()->find($detail->alat_id);

            if ($alat) {
                $alat->increment('stok', (int) $detail->jumlah);
            }
        }

        // =====================================
        // ✅ SIMPAN DATA PENGEMBALIAN
        // =====================================

        Pengembalian::create([
            'peminjaman_id'   => $peminjaman->id,
            'tanggal_kembali' => now(),
            'denda'           => $denda,
            'kondisi'         => $request->kondisi,
        ]);

        // =====================================
        // ✅ UPDATE STATUS PEMINJAMAN
        // =====================================

        $peminjaman->update([
            'status' => 'selesai'
        ]);

        // =====================================
        // ✅ LOG AKTIVITAS
        // =====================================

        LogAktivitas::create([
            'user_id'   => Auth::id(),
            'aktivitas' => 'Memproses pengembalian alat',
            'waktu'     => now(),
        ]);

        DB::commit();

        return back()->with(
            'success',
            'Pengembalian berhasil diproses. ' .
            'Hari Terlambat: ' . $hariTerlambat .
            ' | Total Denda: Rp ' . number_format($denda, 0, ',', '.')
        );

    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Gagal: ' . $e->getMessage());
    }
}


    public function destroy($id)
    {
        $pengembalian = Pengembalian::findOrFail($id);
        $pengembalian->delete();
        return redirect()->route('admin.pengembalian.index')->with('success', 'Data pengembalian berhasil dihapus.');
    }
}
