<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller {
    public function showLogin() { 
        return view('auth.login'); 
    }

    public function showRegister() { 
        return view('auth.register'); 
    }

    public function register(Request $request) {
        // Tambahkan validasi agar data yang masuk benar
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users', // Cek apakah username sudah dipakai
            'password' => 'required|min:1',
            'role' => 'required'
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username, // Ganti email jadi username
            'password' => Hash::make($request->password),
            'role' => $request->role, 
        ]);

        return redirect()->route('login')->with('success', 'Registrasi Berhasil!');
    }

    public function login(Request $request) {
        // Kita ambil 'username' dan 'password' dari inputan form
        $credentials = $request->only('username', 'password');

        if (Auth::attempt($credentials)) {
            if (Auth::user()->role == 'admin') {
                return redirect()->route('aspirasi.admin');
            }
            return redirect()->route('aspirasi.index');
        }

        // Jika gagal, kembalikan pesan error sesuai kolomnya
        return back()->with('error', 'Username atau Password Salah');
    }

    public function logout() {
        Auth::logout();
        return redirect()->route('login');
    }
}