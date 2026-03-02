<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Alat;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class PeminjamanController extends Controller
{
    // Tampil daftar peminjaman (Admin)
    public function adminIndex()
    {
        $peminjaman = Peminjaman::with(['user', 'detail.alat'])->get();
        return view('admin.peminjaman.index', compact('peminjaman'));
    }

    // Tampil daftar peminjaman (Petugas)
    public function petugasIndex()
    {
        $peminjaman = Peminjaman::with(['user', 'detail.alat'])
            ->where('status', 'menunggu')
            ->get();

        return view('petugas.peminjaman.index', compact('peminjaman'));
    }
    
    // Tampil peminjaman saya (Peminjam) - FILTER BERDASARKAN USER
   public function index()
{
    $peminjaman = Peminjaman::where('user_id', Auth::id())
     ->with(['detail.alat', 'pengembalian'])
        // ->with('detail.alat')
        ->orderBy('id', 'desc') // ✅ Ganti dengan 'id' atau 'tanggal_pinjam'
        ->get();
    
    return view('peminjam.peminjaman.index', compact('peminjaman'));
}

    // Form pengajuan peminjaman (Siswa)
    public function create()
    {
        $alat = Alat::where('stok', '>', 0)->get();
        return view('peminjam.peminjaman.create', compact('alat'));
    }

    // Simpan pengajuan peminjaman
    public function store(Request $request)
{
    // dd($request->all(), Auth::id()); // ❌ HAPUS SETELAH DEBUGGING
    
    DB::beginTransaction();

    try {
        // Validasi input - PERBAIKI NAMA TABEL!
        $request->validate([
            'alat_id' => 'required|exists:alat,id', // ✅ 'alat' bukan 'alats'
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date'
        ]);

        // Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu!');
        }

        // Hitung tanggal jatuh tempo (3 hari setelah tanggal pinjam)
        $tanggalJatuhTempo = \Carbon\Carbon::parse($request->tanggal_pinjam)->addDays(3);

        // Simpan peminjaman
        $peminjaman = Peminjaman::create([
            'user_id' => Auth::id(),
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_jatuh_tempo' => $tanggalJatuhTempo,
            'status' => 'menunggu'
        ]);

        // Simpan detail peminjaman
        DetailPeminjaman::create([
            'peminjaman_id' => $peminjaman->id,
            'alat_id' => $request->alat_id,
            'jumlah' => $request->jumlah
        ]);

        // Log aktivitas
        LogAktivitas::create([
            'user_id' => Auth::id(),
            'aktivitas' => 'Mengajukan peminjaman alat'
        ]);

        DB::commit();
        return redirect()->route('peminjam.peminjaman.index')
            ->with('success', 'Peminjaman berhasil diajukan!');

    } catch (\Exception $e) {
        DB::rollback();
        Log::error('Error peminjaman: ' . $e->getMessage());
        return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                     ->withInput();
    }
}
    // Petugas menyetujui peminjaman
    public function approve($id)
    {
        DB::beginTransaction();

        try {
            $peminjaman = Peminjaman::with('detail')->findOrFail($id);

            foreach ($peminjaman->detail as $detail) {
                $alat = Alat::find($detail->alat_id);

                if ($alat->stok < $detail->jumlah) {
                    return back()->with('error', 'Stok alat tidak mencukupi');
                }

                $alat->decrement('stok', $detail->jumlah);
            }

            $peminjaman->update(['status' => 'disetujui']);

            LogAktivitas::create([
                'user_id' => Auth::id(),
                'aktivitas' => 'Menyetujui peminjaman alat'
            ]);

            DB::commit();
            return back()->with('success', 'Peminjaman disetujui');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal menyetujui peminjaman');
        }
    }

    public function destroy(Peminjaman $peminjaman)
{
    // Hapus dulu data pengembalian
    $peminjaman->pengembalian()->delete();

    // Baru hapus peminjaman
    $peminjaman->delete();

    return back()->with('success', 'Data berhasil dihapus');
}

    public function markDipinjam($id)
{
    $p = Peminjaman::where('id', $id)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    if ($p->status !== 'disetujui') {
        return back()->with('error', 'Status tidak valid untuk mulai pinjam.');
    }

    $p->update(['status' => 'dipinjam']);

    LogAktivitas::create([
        'user_id'   => Auth::id(),
        'aktivitas' => 'Mulai meminjam alat',
        'waktu'     => now(),
    ]);

    return back()->with('success', 'Status peminjaman sekarang: DIPINJAM.');
}

public function requestReturn($id)
{
    $p = Peminjaman::where('id', $id)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    // ✅ Boleh ajukan pengembalian saat disetujui atau dipinjam
    if (!in_array($p->status, ['disetujui', 'dipinjam'])) {
        return back()->with('error', 'Pengembalian hanya bisa diajukan saat status DISETUJUI atau DIPINJAM.');
    }

    // ✅ ubah jadi status minta_kembali (menunggu petugas)
    $p->update(['status' => 'minta_kembali']);

    LogAktivitas::create([
        'user_id'   => Auth::id(),
        'aktivitas' => 'Mengajukan pengembalian alat (lebih awal)',
        'waktu'     => now(),
    ]);

    return back()->with('success', 'Pengembalian diajukan. Silakan serahkan alat ke petugas.');
}

public function reject($id)
{
    $peminjaman = \App\Models\Peminjaman::findOrFail($id);

    // ubah status jadi ditolak
    $peminjaman->status = 'ditolak';
    $peminjaman->save();

    return redirect()->back()->with('success', 'Peminjaman berhasil ditolak.');
}


}