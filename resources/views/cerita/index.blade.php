<!-- Daftar Artikel Cerita -->
@extends('layouts.app')

@section('title', 'Ruang Cerita — OurKarya')

@section('content')
<header class="page-header">
    <div class="container">
        <h1 class="mb-2">Ruang Cerita</h1>
        <div class="breadcrumb-custom">
            <a href="{{ route('home') }}">Beranda</a> <span>/</span> <span class="active">Ruang Cerita</span>
        </div>
    </div>
</header>

<section class="section">
    <div class="container">
        <div class="row g-4">
            @foreach ($ceritaList as $cerita)
            <div class="col-md-6 col-lg-4">
                <div class="card-premium h-100 d-flex flex-column">
                    <img src="{{ asset('images/' . $cerita['gambar']) }}" alt="{{ $cerita['judul'] }}" class="rounded-img mb-3" style="aspect-ratio:16/10; object-fit:cover;">
                    <span class="tag-pill">{{ $cerita['topik'] }}</span>
                    <h3 class="card-title">{{ $cerita['judul'] }}</h3>
                    <p class="small flex-grow-1">{{ $cerita['ringkasan'] }}</p>
                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <span class="small text-slate">{{ $cerita['kreator'] }}</span>
                        <a href="{{ route('cerita.show', $cerita['slug']) }}" class="card-link-arrow">Baca <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection