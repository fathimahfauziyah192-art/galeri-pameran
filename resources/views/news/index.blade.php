<!-- Komponen News: informasi pameran, berita kegiatan kreatif/kreator, serta karya yang paling banyak dilihat atau disukai. -->
@extends('layouts.app')

@section('title', 'News & Pameran — OurKarya')

@section('content')
<header class="page-header">
    <div class="container">
        <h1 class="mb-2">News &amp; Informasi Pameran</h1>
        <div class="breadcrumb-custom">
            <a href="{{ route('home') }}">Beranda</a> <span>/</span> <span class="active">News</span>
        </div>
    </div>
</header>

<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <span class="eyebrow">Agenda &amp; Berita</span>
                <h2 class="section-title mb-4">Pameran &amp; Kegiatan Terbaru</h2>
                @foreach ($newsList as $item)
                <div class="card-premium mb-4">
                    <small class="text-primary-custom fw-semibold d-block mb-1">{{ $item['tanggal'] }} · {{ $item['lokasi'] ?? 'Galeri OurKarya' }}</small>
                    <h3 class="card-title">{{ $item['judul'] }}</h3>
                    <p class="mb-0">{{ $item['deskripsi'] }}</p>
                </div>
                @endforeach
            </div>

            <div class="col-lg-4">
                <div class="widget">
                    <h5>Karya Paling Diminati</h5>
                    <ul class="widget-link-list">
                        @foreach ($karyaPopuler as $populer)
                        <li>
                            <a href="{{ route('karya.show', $populer['slug']) }}" class="text-decoration-none text-navy fw-semibold">{{ $populer['judul'] }}</a>
                            <span>{{ $populer['likes'] }} suka</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection