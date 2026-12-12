 <!-- Daftar Karya  -->
 @extends('layouts.app')

 @section('title', 'Koleksi Karya — OurKarya')

 @section('content')
 <header class="page-header">
     <div class="container">
         <h1 class="mb-2">Koleksi Karya</h1>
         <div class="breadcrumb-custom">
             <a href="{{ route('home') }}">Beranda</a> <span>/</span> <span class="active">Karya</span>
         </div>
     </div>
 </header>

 <section class="section">
     <div class="container">
         <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
             <button class="btn btn-primary btn-sm-custom filter-btn active" data-filter="all">Semua</button>
             @foreach ($kategoriList as $kat)
             <button class="btn btn-light-custom btn-sm-custom filter-btn" data-filter="{{ \Illuminate\Support\Str::slug($kat) }}">{{ $kat }}</button>
             @endforeach
         </div>

         <div class="row g-4">
             @foreach ($karyaList as $karya)
             <div class="col-md-6 col-lg-4" data-category="{{ \Illuminate\Support\Str::slug($karya['kategori']) }}">
                 <div class="card-premium h-100 d-flex flex-column">
                     <img src="{{ asset('images/' . $karya['gambar']) }}" alt="{{ $karya['judul'] }}" class="rounded-img mb-3" style="aspect-ratio:4/3; object-fit:cover;">
                     <span class="tag-pill">{{ $karya['kategori'] }}</span>
                     <h3 class="card-title">{{ $karya['judul'] }}</h3>
                     <p class="small flex-grow-1">{{ \Illuminate\Support\Str::words($karya['deskripsi'], 22) }}</p>
                     <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                         <a href="{{ route('kreator.show', $karya['kreator_username']) }}" class="small text-slate text-decoration-none">{{ $karya['kreator'] }}</a>
                         <a href="{{ route('karya.show', $karya['slug']) }}" class="card-link-arrow">Detail <i class="bi bi-arrow-right"></i></a>
                     </div>
                 </div>
             </div>
             @endforeach
         </div>
     </div>
 </section>
 @endsection

 @push('scripts')
 <script>
     document.querySelectorAll('.filter-btn').forEach(btn => {
         btn.addEventListener('click', function() {
             document.querySelectorAll('.filter-btn').forEach(b => {
                 b.classList.remove('active', 'btn-primary');
                 b.classList.add('btn-light-custom');
             });
             this.classList.add('active', 'btn-primary');
             this.classList.remove('btn-light-custom');

             const filter = this.dataset.filter;
             document.querySelectorAll('[data-category]').forEach(el => {
                 el.style.display = (filter === 'all' || el.dataset.category === filter) ? '' : 'none';
             });
         });
     });
 </script>
 @endpush