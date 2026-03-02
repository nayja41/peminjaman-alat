<?php

namespace App\Http\Controllers;
use App\Models\Alat;
use App\Models\Kategori;
use Illuminate\Http\Request;

class AlatController extends Controller
{
    public function index()
    {
        $alat = Alat::with('kategori')->get();
        return view('admin.alat.index', compact('alat'));
    }

    public function create()
    {
        $kategori = Kategori::all();
        return view('admin.alat.create', compact('kategori'));
    }

   public function store(Request $request)
{
    $request->validate([
        'nama_alat' => 'required',
        'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'stok' => 'required|integer|min:0',
        'kategori_id' => 'required'
    ]);

    $data = $request->all();

    if ($request->hasFile('gambar')) {
        $data['gambar'] = $request->file('gambar')->store('gambar_alat', 'public');
    }

    Alat::create($data);

    return redirect()->route('admin.alat.index')
        ->with('success', 'Alat berhasil ditambahkan');
}

    public function edit(Alat $alat)
    {
        $kategori = Kategori::all();
        return view('admin.alat.edit', compact('alat', 'kategori'));
    }

public function update(Request $request, Alat $alat)
{
    $request->validate([
        'nama_alat' => 'required',
        'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'stok' => 'required|integer|min:0',
        'kategori_id' => 'required'
    ]);

    $data = $request->all();

    if ($request->hasFile('gambar')) {

        // Hapus gambar lama jika ada
        if ($alat->gambar && file_exists(storage_path('app/public/' . $alat->gambar))) {
            unlink(storage_path('app/public/' . $alat->gambar));
        }

        // Simpan gambar baru
        $data['gambar'] = $request->file('gambar')->store('gambar_alat', 'public');
    }

    $alat->update($data);

    return redirect()->route('admin.alat.index')
        ->with('success', 'Alat berhasil diupdate');
}

    public function destroy(Alat $alat)
{
    if ($alat->gambar && file_exists(storage_path('app/public/' . $alat->gambar))) {
        unlink(storage_path('app/public/' . $alat->gambar));
    }

    $alat->delete();

    return redirect()->route('admin.alat.index')
        ->with('success', 'Alat berhasil dihapus');
}

    public function daftarAlat()
{
    $alat = Alat::with('kategori')->get();
    return view('peminjam.alat.index', compact('alat'));
}
}
