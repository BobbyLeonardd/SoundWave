@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="bg-white shadow-sm p-4 p-md-5" style="border-radius: 15px;">
                <h1 class="fw-bold mb-3">Kebijakan Privasi</h1>
                <p class="text-muted">
                    Kami menjaga data pelanggan yang digunakan untuk proses akun, wishlist, keranjang belanja,
                    checkout, pengiriman, dan komunikasi layanan.
                </p>

                <div class="mt-4">
                    <h5 class="fw-bold">Data yang Digunakan</h5>
                    <p class="text-muted mb-0">
                        Data seperti nama, email, nomor kontak, alamat pengiriman, dan detail pesanan digunakan
                        hanya untuk menjalankan layanan toko.
                    </p>
                </div>

                <div class="mt-4">
                    <h5 class="fw-bold">Keamanan Akun</h5>
                    <p class="text-muted mb-0">
                        Pelanggan bertanggung jawab menjaga keamanan akun. Kami tidak pernah meminta password
                        melalui chat, telepon, atau email.
                    </p>
                </div>

                <div class="mt-4">
                    <h5 class="fw-bold">Kontak</h5>
                    <p class="text-muted mb-0">
                        Pertanyaan terkait privasi dapat dikirim ke info@soundwave.com atau melalui WhatsApp
                        +62 812 3456 7890.
                    </p>
                </div>

                <div class="mt-4">
                    <a href="{{ url('/') }}" class="btn btn-outline-dark rounded-pill px-4">
                        <i class="fa fa-home me-2"></i> Kembali ke Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
