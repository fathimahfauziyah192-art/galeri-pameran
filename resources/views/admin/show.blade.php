@extends('layouts.app')

@section('content')

<div class="container py-5">

    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary mb-4">
        <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
    </a>

    <h2 class="fw-bold mb-4">Detail Review Karya</h2>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="row g-4">

                {{-- Gambar Karya --}}
                <div class="col-md-5">
                    <img
                        src="{{ asset('storage/' . $karya->gambar) }}"
                        alt="{{ $karya->judul }}"
                        class="img-fluid rounded">
                </div>

                {{-- Informasi Karya --}}
                <div class="col-md-7">

                    <span class="badge bg-warning text-dark mb-3">
                        Menunggu Review
                    </span>

                    <h3 class="fw-bold">{{ $karya->judul }}</h3>

                    <p class="text-muted">
                        Kategori: {{ $karya->kategori }}
                    </p>

                    <hr>

                    <h6 class="fw-bold">Informasi Kreator</h6>
                    <p class="mb-1">
                        Nama: {{ $karya->user->name }}
                    </p>
                    <p class="mb-3">
                        Email: {{ $karya->user->email }}
                    </p>

                    <h6 class="fw-bold">Deskripsi Karya</h6>
                    <p>{{ $karya->deskripsi }}</p>

                    <p class="text-muted small">
                        Diunggah pada:
                        {{ $karya->created_at->format('d M Y, H:i') }}
                    </p>

                </div>

            </div>

        </div>
    </div>

</div>

{{-- Aksi Admin --}}
<hr class="my-4">

<div class="d-flex gap-2 justify-content-end">

    {{-- Tombol Tolak --}}
    <form action="{{ route('admin.karya.reject', $karya->id) }}"
        method="POST"
        onsubmit="return confirm('Apakah kamu yakin ingin menolak karya ini?')">
        @csrf

        <button type="submit" class="btn btn-danger">
            <i class="bi bi-x-circle me-1"></i>
            Tolak Karya
        </button>
    </form>

    {{-- Tombol Terima --}}
    <form action="{{ route('admin.karya.approve', $karya->id) }}"
        method="POST"
        onsubmit="return confirm('Apakah kamu yakin ingin menyetujui karya ini?')">
        @csrf

        <button type="submit" class="btn btn-success">
            <i class="bi bi-check-circle me-1"></i>
            Terima Karya
        </button>
    </form>

</div>

@endsection