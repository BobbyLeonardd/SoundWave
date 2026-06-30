@extends('layouts.app')

@section('content')
<div class="container py-5">
    
    <div class="d-flex align-items-center mb-4">
        <h2 class="fw-bold mb-0 me-3">Keranjang Belanja</h2>
        <span class="badge bg-primary rounded-pill">{{ count((array) session('cart')) }} Item</span>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('cart') && count(session('cart')) > 0)
    <div class="row">
        
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-secondary">
                                <tr>
                                    <th scope="col" class="py-3 ps-4">Produk</th>
                                    <th scope="col" class="py-3">Harga</th>
                                    <th scope="col" class="py-3">Jumlah</th>
                                    <th scope="col" class="py-3">Subtotal</th>
                                    <th scope="col" class="py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $total = 0; @endphp
                                @foreach(session('cart') as $id => $details)
                                    @php $total += $details['price'] * $details['quantity'] @endphp
                                    
                                    <tr data-id="{{ $id }}">
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <div class="me-3" style="width: 60px; height: 60px; background: #f8f9fa; display: flex; align-items: center; justify-content: center; border-radius: 8px; border: 1px solid #eee;">
                                                    @if($details['image'])
                                                        <img src="{{ asset('assets/images/'.$details['image']) }}" alt="{{ $details['name'] }}" style="max-width: 100%; max-height: 100%;">
                                                    @else
                                                        <i class="fa fa-music text-muted"></i>
                                                    @endif
                                                </div>
                                                <div>
                                                    <h6 class="mb-0 fw-bold text-dark">{{ $details['name'] }}</h6>
                                                </div>
                                            </div>
                                        </td>
                                        
                                        <td class="text-muted">Rp {{ number_format($details['price'], 0, ',', '.') }}</td>
                                        
                                        <td>
                                            <input type="number" value="{{ $details['quantity'] }}" class="form-control text-center" style="width: 60px;" disabled>
                                        </td>
                                        
                                        <td class="fw-bold text-primary">
                                            Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}
                                        </td>
                                        
                                        <td class="text-center">
                                            <button class="btn btn-outline-danger btn-sm remove-from-cart rounded-circle" data-id="{{ $id }}" title="Hapus Item">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="mt-3">
                <a href="{{ url('/') }}" class="text-decoration-none text-muted">
                    <i class="fa fa-arrow-left me-2"></i> Lanjutkan Belanja
                </a>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white py-3 fw-bold border-bottom">
                    Ringkasan Pesanan
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Total Barang</span>
                        <span class="fw-bold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="text-muted">Ongkos Kirim</span>
                        <span class="text-info" style="font-size: 13px;">Hitung di Checkout</span>
                    </div>
                    
                    <hr class="my-3">

                    <div class="d-flex justify-content-between mb-4">
                        <span class="fs-5 fw-bold">Total Sementara</span>
                        <span class="fs-5 fw-bold text-primary">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    <div class="d-grid">
                        <a href="{{ route('checkout') }}" class="btn btn-dark py-3 fw-bold rounded-pill shadow-sm">
                            LANJUT KE CHECKOUT <i class="fa fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                    
                    <div class="text-center mt-3">
                        <small class="text-muted"><i class="fa fa-shield-alt me-1"></i> Transaksi Aman & Terpercaya</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    @else
    <div class="row justify-content-center py-5 my-5">
        <div class="col-md-6 text-center">
            <div class="mb-4">
                <div style="width: 150px; height: 150px; background: #f1f5f9; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                    <i class="fa fa-shopping-cart fa-4x text-muted" style="opacity: 0.5;"></i>
                </div>
            </div>
            <h3 class="fw-bold mb-3 text-dark">Wah, keranjangmu masih kosong!</h3>
            <p class="text-muted mb-4 fs-5">Sepertinya kamu belum memilih alat musik impianmu. Yuk cek katalog kami sekarang.</p>
            <a href="{{ route('products.index') }}" class="btn btn-lg rounded-pill px-5 fw-bold text-dark shadow-sm" style="background-color: #03e9f4; transition: all 0.3s;">
                <i class="fa fa-music me-2"></i> Mulai Belanja Sekarang
            </a>
        </div>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script type="text/javascript">
    // Fungsi Hapus Item via AJAX
    $(".remove-from-cart").click(function (e) {
        e.preventDefault();

        var ele = $(this);
        var productId = ele.attr("data-id");

        if(confirm("Apakah Anda yakin ingin menghapus produk ini dari keranjang?")) {
            $.ajax({
                url: '{{ route('remove.from.cart') }}',
                method: "DELETE",
                data: {
                    _token: '{{ csrf_token() }}', 
                    id: productId
                },
                success: function (response) {
                    // Reload halaman agar tabel terupdate
                    window.location.reload();
                },
                error: function (xhr) {
                    alert("Terjadi kesalahan saat menghapus item.");
                    console.log(xhr.responseText);
                }
            });
        }
    });
</script>
@endsection