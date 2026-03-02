<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;

class LogAktivitasController extends Controller
{
    /**
     * Menampilkan log aktivitas (admin)
     */
    public function index()
    {
        $logs = LogAktivitas::with('user')
                ->orderBy('waktu', 'desc')
                ->get();

        return view('admin.log.index', compact('logs'));
    }
    public function destroy($id)
    {
        $log = LogAktivitas::findOrFail($id);
        $log->delete();

        return redirect()->route('admin.log.index')->with('success', 'Log aktivitas berhasil dihapus.');
    }
}