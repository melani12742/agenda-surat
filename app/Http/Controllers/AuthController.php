<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Tampilkan halaman login
    public function showLogin()
    {
        // Jika sudah login, redirect ke dashboard
        if (Auth::check()) {
            return redirect()->route('surat.index');
        }
        return view('login');
    }

    // Proses login
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Cari user berdasarkan email atau name
        $user = User::where('email', $request->username)
            ->orWhere('name', $request->username)
            ->first();

        // Cek user dan password
        if ($user && Hash::check($request->password, $user->password)) {
            // Login menggunakan Auth facade
            Auth::login($user);

            // Redirect ke dashboard
            return redirect()->route('surat.index')->with('success', 'Selamat datang, ' . $user->name . '!');
        }

        // Jika gagal
        return back()->with('error', 'Username atau password salah!')->withInput();
    }

    // Tampilkan halaman register
    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('surat.index');
        }
        return view('register');
    }

    // Proses register
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        // Buat user baru
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'guest', // Default role guest
        ]);

        // Login otomatis setelah register
        Auth::login($user);

        return redirect()->route('surat.index')->with('success', 'Registrasi berhasil! Selamat datang!');
    }

    // Proses logout
    public function logout()
    {
        Auth::logout();
        session()->flush();
        return redirect()->route('landing')->with('success', 'Anda berhasil logout!');
    }
}