<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\Admin\LogAktivitasController;
use App\Http\Controllers\AuthController;
use App\Models\Peminjaman;
use App\Models\Alat;


Route::get('/', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    return match (auth()->user()->role) {
        'admin'   => redirect()->route('admin.dashboard'),
        'petugas' => redirect()->route('petugas.dashboard'),
        default   => redirect()->route('peminjam.peminjaman.index'),
    };
});

// =====================
// AUTH
// =====================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// =====================
// ADMIN
// =====================
Route::prefix('admin')
    ->middleware(['auth', 'role:admin'])
    ->name('admin.')
    ->group(function () {

        // Route::get('/', fn () => view('admin.dashboard'))->name('dashboard');
        Route::get('/dashboard', function () {

            $totalAlat = \App\Models\Alat::count();
            $totalKategori = \App\Models\Kategori::count();
            $totalUser = \App\Models\User::count();
            $peminjamanAktif = \App\Models\Peminjaman::where('status', 'dipinjam')->count();

            return view('admin.dashboard', compact(
                'totalAlat',
                'totalKategori',
                'totalUser',
                'peminjamanAktif'
            ));

        })->name('dashboard');


        Route::get('/log-aktivitas', [LogAktivitasController::class, 'index'])->name('log.index');
        Route::delete('/log-aktivitas/{id}', [LogAktivitasController::class, 'destroy'])->name('log.destroy');

        Route::resource('user', UserController::class);

        // CRUD hanya admin
        Route::resource('alat', AlatController::class);
        Route::resource('kategori', KategoriController::class);

        // monitoring
        Route::get('/peminjaman', [PeminjamanController::class, 'adminIndex'])->name('peminjaman.index');
        Route::get('/pengembalian', [PengembalianController::class, 'adminIndex'])->name('pengembalian.index');

        Route::delete('/peminjaman/{peminjaman}', [PeminjamanController::class, 'destroy'])
    ->name('peminjaman.destroy');
    Route::delete('/pengembalian/{pengembalian}', [PengembalianController::class, 'destroy'])
    ->name('pengembalian.destroy');

    });


// =====================
// PETUGAS
// =====================
Route::prefix('petugas')
    ->middleware(['auth', 'role:petugas'])
    ->name('petugas.')
    ->group(function () {

        Route::get('/', fn () => view('petugas.dashboard'))->name('dashboard');
        Route::get('/', function () {

    $menunggu = Peminjaman::where('status', 'menunggu')->count();
    $dipinjam = Peminjaman::where('status', 'dipinjam')->count();
    $selesai = Peminjaman::where('status', 'selesai')->count();
    $ditolak = Peminjaman::where('status', 'ditolak')->count();

    $totalAlat = Alat::count();

   $peminjamanTerbaru = Peminjaman::with('user')
    ->orderBy('tanggal_pinjam', 'desc')
    ->take(5)
    ->get();

    return view('petugas.dashboard', compact(
        'menunggu',
        'dipinjam',
        'selesai',
        'ditolak',
        'totalAlat',
        'peminjamanTerbaru'
    ));

})->name('dashboard');

        // Persetujuan peminjaman
        Route::get('/peminjaman', [PeminjamanController::class, 'petugasIndex'])->name('peminjaman.index');
        Route::post('/peminjaman/{id}/approve', [PeminjamanController::class, 'approve'])->name('peminjaman.approve');
        Route::post('/peminjaman/{id}/reject', [PeminjamanController::class, 'reject'])->name('peminjaman.reject');

        // Proses pengembalian
        Route::get('/pengembalian', [PengembalianController::class, 'index'])->name('pengembalian.index');
        Route::post('/pengembalian/{id}', [PengembalianController::class, 'store'])->name('pengembalian.store');
        Route::delete('/pengembalian/{id}', [PengembalianController::class, 'destroy'])->name('pengembalian.destroy');


        // Laporan
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
      Route::get('/laporan/print', [LaporanController::class, 'print'])->name('laporan.print');
      Route::delete('/laporan/{laporan}', [LaporanController::class, 'destroy'])->name('laporan.destroy');


    

Route::get('/petugas/laporan/export', [LaporanController::class, 'export'])
    ->name('laporan.export');

    });


// =====================
// PEMINJAM
// =====================
Route::prefix('peminjam')
    ->middleware(['auth', 'role:peminjam'])
    ->name('peminjam.')
    ->group(function () {

        Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
        Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
         Route::get('/daftar-alat', [AlatController::class, 'daftarAlat'])->name('alat.index');
         Route::patch('/peminjaman/{id}/mulai', [PeminjamanController::class, 'markDipinjam'])
    ->name('peminjaman.markDipinjam');

Route::patch('/peminjaman/{id}/ajukan-kembali', [PeminjamanController::class, 'requestReturn'])->name('peminjaman.requestReturn');
Route::delete('/peminjaman/{peminjaman}', [PeminjamanController::class, 'destroy'])->name('peminjaman.destroy');

    });
