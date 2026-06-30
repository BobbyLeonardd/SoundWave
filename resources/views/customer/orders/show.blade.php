@extends('layouts.app')

@section('content')
<div class="container py-5">
    
    <div class="mb-4">
        <a href="{{ route('customer.orders') }}" class="text-decoration-none text-secondary"><i class="fa fa-arrow-left me-2"></i>Kembali ke Daftar Pesanan</a>
    </div>

    <div class="row">
        <!-- DETAIL PESANAN -->
        <div class="col-md-8 mb-4">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center" style="border-radius: 15px 15px 0 0;">
                    <h5 class="fw-bold mb-0">Detail Pesanan <span class="text-primary">#{{ $order->invoice_number }}</span></h5>
                    @if($order->payment_status == 'paid')
                        <a href="{{ route('customer.orders.invoice', $order->id) }}" target="_blank" class="btn btn-sm btn-primary rounded-pill px-3">
                            <i class="fa fa-print me-1"></i> Cetak Invoice
                        </a>
                    @endif
                </div>
                <div class="card-body">
                    <!-- Status Pengiriman Box -->
                    <div class="alert alert-light border border-info mb-4" style="border-radius: 10px;">
                        <h6 class="fw-bold text-info"><i class="fa fa-truck me-2"></i>Status Pengiriman: 
                            <span class="text-dark text-uppercase">
                                @if($order->status == 'pending') Menunggu Diproses 
                                @elseif($order->status == 'diproses') Pesanan Sedang Diproses Admin
                                @elseif($order->status == 'dikirim') Pesanan Dalam Perjalanan
                                @elseif($order->status == 'selesai') Pesanan Telah Sampai
                                @endif
                            </span>
                        </h6>
                        <hr>
                        <div class="row text-muted small">
                            <div class="col-md-4">
                                <strong>Kurir:</strong> {{ strtoupper($order->shipping_method) }}
                            </div>
                            <div class="col-md-8">
                                <strong>Estimasi Tiba:</strong> 
                                @if($order->estimated_delivery)
                                    {{ \Carbon\Carbon::parse($order->estimated_delivery)->format('d F Y') }}
                                @else
                                    -
                                @endif
                            </div>
                            <div class="col-12 mt-2">
                                <strong>Alamat:</strong> {{ $order->shipping_address }}
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-3">Daftar Produk</h6>
                    @foreach($order->items as $item)
                    <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                        @if($item->product && $item->product->image)
                            <img src="{{ asset('assets/images/' . $item->product->image) }}" alt="{{ $item->product->name }}" style="width: 70px; height: 70px; object-fit: cover; border-radius: 8px;">
                        @else
                            <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; border-radius: 8px;">No Img</div>
                        @endif
                        
                        <div class="ms-3 flex-grow-1">
                            <h6 class="fw-bold mb-1">{{ $item->product ? $item->product->name : 'Produk Dihapus' }}</h6>
                            <span class="text-muted small">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                        </div>
                        <div class="fw-bold">
                            Rp {{ number_format($item->quantity * $item->price, 0, ',', '.') }}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- DETAIL PEMBAYARAN -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Informasi Pembayaran</h5>
                    
                    <div class="mb-4">
                        <p class="text-muted mb-1 small">Status Pembayaran</p>
                        @if($order->payment_status == 'pending')
                            <span class="badge bg-warning text-dark px-3 py-2 fs-6"><i class="fa fa-clock me-1"></i> Menunggu Pembayaran</span>
                        @elseif($order->payment_status == 'paid')
                            <span class="badge bg-success px-3 py-2 fs-6"><i class="fa fa-check-circle me-1"></i> LUNAS</span>
                        @else
                            <span class="badge bg-danger px-3 py-2 fs-6"><i class="fa fa-times-circle me-1"></i> GAGAL / EXPIRED</span>
                        @endif
                    </div>

                    <div class="mb-3">
                        <p class="text-muted mb-1 small">Metode Pembayaran</p>
                        <h6 class="fw-bold">{{ $order->payment_method }}</h6>
                    </div>

                    <div class="mb-3">
                        <p class="text-muted mb-1 small">Kode Pembayaran / VA</p>
                        <h5 class="fw-bold text-success">{{ $order->payment_code }}</h5>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Subtotal Barang</span>
                        <span class="fw-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 small">
                        <span class="text-muted">Ongkos Kirim</span>
                        <span class="fw-bold">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center border-top pt-3">
                        <span class="fw-bold">Total Bayar</span>
                        <span class="fs-4 fw-bold text-primary">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
                    </div>

                    <!-- Retry Payment Logic / Expiry Info -->
                    @if($order->payment_status == 'pending')
                        <div class="mt-4 p-3 bg-light border text-center" style="border-radius: 10px;">
                            <p class="text-danger small fw-bold mb-1"><i class="fa fa-exclamation-triangle me-1"></i>Segera lakukan pembayaran sebelum:</p>
                            <span class="fw-bold">{{ \Carbon\Carbon::parse($order->payment_expired_at)->format('d F Y, H:i') }} WIB</span>
                            <br>
                            <a href="{{ route('checkout.success', $order->id) }}" class="btn btn-sm btn-primary mt-3 px-4 rounded-pill">Cara Pembayaran</a>
                        </div>
                    @elseif($order->payment_status == 'failed')
                        <div class="mt-4 p-3 bg-danger text-white text-center" style="border-radius: 10px;">
                            <h6 class="fw-bold mb-0">Pembayaran Kadaluarsa</h6>
                            <small>Batas waktu pembayaran telah habis.</small>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
