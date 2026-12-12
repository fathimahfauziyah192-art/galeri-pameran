<?php

namespace App\Http\Controllers;

use App\Models\Karya;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class KaryaController extends Controller
{
    public function create()
    {
        return view('karya.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'deskripsi' => 'required|string',
        ]);

        $gambar = $request->file('gambar')
            ->store('karya', 'public');

        Karya::create([
            'user_id' => auth::id(),
            'judul' => $validated['judul'],
            'slug' => Str::slug($validated['judul']) . '-' . uniqid(),
            'kategori' => $validated['kategori'],
            'gambar' => $gambar,
            'deskripsi' => $validated['deskripsi'],
            'status' => 'pending',
        ]);

        return redirect()->route('home')
            ->with('success', 'Karya berhasil diunggah dan menunggu persetujuan admin.');
    }
}
