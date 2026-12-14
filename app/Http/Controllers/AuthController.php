<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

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
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'konfirmasi_password' => 'required|same:password',
        ], [
            'email.unique' => 'Email ini sudah digunakan. Gunakan email lain.',
            'konfirmasi_password.same' => 'Password dan konfirmasi password tidak cocok.',
        ]);

        $username = Str::slug($validated['name']);
        $slugAwal = $username;
        $angka = 1;

        while (User::where('username', $username)->exists()) {
            $username = $slugAwal . '-' . $angka++;
        }

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'username' => $username,
        ]);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil! Silakan kembali login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
