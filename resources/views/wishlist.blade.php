@extends('layouts.app')

@section('content')
@include('partials.product-styles')

<section class="catalog-hero py-5 mb-5">
    <div class="container py-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold mb-3">Wishlist</h1>
                <p class="lead mb-0 text-white-50">Produk yang kamu simpan akan muncul di sini selama sesi belanja masih aktif.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('products.index') }}" class="btn btn-light rounded-pill px-4 fw-semibold">
                    <i class="fa fa-arrow-left me-2"></i> Kembali ke Katalog
                </a>
            </div>
        </div>
    </div>
</section>

<div class="container my-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h6 class="text-primary fw-bold text-uppercase mb-1">Produk Disukai</h6>
            <h2 class="fw-bold mb-0">Wishlist Kamu</h2>
        </div>
        <span class="text-muted small">{{ $products->count() }} produk tersimpan</span>
    </div>

    @if($products->isEmpty())
        <div class="empty-state text-center py-5 px-4">
            <i class="fa fa-heart fa-3x text-danger mb-3"></i>
            <h4 class="fw-bold">Wishlist masih kosong.</h4>
            <p class="text-muted mb-4">Tekan ikon hati di produk yang kamu suka untuk menyimpannya di sini.</p>
            <a href="{{ route('products.index') }}" class="btn btn-dark rounded-pill px-4">
                Lihat Produk <i class="fa fa-arrow-right ms-2"></i>
            </a>
        </div>
    @else
        <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
            @foreach($products as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    @endif
</div>
@endsection
