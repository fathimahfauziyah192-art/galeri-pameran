<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Karya;

class KaryaController extends Controller
{
    public function show($id)
    {
        $karya = Karya::with('user')
            ->where('status', 'pending')
            ->findOrFail($id);

        return view('admin.show', compact('karya'));
    }

    public function approve($id)
    {
        $karya = Karya::where('status', 'pending')
            ->findOrFail($id);

        $karya->update([
            'status' => 'approved',
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Karya berhasil disetujui!');
    }

    public function reject($id)
    {
        $karya = Karya::where('status', 'pending')
            ->findOrFail($id);

        $karya->update([
            'status' => 'rejected',
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Karya berhasil ditolak.');
    }
}
