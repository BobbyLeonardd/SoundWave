@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0" style="border-radius: 15px;">
                <div class="card-header bg-white text-center py-4" style="border-radius: 15px 15px 0 0;">
                    <i class="fa fa-clock text-warning fa-4x mb-3"></i>
                    <h3 class="fw-bold text-dark">Menunggu Pembayaran</h3>
                    <p class="text-muted mb-0">Pesanan Anda telah kami terima dan sedang menunggu pembayaran.</p>
                </div>
                
                <div class="card-body p-5">
                    <div class="text-center mb-5">
                        <p class="text-muted mb-1">Total Tagihan</p>
                        <h1 class="text-primary fw-bold display-5">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</h1>
                        
                        <div class="mt-4 p-4 bg-light" style="border-radius: 10px; border: 2px dashed #ccc;">
                            <p class="text-muted mb-2">Metode Pembayaran</p>
                            <h5 class="fw-bold text-dark mb-3">{{ $order->payment_method }}</h5>
                            
                            <p class="text-muted mb-1">Kode Pembayaran / Virtual Account</p>
                            <h2 class="fw-bold text-success mb-0" style="letter-spacing: 2px;">{{ $order->payment_code }}</h2>
                        </div>
                    </div>

                    <div class="alert alert-warning mb-4">
                        <div class="d-flex align-items-center">
                            <i class="fa fa-info-circle fa-2x me-3"></i>
                            <div>
                                <h6 class="fw-bold mb-0">Batas Waktu Pembayaran</h6>
                                <span id="countdown" class="fw-bold text-danger fs-5">Hitung Mundur...</span>
                                <div class="small mt-1 text-muted">Sebaiknya bayar sebelum: {{ \Carbon\Carbon::parse($order->payment_expired_at)->format('d F Y, H:i') }} WIB</div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h5 class="fw-bold mb-3">Instruksi Pembayaran</h5>
                        <ul class="list-group list-group-flush text-muted">
                            <li class="list-group-item bg-transparent px-0"><i class="fa fa-check text-success me-2"></i> Buka aplikasi Bank / E-Wallet Anda.</li>
                            <li class="list-group-item bg-transparent px-0"><i class="fa fa-check text-success me-2"></i> Pilih menu Transfer / Virtual Account.</li>
                            <li class="list-group-item bg-transparent px-0"><i class="fa fa-check text-success me-2"></i> Masukkan kode pembayaran <strong class="text-dark">{{ $order->payment_code }}</strong>.</li>
                            <li class="list-group-item bg-transparent px-0"><i class="fa fa-check text-success me-2"></i> Pastikan total tagihan sesuai, lalu selesaikan pembayaran.</li>
                        </ul>
                    </div>

                    <div class="text-center mt-5">
                        <a href="{{ route('customer.orders.show', $order->id) }}" class="btn btn-primary rounded-pill px-5 py-2 fw-bold me-2">
                            Lihat Detail Pesanan
                        </a>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary rounded-pill px-5 py-2 fw-bold">
                            Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Set batas waktu dari PHP
    var expiredTime = new Date("{{ \Carbon\Carbon::parse($order->payment_expired_at)->toIso8601String() }}").getTime();

    // Update countdown setiap 1 detik
    var countdownFunction = setInterval(function() {
        var now = new Date().getTime();
        var distance = expiredTime - now;

        if (distance < 0) {
            clearInterval(countdownFunction);
            document.getElementById("countdown").innerHTML = "KADALUARSA";
            return;
        }

        var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        var seconds = Math.floor((distance % (1000 * 60)) / 1000);

        // Format angka dengan leading zero
        hours = (hours < 10) ? "0" + hours : hours;
        minutes = (minutes < 10) ? "0" + minutes : minutes;
        seconds = (seconds < 10) ? "0" + seconds : seconds;

        document.getElementById("countdown").innerHTML = hours + " Jam " + minutes + " Menit " + seconds + " Detik";
    }, 1000);
</script>
@endpush
@endsection
