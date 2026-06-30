@php
    $wishlistIds = array_map('intval', (array) session('wishlist', []));
    $isWishlisted = in_array((int) $product->id, $wishlistIds, true);
    $categoryName = optional($product->category)->name ?? 'Tanpa Kategori';
    $productImage = $product->image
        ? asset('assets/images/'.$product->image)
        : 'https://via.placeholder.com/300x300?text=No+Image';
@endphp

<div class="col" id="product-{{ $product->id }}">
    <div class="card h-100 border-0 shadow-sm product-card overflow-hidden">
        <div class="position-absolute top-0 start-0 m-3 z-2">
            <span class="badge bg-dark shadow-sm px-3 py-2" style="font-size: 11px; letter-spacing: 0.5px;">
                {{ $categoryName }}
            </span>
        </div>

        <div class="image-container position-relative">
            <img src="{{ $productImage }}" alt="{{ $product->name }}" class="{{ $product->image ? '' : 'opacity-50' }}">

            <div class="overlay-buttons position-absolute d-flex gap-2">
                <button
                    type="button"
                    class="btn btn-light rounded-circle shadow-sm product-action-button"
                    title="Preview Produk"
                    aria-label="Preview {{ $product->name }}"
                    data-bs-toggle="modal"
                    data-bs-target="#productPreview{{ $product->id }}"
                >
                    <i class="fa fa-eye"></i>
                </button>

                <form action="{{ route('wishlist.toggle', $product) }}" method="POST" class="m-0">
                    @csrf
                    <button
                        type="submit"
                        class="btn btn-light rounded-circle shadow-sm product-action-button {{ $isWishlisted ? 'wishlist-active' : '' }}"
                        title="{{ $isWishlisted ? 'Hapus dari Wishlist' : 'Simpan ke Wishlist' }}"
                        aria-label="{{ $isWishlisted ? 'Hapus dari wishlist' : 'Simpan ke wishlist' }} {{ $product->name }}"
                    >
                        <i class="fa fa-heart {{ $isWishlisted ? 'text-danger' : '' }}"></i>
                    </button>
                </form>
            </div>
        </div>

        <div class="card-body text-center p-3">
            <h5 class="card-title" title="{{ $product->name }}">{{ $product->name }}</h5>
            <h5 class="text-primary fw-bold mb-3">Rp {{ number_format($product->price, 0, ',', '.') }}</h5>

            <div class="d-grid gap-2">
                <a href="{{ route('buy.now', $product->id) }}" class="btn btn-teal text-white rounded-pill btn-sm py-2 fw-bold" style="background-color: #0d9488;">
                    <i class="fa fa-bolt me-1"></i> Beli Langsung
                </a>
                <a href="{{ route('add.to.cart', $product->id) }}" class="btn btn-outline-dark rounded-pill btn-sm py-2 add-cart-btn ajax-add-to-cart">
                    <i class="fa fa-cart-plus me-1"></i> Keranjang
                </a>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="productPreview{{ $product->id }}" tabindex="-1" aria-labelledby="productPreviewLabel{{ $product->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 18px; overflow: hidden;">
            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-md-6 product-preview-image d-flex align-items-center justify-content-center p-4">
                        <img src="{{ $productImage }}" alt="{{ $product->name }}">
                    </div>

                    <div class="col-md-6 p-4">
                        <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                            <span class="badge bg-dark px-3 py-2">{{ $categoryName }}</span>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>

                        <h3 class="fw-bold mb-2" id="productPreviewLabel{{ $product->id }}">{{ $product->name }}</h3>
                        <h4 class="text-primary fw-bold mb-3">Rp {{ number_format($product->price, 0, ',', '.') }}</h4>

                        <p class="text-muted mb-3">{{ $product->description }}</p>

                        <div class="d-flex align-items-center gap-2 mb-4">
                            <span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }} px-3 py-2">
                                {{ $product->stock > 0 ? 'Stok: '.$product->stock : 'Stok habis' }}
                            </span>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('buy.now', $product->id) }}" class="btn btn-teal text-white rounded-pill px-4 fw-bold" style="background-color: #0d9488;">
                                <i class="fa fa-bolt me-2"></i> Beli Langsung
                            </a>
                            <a href="{{ route('add.to.cart', $product->id) }}" class="btn btn-dark rounded-pill px-4 ajax-add-to-cart">
                                <i class="fa fa-cart-plus me-2"></i> Keranjang
                            </a>

                            <form action="{{ route('wishlist.toggle', $product) }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger rounded-pill px-4">
                                    <i class="fa fa-heart me-2"></i>
                                    {{ $isWishlisted ? 'Hapus Wishlist' : 'Wishlist' }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
