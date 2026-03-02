<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // =====================
    // FORM LOGIN
    // =====================
    public function showLogin()
    {
        return view('auth.login');
    }

    // =====================
    // PROSES LOGIN
    // =====================
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        if (Auth::attempt([
            'username' => $request->username,
            'password' => $request->password
        ])) {

            $request->session()->regenerate();

            $role = auth()->user()->role;

          $role = auth()->user()->role;

if ($role === 'admin') {
    return redirect()->route('admin.dashboard');
} elseif ($role === 'petugas') {
    return redirect()->route('petugas.dashboard');
} else {
    return redirect()->route('peminjam.peminjaman.index');
}
        }

        return back()->withErrors([
            'username' => 'Username atau password salah'
        ]);
    }

    // =====================
    // FORM REGISTER (PEMINJAM)
    // =====================
    public function showRegister()
    {
        return view('auth.register');
    }

    // =====================
    // PROSES REGISTER (PEMINJAM)
    // =====================
    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'username' => 'required|unique:users,username',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => 'peminjam',
        ]);

        return redirect('/login')->with('success', 'Register berhasil, silakan login');
    }

    // =====================
    // LOGOUT
    // =====================
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}