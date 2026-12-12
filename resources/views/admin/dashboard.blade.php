@extends('layouts.app')

@section('content')

<div class="container py-5">

    <h2 class="fw-bold mb-2">Dashboard Admin</h2>
    <p class="text-muted mb-4">
        Selamat datang di halaman pengelolaan OurKarya!
    </p>

    <div class="row g-3">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <h6 class="text-muted">Total Karya</h6>
                <h2 class="fw-bold">{{ $totalKarya }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <h6 class="text-muted">Menunggu Review</h6>
                <h2 class="fw-bold">{{ $karyaPending }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <h6 class="text-muted">Laporan Pending</h6>
                <h2 class="fw-bold">{{ $laporanPending }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <h6 class="text-muted">Total Komentar</h6>
                <h2 class="fw-bold">{{ $totalKomentar }}</h2>
            </div>
        </div>

    </div>

    {{-- Daftar Karya Menunggu Review --}}
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">Karya Menunggu Review</h5>

            @if ($daftarKarya->isEmpty())
            <p class="text-muted mb-0">
                Belum ada karya yang menunggu persetujuan.
            </p>
            @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Judul Karya</th>
                            <th>Kreator</th>
                            <th>Kategori</th>
                            <th>Tanggal Upload</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($daftarKarya as $karya)
                        <tr>
                            <td>
                                <a href="{{ route('admin.karya.show', $karya->id) }}"
                                    class="text-decoration-none fw-semibold">
                                    {{ $karya->judul }}
                                </a>
                            </td>
                            <td>{{ $karya->user->name }}</td>
                            <td>{{ $karya->kategori }}</td>
                            <td>{{ $karya->created_at->format('d M Y') }}</td>
                            <td>
                                <span class="badge bg-warning text-dark">
                                    Menunggu Review
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif

        </div>
    </div>

</div>

@endsection