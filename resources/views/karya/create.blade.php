@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-md-8">

            <h2 class="fw-bold mb-2">Unggah Karya</h2>
            <p class="text-muted mb-4">
                Bagikan karya terbaikmu bersama komunitas OurKarya.
            </p>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <form action="{{ route('karya.store') }}"
                        method="POST"
                        enctype="multipart/form-data">

                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Judul Karya</label>
                            <input type="text"
                                name="judul"
                                class="form-control"
                                value="{{ old('judul') }}"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <input type="text"
                                name="kategori"
                                class="form-control"
                                value="{{ old('kategori') }}"
                                placeholder="Contoh: Fotografi, Lukisan, Desain"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Gambar Karya</label>
                            <input type="file"
                                name="gambar"
                                class="form-control"
                                accept="image/*"
                                required>
                            <small class="text-muted">
                                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                            </small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Deskripsi Karya</label>
                            <textarea name="deskripsi"
                                class="form-control"
                                rows="5"
                                required>{{ old('deskripsi') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-dark">
                            Unggah Karya
                        </button>

                        <a href="{{ route('home') }}"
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