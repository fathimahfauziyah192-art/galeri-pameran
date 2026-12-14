<!-- Komponen Profil Kreator: nama kreator, daerah asal, email, biografi singkat, kumpulan karya, dan artikel ruang cerita milik si kreator -->
@extends('layouts.app')
@section('title', $kreator->name . ' — Profil Kreator')
@php
use Illuminate\Support\Facades\Auth;
@endphp

@section('content')
<header class="page-header">
    <div class="container">
        <h1 class="mb-2">{{ $kreator->name }}</h1>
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
                    <img src="{{ asset('images/' . ($kreator->foto ?? 'avatar-default.jpg')) }}" alt="{{ $kreator->name }}" class="rounded-circle" style="width:120px; height:120px; object-fit:cover;">
                </div>
                <div class="col-md-9">
                    <h2 class="mb-1">{{ $kreator->name }}</h2>
                    <p class="text-slate small mb-2">
                        <i class="bi bi-envelope me-1"></i>{{ $kreator->email }}
                    </p>
                    <p class="mb-0 text-slate">
                        Kreator di OurKarya
                    </p>
                </div>
            </div>
        </div>

        <h3 class="mb-4">Karya Kreator</h3>
        <div class="row g-4 mb-5">
            @forelse ($kreator->karyas as $karya)
            <div class="col-md-6 col-lg-4">
                <div class="card-premium h-100">
                    <img src="{{ asset('images/' . $karya->gambar) }}" alt="{{ $karya->judul }}" class="rounded-img mb-3" style="aspect-ratio:4/3; object-fit:cover;">
                    <span class="tag-pill">{{ $karya->kategori }}</span>
                    <h4 class="card-title">{{ $karya->judul }}</h4>
                    <a href="{{ route('karya.show', $karya->slug) }}" class="card-link-arrow">Lihat Karya <i class="bi bi-arrow-right"></i></a>

                    @if (Auth::id() === $kreator->id)
                    <a href="{{ route('karya.edit', $karya->id) }}" class="btn btn-outline-primary btn-sm mt-2">Edit Karya</a>

                    <form action="{{ route('karya.destroy', $karya->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm mt-2" onclick="return confirm('Apakah kamu yakin ingin menghapus karya ini?')">Hapus Karya</button>
                    </form>
                    @endif
                </div>
            </div>
            @empty
            <p class="text-slate">Belum ada karya yang diunggah.</p>
            @endforelse
        </div>

        <h3 class="mb-4">Artikel Ruang Cerita</h3>
        <div class="row g-4">
            <div class="col-12">
                <p class="text-slate">Belum ada artikel Ruang Cerita.</p>
            </div>
        </div>
    </div>
</section>
@endsection