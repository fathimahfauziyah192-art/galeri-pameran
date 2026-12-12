<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Karya;
use App\Models\Laporan;
use App\Models\Komentar;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKarya = Karya::count();

        $karyaPending = Karya::where('status', 'pending')->count();

        $laporanPending = Laporan::where('status', 'pending')->count();

        $totalKomentar = Komentar::count();

        $daftarKarya = Karya::with('user')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalKarya',
            'karyaPending',
            'laporanPending',
            'totalKomentar',
            'daftarKarya'
        ));
    }
}
