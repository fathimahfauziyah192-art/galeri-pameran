<!-- Detail Karya  -->
@extends('layouts.app')

@section('title', $karya['judul'] . ' — OurKarya')

@section('content')
<header class="page-header">
    <div class="container">
        <h1 class="mb-2">{{ $karya['judul'] }}</h1>
        <div class="breadcrumb-custom">
            <a href="{{ route('home') }}">Beranda</a> <span>/</span> <a href="{{ route('karya.index') }}">Karya</a> <span>/</span> <span class="active">{{ $karya['judul'] }}</span>
        </div>
    </div>
</header>

<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <img src="{{ asset('images/' . $karya['gambar']) }}" alt="{{ $karya['judul'] }}" class="rounded-img w-100 mb-4" style="aspect-ratio:16/10; object-fit:cover;">
                <span class="tag-pill">{{ $karya['kategori'] }}</span>
                <h2 class="mb-3">Tentang Karya</h2>
                <p class="mb-4">{{ $karya['deskripsi'] }}</p>

                <div class="d-flex flex-wrap gap-2 mb-5">
                    <button type="button" class="btn btn-primary btn-sm-custom"><i class="bi bi-heart me-1"></i> Suka ({{ $karya['likes'] ?? 0 }})</button>
                    <a href="#komentar" class="btn btn-light-custom btn-sm-custom"><i class="bi bi-chat-dots me-1"></i> Komentar</a>
                    <button type="button" class="btn btn-light-custom btn-sm-custom text-danger" data-bs-toggle="modal" data-bs-target="#modalLapor"><i class="bi bi-flag me-1"></i> Laporkan</button>
                </div>

                <div id="komentar" class="pt-4 border-top">
                    <h4 class="mb-3">Komentar</h4>
                    <form class="needs-validation" novalidate>
                        <div class="mb-3">
                            <textarea class="form-control" rows="3" placeholder="Tulis tanggapanmu untuk karya ini..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm-custom">Kirim Komentar</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="widget mb-4">
                    <h5>Kreator</h5>
                    <p class="fw-bold text-navy mb-1">{{ $karya['kreator'] }}</p>
                    <p class="small text-slate mb-3">{{ $karya['asal_kreator'] ?? 'Indonesia' }}</p>
                    <a href="{{ route('kreator.show', $karya['kreator_username']) }}" class="btn btn-light-custom btn-sm-custom w-100">Lihat Profil Kreator</a>
                </div>

                <div class="widget">
                    <h5>Ruang Cerita Terkait</h5>
                    @forelse ($ceritaTerkait as $cerita)
                    <div class="mb-3 pb-3 border-bottom">
                        <a href="{{ route('cerita.show', $cerita['slug']) }}" class="fw-semibold text-navy text-decoration-none d-block">{{ $cerita['judul'] }}</a>
                        <small class="text-slate-light">Baca proses pembuatan</small>
                    </div>
                    @empty
                    <p class="small text-slate mb-0">Belum ada artikel Ruang Cerita untuk karya ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="modalLapor" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Laporkan Karya</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form>
                <div class="modal-body">
                    <label class="form-label">Alasan Pelaporan</label>
                    <select class="form-select mb-3" required>
                        <option value="">Pilih alasan...</option>
                        <option>Pelanggaran hak cipta / plagiarisme</option>
                        <option>Konten tidak pantas</option>
                        <option>Informasi menyesatkan</option>
                    </select>
                    <textarea class="form-control" rows="3" placeholder="Catatan tambahan (opsional)"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-custom btn-sm-custom" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm-custom">Kirim Laporan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection