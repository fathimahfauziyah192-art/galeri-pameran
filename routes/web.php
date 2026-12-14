<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\KaryaController;
use App\Http\Controllers\Admin\KaryaController as AdminKaryaController;
use App\Models\Karya;
use App\Models\User;

// Halaman Login 
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Proses Login
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// Halaman Registrasi
Route::get('/register', function () {
    return view('auth.register');
})->name('register');

// Proses Registrasi
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

// Halaman Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


$sampleKarya = [
    [
        'slug' => 'mawar-putih-rembulan',
        'judul' => 'Mawar Putih Rembulan',
        'kategori' => 'Lukisan',
        'kreator' => 'Adny Silvia',
        'kreator_username' => 'arsipadvy',
        'asal_kreator' => 'Bekasi',
        'gambar' => 'mawarputihadny.jpeg',
        'likes' => 72,
        'deskripsi' => 'Menghadirkan terangnya bulan yang menghiasi mawar putih',
    ],
    [
        'slug' => 'jejak-ruang-kota',
        'judul' => 'Jejak Ruang Kota',
        'kategori' => 'Seni Visual',
        'kreator' => 'Rahma Uzyah',
        'kreator_username' => 'rahma-uzyah',
        'asal_kreator' => 'Subang, Jawa Barat',
        'gambar' => 'jejakkotarahma.jpeg',
        'likes' => 60,
        'deskripsi' => 'Sudut-sudut kota yang memadukan komposisi geometris dan catatan lapangan untuk riset pameran.',
    ],
];

$sampleCerita = [
    [
        'slug' => 'proses-lukisan-mawar-putih-rembulan',
        'judul' => 'Proses Inspirasi Lukisan Mawar Putih Rembulan',
        'topik' => 'Proses Kreatif',
        'kreator' => 'Adny Silvia',
        'kreator_username' => 'arsipadvy',
        'gambar' => 'mawarputihadny.jpeg',
        'ringkasan' => 'Renungan malam ditemani bulan dan mawar putih',
        'konten' => "Proses pembuatan karya ini dimulai dari renungan di malam hari.\n\nSetelah menemukan komposisi dan posisi yang pas, mulailah kuas menari mengabadikan malam itu di balkon rumah",
        'karya_slug' => 'mawar-putih-rembulan',
        'karya_judul' => 'Mawar Putih Rembulan',
    ],
];

$sampleKreator = [
    'arsipadvy' => [
        'username' => 'arsipadvy',
        'nama' => 'Adny Silvia',
        'asal' => 'Bekasi, Jawa Barat',
        'email' => 'arsilvip@ourkarya.local',
        'foto' => 'kreator-1.jpg',
        'bio' => 'Pelukis yang mengeksplorasi suasana ruang, cahaya, dan narasi keseharian.',
        'karya' => [$sampleKarya[0]],
        'cerita' => [$sampleCerita[0]],
    ],
    'rahma-uzyah' => [
        'username' => 'rahma-uzyah',
        'nama' => 'Rahma Uzyah',
        'asal' => 'Subang, Jawa Barat',
        'email' => 'rahma@ourkarya.local',
        'foto' => 'kreator-2.jpg',
        'bio' => 'Mendokumentasikan dinamika keseharian ruang dan cerita komunitas.',
        'karya' => [$sampleKarya[1]],
        'cerita' => [],
    ],
];

$sampleNews = [
    [
        'tanggal' => '23 Februari 2026',
        'lokasi' => 'Galeri Utama OurKarya',
        'judul' => 'Pembukaan Pameran Tematik: Ruang & Cerita',
        'deskripsi' => 'Menghadirkan karya pilihan kreator beserta sesi diskusi proses kreatif.',
        'ringkasan' => 'Ringkasan karya disini',
    ],
];

Route::get('/tentang', function () use ($sampleKarya) {
    return view('about', [
        'karyaUnggulan' => $sampleKarya,
    ]);
})->name('about');

Route::get('/kontak', function () {
    return view('contact');
})->name('contact');

Route::get('/', function () use ($sampleCerita, $sampleKreator, $sampleNews) {

    $karyaUnggulan = Karya::with('user')
        ->where('status', 'approved')
        ->latest()
        ->take(3)
        ->get();

    return view('home', [
        'karyaUnggulan' => $karyaUnggulan,
        'ceritaTerbaru' => $sampleCerita,
        'kreatorPopuler' => array_values($sampleKreator),
        'newsHighlight' => $sampleNews[0],
    ]);
})->name('home');

Route::get('/karya', function () {
    $karyaList = Karya::with('user')
        ->where('status', 'approved')
        ->latest()
        ->get();

    return view('karya.index', [
        'kategoriList' => ['Lukisan', 'Seni Visual', 'Fotografi', 'Seni Digital'],
        'karyaList' => $karyaList,
    ]);
})->name('karya.index');

// Route pengguna yang sudah login 
Route::middleware(['auth'])->group(function () {
    Route::get('/karya/create', [KaryaController::class, 'create'])
        ->name('karya.create');

    Route::post('/karya', [KaryaController::class, 'store'])
        ->name('karya.store');

    // Route untuk mengedit karya
    Route::get('/karya/{id}/edit', [KaryaController::class, 'edit'])
        ->name('karya.edit');

    // Route untuk memperbarui karya
    Route::put('/karya/{id}', [KaryaController::class, 'update'])
        ->name('karya.update');

    // Route untuk menghapus karya
    Route::delete('/karya/{id}', [KaryaController::class, 'destroy'])
        ->name('karya.destroy');
});

Route::get('/karya/{slug}', function (string $slug) {
    $karya = Karya::with('user')
        ->where('slug', $slug)
        ->where('status', 'approved')
        ->firstOrFail();

    return view('karya.show', [
        'karya' => $karya,
        'ceritaTerkait' => [],
    ]);
})->name('karya.show');

Route::get('/ruang-cerita', function () use ($sampleCerita) {
    return view('cerita.index', [
        'ceritaList' => $sampleCerita,
    ]);
})->name('cerita.index');

Route::get('/ruang-cerita/{slug}', function (string $slug) use ($sampleCerita) {
    $cerita = collect($sampleCerita)->firstWhere('slug', $slug) ?? $sampleCerita[0];

    return view('cerita.show', [
        'cerita' => $cerita,
    ]);
})->name('cerita.show');

Route::get('/news', function () use ($sampleNews, $sampleKarya) {
    return view('news.index', [
        'newsList' => $sampleNews,
        'karyaPopuler' => $sampleKarya,
    ]);
})->name('news.index');

Route::get('/kreator/{username}', function (string $username) {
    $kreator = User::where('username', $username)->firstOrFail();
    $kreator->load(['karyas' => function ($query) use ($kreator) {
        // jika yang membuka bukan pemilik profil,
        // hanya menampilkan karya yang sudah disetujui
        if (Auth::id() !== $kreator->id) {
            $query->where('status', 'approved');
        }
        $query->latest();
    }]);

    return view('kreator.show', [
        'kreator' => $kreator,
    ]);
})->name('kreator.show');

// Route untuk halaman admin

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/admin/karya/{id}', [AdminKaryaController::class, 'show'])
        ->name('admin.karya.show');

    // Menyetujui karya
    Route::post('/admin/karya/{id}/approve', [AdminKaryaController::class, 'approve'])
        ->name('admin.karya.approve');

    // Menolak karya
    Route::post('/admin/karya/{id}/reject', [AdminKaryaController::class, 'reject'])
        ->name('admin.karya.reject');
});
