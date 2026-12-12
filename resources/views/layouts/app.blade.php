<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'OurKarya — Sistem Informasi Pameran Galeri')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
    @stack('styles')
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-nexora fixed-top">
        <div class="container">
            <a class="navbar-brand navbar-brand-custom" href="{{ route('home') }}">OurKarya</a>
            <button class="navbar-toggler navbar-toggler-custom" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="bar"></span><span class="bar"></span><span class="bar"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-1 mt-3 mt-lg-0">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('karya.index') }}">Karya Pameran</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Kontak</a></li>
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <a href="{{ route('contact') }}" class="btn btn-primary btn-sm-custom w-100">Info Pameran</a>
                    </li>
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm-custom w-100">
                                Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="footer-nexora">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-5 col-md-6">
                    <a class="navbar-brand-custom d-inline-block mb-3" href="{{ route('home') }}" style="color:#fff !important;">OurKarya<span style="color:var(--n-primary)">.</span></a>
                    <p class="text-white-50 mb-4" style="max-width:340px;">Sistem informasi pameran galeri untuk menampilkan katalog karya, profil seniman, dan informasi acara.</p>
                </div>
                <div class="col-lg-3 col-md-6 col-6">
                    <h6>Menu</h6>
                    <a href="{{ route('home') }}">Beranda</a>
                    <a href="{{ route('about') }}">Tentang</a>
                    <a href="{{ route('karya.index') }}">Karya Pameran</a>
                    <a href="{{ route('contact') }}">Kontak</a>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h6>Buletin Pameran</h6>
                    <p class="text-white-50 mb-3">Dapatkan pembaruan jadwal pameran dan katalog karya.</p>
                    <form class="d-flex gap-2 needs-validation" novalidate>
                        <input type="email" class="form-control" placeholder="Alamat email" required style="background:rgba(255,255,255,0.06); border-color:rgba(255,255,255,0.12); color:#fff;">
                        <button class="btn btn-primary flex-shrink-0" type="submit"><i class="bi bi-send"></i></button>
                    </form>
                </div>
            </div>
            <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 text-center text-md-start">
                <p class="mb-0">&copy; 2026 OurKarya. Template dasar oleh Harshad Mahadik &bull; Themewagon.</p>
            </div>
        </div>
    </footer>

    <button class="back-to-top" aria-label="Back to top"><i class="bi bi-arrow-up"></i></button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    @stack('scripts')
</body>

</html>