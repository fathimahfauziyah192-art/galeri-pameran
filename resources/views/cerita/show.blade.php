<!-- Detail Artikel Cerita -->
@extends('layouts.app')

@section('title', $cerita['judul'] . ' — Ruang Cerita')

@section('content')
<header class="page-header">
    <div class="container">
        <span class="tag-pill" style="background:rgba(255,255,255,0.1); color:#fff;">{{ $cerita['topik'] }}</span>
        <h1 class="mb-2">{{ $cerita['judul'] }}</h1>
        <div class="breadcrumb-custom">
            <a href="{{ route('home') }}">Beranda</a> <span>/</span> <a href="{{ route('cerita.index') }}">Ruang Cerita</a> <span>/</span> <span class="active">Artikel</span>
        </div>
    </div>
</header>

<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <p class="text-slate-light small mb-3">Ditulis oleh <a href="{{ route('kreator.show', $cerita['kreator_username']) }}" class="fw-semibold text-navy text-decoration-none">{{ $cerita['kreator'] }}</a></p>
                <img src="{{ asset('images/' . $cerita['gambar']) }}" alt="{{ $cerita['judul'] }}" class="rounded-img w-100 mb-4" style="aspect-ratio:16/9; object-fit:cover;">
                <div class="mb-4">{!! nl2br(e($cerita['konten'])) !!}</div>

                @if (!empty($cerita['karya_slug']))
                <div class="widget bg-soft mb-4">
                    <small class="text-slate-light d-block">Karya yang diceritakan</small>
                    <a href="{{ route('karya.show', $cerita['karya_slug']) }}" class="fw-bold text-navy text-decoration-none">{{ $cerita['karya_judul'] ?? 'Lihat Karya Terkait' }} →</a>
                </div>
                @endif

                <div class="d-flex gap-2 pt-3 border-top">
                    <button type="button" class="btn btn-primary btn-sm-custom"><i class="bi bi-heart me-1"></i> Suka</button>
                    <button type="button" class="btn btn-light-custom btn-sm-custom text-danger"><i class="bi bi-flag me-1"></i> Laporkan</button>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection