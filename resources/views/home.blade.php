@extends('layouts.app')
@section('title', 'Beranda — OurKarya')
@section('content')

<header class="hero">
    <div class="container">

        @if (session('success'))
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
        @endif

        <span class="eyebrow">Wadah Apresiasi &amp; Proses Kreatif</span>
        <h1 class="mb-3">Pamerkan <span class="text-primary-custom">karya</span> dan ceritakan prosesnya.</h1>
        <p class="fs-5 mb-4" style="max-width:560px;">Temukan karya terbaik, kenali sang kreator, dan baca kisah di balik pembuatannya di Our Karya.</p>
        <div class="d-flex flex-wrap gap-3">
            <a href="{{ route('karya.index') }}" class="btn btn-primary btn-lg-custom">Jelajahi Karya</a>
            <a href="{{ route('cerita.index') }}" class="btn btn-light-custom btn-lg-custom">Baca Ruang Cerita</a>
        </div>
    </div>
</header>

<section class="section bg-soft">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="eyebrow">Kurasi Pilihan</span>
                <h2 class="section-title mb-0">Karya Unggulan</h2>
            </div>
            <a href="{{ route('karya.index') }}" class="card-link-arrow">Semua karya <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-4">
            @foreach ($karyaUnggulan as $karya)
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('karya.show', $karya['slug']) }}" class="portfolio-card d-block">
                    <img src="{{ asset('images/' . $karya['gambar']) }}" alt="{{ $karya['judul'] }}">
                    <div class="portfolio-overlay">
                        <span>{{ $karya['kategori'] }} · {{ $karya['kreator'] }}</span>
                        <h5>{{ $karya['judul'] }}</h5>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-7">
                <span class="eyebrow">Jurnal Proses</span>
                <h2 class="section-title">Ruang Cerita Terbaru</h2>
                @foreach ($ceritaTerbaru as $cerita)
                <div class="card-premium mb-3">
                    <span class="tag-pill">{{ $cerita['topik'] }}</span>
                    <h3 class="card-title"><a href="{{ route('cerita.show', $cerita['slug']) }}" class="text-decoration-none text-navy">{{ $cerita['judul'] }}</a></h3>
                    <p class="small mb-2">{{ $cerita['ringkasan'] }}</p>
                    <small class="text-slate-light">Oleh {{ $cerita['kreator'] }}</small>
                </div>
                @endforeach
            </div>
            <div class="col-lg-5">
                <div class="widget mb-4">
                    <h5>Kreator Populer</h5>
                    <ul class="widget-link-list">
                        @foreach ($kreatorPopuler as $kreator)
                        <li>
                            <a href="{{ route('kreator.show', $kreator['username']) }}" class="text-decoration-none text-navy fw-semibold">{{ $kreator['nama'] }}</a>
                            <span>{{ $kreator['asal'] }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
                <div class="widget bg-gradient-dark text-white border-0">
                    <span class="badge-soft mb-2 d-inline-block">Highlight News</span>
                    <h5 class="text-white">{{ $newsHighlight['judul'] }}</h5>
                    <p class="text-white-50 small mb-3">{{ $newsHighlight['ringkasan'] }}</p>
                    <a href="{{ route('news.index') }}" class="btn btn-primary btn-sm-custom">Lihat Info Pameran</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection