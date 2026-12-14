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

    public function edit($id)
    {
        $karya = Karya::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('karya.edit', compact('karya'));
    }

    public function update(Request $request, $id)
    {
        $karya = Karya::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'deskripsi' => 'required|string',
        ]);

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')
                ->store('karya', 'public');
            $karya->gambar = $gambar;
        }

        $karya->judul = $validated['judul'];
        $karya->slug = Str::slug($validated['judul']) . '-' . uniqid();
        $karya->kategori = $validated['kategori'];
        $karya->deskripsi = $validated['deskripsi'];
        $karya->status = 'pending';
        $karya->save();

        return redirect()->route('home')
            ->with('success', 'Karya berhasil diperbarui dan menunggu persetujuan admin.');
    }

    public function destroy($id)
    {
        $karya = Karya::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $karya->delete();

        return redirect()->route('home')
            ->with('success', 'Karya berhasil dihapus.');
    }
}
