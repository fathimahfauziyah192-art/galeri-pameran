@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-md-8">

            <h2 class="fw-bold mb-2">Edit Karya</h2>
            <p class="text-muted mb-4">
                Perbarui informasi karya yang sudah kamu unggah.
            </p>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <form action="{{ route('karya.update', $karya->id) }}"
                        method="POST"
                        enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Judul Karya</label>
                            <input type="text"
                                name="judul"
                                class="form-control"
                                value="{{ old('judul', $karya->judul) }}"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <input type="text"
                                name="kategori"
                                class="form-control"
                                value="{{ old('kategori', $karya->kategori) }}"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Gambar Karya</label>

                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $karya->gambar) }}"
                                    alt="{{ $karya->judul }}"
                                    style="max-width: 200px; height: auto;"
                                    class="rounded">
                            </div>

                            <input type="file"
                                name="gambar"
                                class="form-control"
                                accept="image/*">

                            <small class="text-muted">
                                Kosongkan jika tidak ingin mengganti gambar.
                                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                            </small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Deskripsi Karya</label>
                            <textarea name="deskripsi"
                                class="form-control"
                                rows="5"
                                required>{{ old('deskripsi', $karya->deskripsi) }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-dark">
                            Simpan Perubahan
                        </button>

                        <a href="{{ route('kreator.show', Auth::user()->username) }}"
                            class="btn btn-outline-secondary">
                            Batal
                        </a>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection