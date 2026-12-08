<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => ['required'],
            'password' => ['required'],
        ]);

        $pengguna = Pengguna::where('login', $credentials['login'])->first();

        if ($pengguna && Hash::check($credentials['password'], $pengguna->password)) {
            session(['user' => $pengguna]);
            
            if ($pengguna->peran === 'penjual') {
                return redirect()->route('penjual.dashboard');
            }
            return redirect()->route('pelanggan.menu');
        }

        return back()->withErrors([
            'login' => 'Login atau password salah.',
        ]);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'login' => 'required|unique:pengguna',
            'password' => 'required|min:6',
        ]);

        Pengguna::create([
            'nama' => $validated['nama'],
            'login' => $validated['login'],
            'password' => Hash::make($validated['password']),
            'peran' => 'pelanggan',
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil, silakan login.');
    }

    public function logout()
    {
        session()->forget('user');
        return redirect()->route('login');
    }
}
