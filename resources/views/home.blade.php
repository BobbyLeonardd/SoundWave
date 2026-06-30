@extends('layouts.app')

@section('content')

<style>
    /* 1. HERO BANNER */
    .hero-banner {
        height: 550px;
        margin-top: -25px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: white;
        position: relative;
        z-index: 1;
        background-color: #000;
    }

    .bg-cover {
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }

    .text-glow {
        text-shadow: 0 0 20px rgba(3, 233, 244, 0.5);
        letter-spacing: 2px;
    }

    /* 2. KARTU PRODUK */
    .product-card { 
        transition: all 0.3s ease; 
        border-radius: 15px; 
        border: 1px solid #f0f0f0;
        background: #fff;
    }
    
    .product-card:hover { 
        transform: translateY(-5px); 
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important; 
        border-color: #03e9f4;
    }

    /* Area Gambar Produk (Tinggi Tetap) */
    .image-container {
        height: 220px;       
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f8f9fa;
        border-bottom: 1px solid #eee;
        overflow: hidden;
    }

    .image-container img { 
        max-height: 180px; 
        max-width: 85%;
        object-fit: contain; 
        transition: transform 0.3s; 
    }
    
    .product-card:hover img { transform: scale(1.1); }

    /* Judul Produk (Maks 2 Baris) */
    .card-title {
        font-size: 16px;
        font-weight: bold;
        min-height: 48px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin-bottom: 10px;
        color: #333;
        text-decoration: none;
    }

    /* Tombol Overlay */
    .overlay-buttons { bottom: -50px; transition: all 0.3s; opacity: 0; }
    .product-card:hover .overlay-buttons { bottom: 15px; opacity: 1; }

    /* Tombol Keranjang */
    .add-cart-btn { transition: 0.3s; font-weight: 600; text-decoration: none; }
    .add-cart-btn:hover { background-color: #03e9f4; color: black; border-color: #03e9f4; box-shadow: 0 0 10px #03e9f4; }
    
    /* Alert Sukses Mengambang */
    .floating-alert {
        position: fixed;
        top: 100px;
        right: 20px;
        z-index: 9999;
        min-width: 300px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        animation: slideIn 0.5s forwards;
    }
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }

    /* Style Kartu Berita */
    .news-card img { transition: 0.3s; }
    .news-card:hover img { transform: scale(1.05); }
</style>
@include('partials.product-styles')

<div class="hero-banner bg-cover" 
     style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8)), url('{{ asset('assets/images/bg-music.jpg') }}');">
    
    <div class="container position-relative" style="z-index: 2;">
        <h1 class="display-3 fw-bold mb-3 text-glow">
            SOUND <span style="color: #03e9f4;">WAVE</span>
        </h1>
        <p class="lead mb-4 fs-4 text-light opacity-75" style="text-shadow: 0 2px 4px rgba(0,0,0,0.8);">Temukan Irama Hidupmu. Toko Alat Musik Terlengkap.</p>
        <a href="#katalog" class="btn btn-lg rounded-pill px-5 fw-bold" 
           style="background-color: #03e9f4; border: none; color: #000; box-shadow: 0 0 15px #03e9f4;">
           <i class="fa fa-shopping-bag me-2"></i> BELANJA SEKARANG
        </a>
    </div>
</div>

<div class="container" style="margin-top: -50px; position: relative; z-index: 3;">
    <div class="row g-4 justify-content-center">
        <div class="col-md-4">
            <div class="card border-0 shadow-lg h-100 py-4 px-3 text-center" style="border-radius: 15px;">
                <div class="mb-3 text-info"><i class="fa fa-truck-fast fa-3x"></i></div>
                <h5 class="fw-bold">Pengiriman Cepat</h5>
                <p class="text-muted small">Barang sampai dengan aman.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-lg h-100 py-4 px-3 text-center" style="border-radius: 15px;">
                <div class="mb-3 text-warning"><i class="fa fa-medal fa-3x"></i></div>
                <h5 class="fw-bold">Original 100%</h5>
                <p class="text-muted small">Garansi uang kembali.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-lg h-100 py-4 px-3 text-center" style="border-radius: 15px;">
                <div class="mb-3 text-danger"><i class="fa fa-headset fa-3x"></i></div>
                <h5 class="fw-bold">Support 24/7</h5>
                <p class="text-muted small">Siap membantu kapanpun.</p>
            </div>
        </div>
    </div>
</div>

<div class="container my-5 pt-4" id="katalog">
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show floating-alert" role="alert">
            <div class="d-flex align-items-center">
                <i class="fa fa-check-circle fa-2x me-3"></i>
                <div>
                    <h6 class="fw-bold mb-0">Berhasil!</h6>
                    <small>{{ session('success') }}</small>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h6 class="text-primary fw-bold text-uppercase mb-1">New Arrivals</h6>
            <h2 class="fw-bold">Koleksi Terbaru</h2>
        </div>
        <a href="{{ route('products.index') }}" class="btn btn-outline-dark rounded-pill px-4">Lihat Semua <i class="fa fa-arrow-right ms-2"></i></a>
    </div>


    <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
        @foreach($products as $product)
            @include('partials.product-card', ['product' => $product])
        @endforeach

        @if($products->isEmpty())
        <div class="col-12 text-center py-5">
            <div class="text-muted">
                <i class="fa fa-box-open fa-3x mb-3"></i>
                <h4>Belum ada produk tersedia.</h4>
            </div>
        </div>
        @endif
    </div>
</div>

<div class="bg-white py-5 mt-5">
    <div class="container">
        <div class="text-center mb-5">
            <h6 class="text-primary fw-bold text-uppercase">Blog & Event</h6>
            <h2 class="fw-bold">Berita Sound Wave</h2>
        </div>

        <div class="row g-4">
            @foreach($latestNews as $news)
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm news-card" style="border-radius: 15px; overflow: hidden;">
                    <div style="height: 200px; overflow: hidden;">
                        @if($news->image)
                            <img src="{{ asset('assets/images/news/'.$news->image) }}" class="w-100 h-100" style="object-fit: cover;">
                        @else
                            <div class="w-100 h-100 bg-secondary d-flex align-items-center justify-content-center text-white">
                                <i class="fa fa-newspaper fa-3x"></i>
                            </div>
                        @endif
                    </div>
                    
                    <div class="card-body p-4">
                        <small class="text-muted"><i class="fa fa-calendar me-2"></i> {{ $news->created_at->format('d M Y') }}</small>
                        <h5 class="fw-bold mt-2 mb-3 text-dark">{{ $news->title }}</h5>
                        <p class="text-muted small">{{ Str::limit($news->content, 100) }}</p>
                        <a href="#" class="text-primary text-decoration-none fw-bold">Baca Selengkapnya <i class="fa fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
            @endforeach

            @if($latestNews->isEmpty())
                <p class="text-center text-muted col-12">Belum ada berita terbaru.</p>
            @endif
        </div>
    </div>
</div>
@endsection
