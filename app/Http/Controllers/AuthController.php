<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    // 🔹 Tampilkan halaman register
    public function showRegister()
    {
        return view('auth.register');
    }

   // 🔹 Proses registrasi user baru
public function register(Request $request)
{
    // Validasi input dengan custom message
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users', // cek email unik
        'password' => 'required|min:6',
    ], [
        'email.unique' => 'Email sudah terdaftar, silakan gunakan email lain.', // <-- custom message
    ]);

    // Simpan user baru ke database
    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
    ]);

    return redirect('/login')->with('success', 'Registrasi berhasil! Silakan login.');
}


    // 🔹 Tampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // 🔹 Proses login user
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->with('error', 'Email atau password salah.');
    }

    // 🔹 Dashboard setelah login
    public function dashboard()
    {
        return view('dashboard');
    }

    // 🔹 Logout user
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Kamu telah logout.');
    }
}
