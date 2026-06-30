@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="bg-white shadow-sm p-4 p-md-5" style="border-radius: 15px;">
                <h1 class="fw-bold mb-3">Tentang Kami</h1>
                <p class="text-muted">
                    Sound Wave Music Store adalah toko alat musik yang menyediakan berbagai instrumen berkualitas
                    untuk pemula, musisi aktif, studio musik, dan kebutuhan panggung.
                </p>

                <div class="row g-4 mt-3">
                    <div class="col-md-4">
                        <div class="h-100 p-4 bg-light" style="border-radius: 12px;">
                            <i class="fa fa-guitar fa-2x text-info mb-3"></i>
                            <h5 class="fw-bold">Produk Lengkap</h5>
                            <p class="small text-muted mb-0">Pilihan gitar, keyboard, drum, audio gear, dan aksesori musik.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="h-100 p-4 bg-light" style="border-radius: 12px;">
                            <i class="fa fa-medal fa-2x text-warning mb-3"></i>
                            <h5 class="fw-bold">Kualitas Terjamin</h5>
                            <p class="small text-muted mb-0">Produk original dengan pengecekan kualitas sebelum dikirim.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="h-100 p-4 bg-light" style="border-radius: 12px;">
                            <i class="fa fa-headset fa-2x text-danger mb-3"></i>
                            <h5 class="fw-bold">Bantuan Ramah</h5>
                            <p class="small text-muted mb-0">Tim kami siap membantu memilih alat musik sesuai kebutuhan.</p>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <a href="{{ route('products.index') }}" class="btn rounded-pill px-4 fw-bold" style="background-color: #03e9f4; color: #000;">
                        Lihat Katalog <i class="fa fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
