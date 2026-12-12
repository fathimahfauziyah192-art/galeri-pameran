<!-- Komponen Profil Kreator: nama kreator, daerah asal, email, biografi singkat, kumpulan karya, dan artikel ruang cerita milik si kreator -->
@extends('layouts.app')
@section('title', $kreator['nama'] . ' — Profil Kreator')

@section('content')
<header class="page-header">
    <div class="container">
        <h1 class="mb-2">{{ $kreator['nama'] }}</h1>
        <div class="breadcrumb-custom">
            <a href="{{ route('home') }}">Beranda</a> <span>/</span> <span class="active">Profil Kreator</span>
        </div>
    </div>
</header>

<section class="section">
    <div class="container">
        <div class="card-premium mb-5">
            <div class="row align-items-center g-4">
                <div class="col-md-3 text-center">
                    <img src="{{ asset('images/' . ($kreator['foto'] ?? 'avatar-default.jpg')) }}" alt="{{ $kreator['nama'] }}" class="rounded-circle" style="width:120px; height:120px; object-fit:cover;">
                </div>
                <div class="col-md-9">
                    <h2 class="mb-1">{{ $kreator['nama'] }}</h2>
                    <p class="text-slate small mb-2">
                        <i class="bi bi-geo-alt me-1"></i>{{ $kreator['asal'] }} &nbsp;·&nbsp;
                        <i class="bi bi-envelope me-1"></i>{{ $kreator['email'] }}
                    </p>
                    <p class="mb-0">{{ $kreator['bio'] }}</p>
                </div>
            </div>
        </div>

        <h3 class="mb-4">Karya Kreator</h3>
        <div class="row g-4 mb-5">
            @forelse ($kreator['karya'] as $karya)
            <div class="col-md-6 col-lg-4">
                <div class="card-premium h-100">
                    <img src="{{ asset('images/' . $karya['gambar']) }}" alt="{{ $karya['judul'] }}" class="rounded-img mb-3" style="aspect-ratio:4/3; object-fit:cover;">
                    <span class="tag-pill">{{ $karya['kategori'] }}</span>
                    <h4 class="card-title">{{ $karya['judul'] }}</h4>
                    <a href="{{ route('karya.show', $karya['slug']) }}" class="card-link-arrow">Lihat Karya <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
            @empty
            <p class="text-slate">Belum ada karya yang diunggah.</p>
            @endforelse
        </div>

        <h3 class="mb-4">Artikel Ruang Cerita</h3>
        <div class="row g-4">
            @forelse ($kreator['cerita'] as $cerita)
            <div class="col-md-6">
                <div class="card-premium h-100">
                    <span class="tag-pill">{{ $cerita['topik'] }}</span>
                    <h4 class="card-title">{{ $cerita['judul'] }}</h4>
                    <p class="small">{{ $cerita['ringkasan'] }}</p>
                    <a href="{{ route('cerita.show', $cerita['slug']) }}" class="card-link-arrow">Baca Artikel <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
            @empty
            <p class="text-slate">Belum ada artikel Ruang Cerita.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection