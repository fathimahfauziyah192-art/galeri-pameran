<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('home');
        }

        return back()->withErrors([
            'email' => 'Email atau password yang dimasukkan salah.',
        ])->onlyInput('email');
    }

    public function register(Request $request)
    {
        $data = $_POST;

        if (isset($data['register'])) {
            // Mengecek apakah email sudah digunakan
            if (User::where('email', $data['email'])->exists()) {
                return back()->withErrors(['error' => 'Email ini sudah digunakan. Gunakan email lain.']);
            }
            // Mengecek konfirmasi password
            if ($data['password'] !== $data['konfirmasi_password']) {
                return back()->withErrors(['error' => 'Password dan konfirmasi password tidak cocok.']);
            }
            // Menyimpan pengguna baru
            else {
                User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => Hash::make($data['password']),
                ]);

                return redirect('/login')->with('success', 'Registrasi berhasil! Silakan kembali login.');
            }
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
