<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\LogAktivitas;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();
        return view('admin.user.index', compact('users'));
    }

    public function create()
    {
        return view('admin.user.create');
    }

   public function store(Request $request)
  {
  $request->validate([
    'nama' => 'required',
    'username' => 'required|unique:users',
    'role' => 'required|in:admin,petugas,peminjam',
    'password' => 'required|min:6',
   ]);

    $user = User::create([
    'nama' => $request->nama,
    'username' => $request->username,
    'role' => $request->role,
    'password' => Hash::make($request->password),
  ]);

    // 🔹 LOG AKTIVITAS
    LogAktivitas::create([
        'user_id'   => auth()->id(),
        'aktivitas' => 'Menambahkan user: ' . $user->name . ' (' . $user->role . ')',
        'waktu'     => now(),
    ]);

    return redirect()->route('admin.user.index')
        ->with('success', 'User berhasil ditambahkan');
}

    public function edit(User $user)
    {
        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $request, User $user)
   {
   $request->validate([
    'nama' => 'required',
    'username' => 'required|unique:users,username,' . $user->id,
    'role' => 'required',
    ]);

      $data = $request->only('nama', 'username', 'role');

      if ($request->password) {
      $data['password'] = Hash::make($request->password);
     }

     $user->update($data);

      // 🔹 LOG AKTIVITAS
      LogAktivitas::create([
        'user_id'   => auth()->id(),
        'aktivitas' => 'Mengubah data user: ' . $user->name,
        'waktu'     => now(),
      ]);

       return redirect()->route('admin.user.index')
        ->with('success', 'User berhasil diupdate');
     }

    public function destroy(User $user)
    {
    $nama = $user->name;

    $user->delete();

    // 🔹 LOG AKTIVITAS
    LogAktivitas::create([
        'user_id'   => auth()->id(),
        'aktivitas' => 'Menghapus user: ' . $nama,
        'waktu'     => now(),
    ]);

    return back()->with('success', 'User berhasil dihapus');
}

}