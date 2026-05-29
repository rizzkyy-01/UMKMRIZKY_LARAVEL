<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login'); // Mengarah ke resources/views/auth/login.blade.php
    }

    public function login(Request $request)
    {
        // Validasi input dulu biar aman
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $credentials = $request->only('username', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // Cek role: Jika admin ke dashboard, jika pelanggan ke index
            if (Auth::user()->role == 'admin') {
                return redirect()->intended('/admin/dashboard');
            }
            return redirect()->intended('/');
        }

        return back()->with('error', 'Username atau password salah!');
    }

    // --- TAMBAHAN FITUR REGISTER ---
    public function showRegister()
    {
        return view('auth.register'); // Pastikan file ini ada di resources/views/auth/register.blade.php
    }

    public function register(Request $request)
    {
        // Sesuai kolom di tabel user: nama, email, username, password, hp, alamat
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:users',
            'username' => 'required|unique:users',
            'password' => 'required|min:6',
            'hp' => 'required',
            'alamat' => 'required',
        ]);

        try {
            User::create([
                'nama' => $request->nama,
                'email' => $request->email,
                'username' => $request->username,
                'password' => $request->password, // Gak pakai Hash::make lagi karena dicasting otomatis di Model User
                'hp' => $request->hp,
                'alamat' => $request->alamat,
                'role' => 'pelanggan', // Default sebagai pelanggan
            ]);

            return redirect()->route('login')->with('success', 'Akun berhasil dibuat! Silakan login.');

        } catch (\Exception $e) {
            // Jika ada masalah di database/system, baris ini bakal nampilin error aslinya di browser lu
            dd($e->getMessage());
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}