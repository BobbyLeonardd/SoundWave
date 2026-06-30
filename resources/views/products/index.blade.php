@extends('layouts.app')

@section('content')
@include('partials.product-styles')

<section class="catalog-hero mb-5">
    <div class="hero-grid"></div>
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge bg-primary bg-opacity-25 text-info mb-3 px-3 py-2 rounded-pill" style="border: 1px solid rgba(3, 233, 244, 0.3)">
                    <i class="fa fa-music me-2"></i> Koleksi Alat Musik Terlengkap
                </span>
                <h1 class="hero-title">Semua Produk Sound Wave</h1>
                <p class="hero-subtitle mb-4">Temukan harmoni sempurna Anda. Jelajahi koleksi alat musik premium kami mulai dari gitar akustik hingga DJ controller profesional.</p>
                
                <form action="{{ route('products.index') }}#catalog" method="GET" class="d-flex" style="max-width: 500px; position: relative;">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <div class="input-group shadow-lg" style="border-radius: 50px; overflow: hidden; border: 2px solid rgba(255,255,255,0.2);">
                        <span class="input-group-text bg-white border-0 ps-4" style="color: #03e9f4;">
                            <i class="fa fa-search"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-0 py-3 shadow-none" placeholder="Cari gitar, drum, piano..." value="{{ request('search') }}" style="background: rgba(255,255,255,0.95); font-size: 1.05rem;">
                        <button class="btn px-4 py-3 fw-bold text-dark" type="submit" style="background-color: #03e9f4; border: none;">
                            Cari
                        </button>
                    </div>
                </form>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('wishlist.index') }}" class="btn btn-wishlist-hero rounded-pill px-4 py-3 fw-semibold shadow-sm">
                    <i class="fa fa-heart text-danger me-2"></i> Lihat Wishlist Tersimpan
                </a>
            </div>
        </div>
    </div>
</section>

<div class="container my-5 catalog-results" id="catalog">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h6 class="text-primary fw-bold text-uppercase mb-1">Katalog</h6>
            <h2 class="fw-bold mb-0">Pilih Alat Musik</h2>
        </div>
        <span class="text-muted small">{{ $products->total() }} produk tersedia</span>
    </div>

    <div class="mb-5 pill-container">
        <a href="{{ route('products.index', ['category' => 'semua']) }}#catalog" 
           class="filter-pill {{ request('category', 'semua') == 'semua' ? 'active' : '' }}">
            <i class="fa fa-th-large me-2"></i>Semua Kategori
        </a>
        @foreach($categories as $category)
            <a href="{{ route('products.index', ['category' => $category->slug]) }}#catalog" 
               class="filter-pill {{ request('category') == $category->slug ? 'active' : '' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    @if($products->isEmpty())
        <div class="empty-state text-center py-5 px-4">
            <i class="fa fa-box-open fa-3x text-muted mb-3"></i>
            @if(request('search'))
                <h4 class="fw-bold">Produk untuk "{{ request('search') }}" tidak ditemukan.</h4>
                <p class="text-muted mb-0">Coba gunakan kata kunci lain atau pilih kategori berbeda.</p>
            @else
                <h4 class="fw-bold">Belum ada produk tersedia.</h4>
                <p class="text-muted mb-0">Produk baru akan tampil di sini setelah ditambahkan dari admin panel.</p>
            @endif
        </div>
    @else
        <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
            @foreach($products as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>

        <div class="mt-5 d-flex justify-content-center">
            {{ $products->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
