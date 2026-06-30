<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Sound Wave Music Store</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/soundwave-icon.svg') }}">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- SweetAlert2 untuk Popup Premium -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: #f8f9fa; 
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        /* Navbar Keren */
        .navbar { background: #1a1a1a !important; box-shadow: 0 4px 10px rgba(0,0,0,0.1); padding: 15px 0; }
        .navbar-brand { font-weight: 700; color: #fff !important; letter-spacing: 1px; font-size: 24px; }
        .navbar-brand i { color: #03e9f4; text-shadow: 0 0 10px #03e9f4; } /* Warna Neon Biru */
        
        .nav-link { color: #ddd !important; font-weight: 500; margin-left: 15px; transition: 0.3s; }
        .nav-link:hover { color: #03e9f4 !important; text-shadow: 0 0 5px #03e9f4; }
        
        /* Dropdown Menu */
        .dropdown-menu { border-radius: 10px; border: none; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .dropdown-item:hover { background-color: #f0f0f0; color: #03e9f4; }

        .badge-cart {
            position: absolute;
            top: -5px;          /* Geser sedikit ke atas */
            right: -8px;        /* Geser sedikit ke kanan */
            display: flex;      /* Wajib: Biar isi di tengah */
            align-items: center;     /* Tengah Vertikal */
            justify-content: center; /* Tengah Horizontal */
            width: 20px;        /* Lebar Tetap */
            height: 20px;       /* Tinggi Tetap */
            font-size: 11px;    /* Ukuran angka pas */
            padding: 0 !important; /* Hapus padding bawaan biar ga lonjong */
            border-radius: 50% !important; /* Wajib Bulat Sempurna */
            background-color: #dc3545; /* Warna Merah */
            color: white;
            border: 2px solid #1a1a1a; /* Border hitam biar kontras */
        }

        /* Content Wrapper agar Footer selalu di bawah */
        main { flex: 1; }

        /* Footer */
        footer { background: #111; color: #aaa; padding: 50px 0 20px; margin-top: auto; }
        footer h5 { color: #fff; margin-bottom: 20px; font-weight: 600; }
        footer a { color: #aaa; transition: 0.3s; }
        footer a:hover { color: #03e9f4; }
        .footer-links a { display: inline-block; padding: 3px 0; }
    </style>
    @stack('styles')
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-dark sticky-top">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <i class="fa fa-music me-2"></i>Sound Wave
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Katalog</a></li>
                    </ul>

                    <ul class="navbar-nav ms-auto align-items-center">
                        <li class="nav-item me-3">
                            <a class="nav-link position-relative" href="{{ route('wishlist.index') }}" title="Wishlist">
                                <i class="fa fa-heart fa-lg"></i>
                                <span class="badge-cart">
                                    {{ count((array) session('wishlist')) }}
                                </span>
                            </a>
                        </li>
                        
                        <li class="nav-item me-3">
                            <a class="nav-link position-relative" href="{{ route('cart') }}">
                                <i class="fa fa-shopping-cart fa-lg"></i>
                                <span class="badge-cart" id="cart-badge-count">
                                    {{ count((array) session('cart')) }}
                                </span>
                            </a>
                        </li>

                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link btn btn-outline-light btn-sm px-4 ms-2 text-white border-secondary" style="border-radius: 20px;" href="{{ route('login') }}">Login</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                    Hi, {{ Auth::user()->name }}
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    @if(Auth::user()->role == 'admin' || Auth::user()->role == 'super_admin')
                                        <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                            <i class="fa fa-tachometer-alt me-2"></i> Dashboard Admin
                                        </a>
                                        <div class="dropdown-divider"></div>
                                    @endif

                                    <a class="dropdown-item" href="{{ route('profile.index') }}">
                                        <i class="fa fa-user me-2"></i> Profil Saya
                                    </a>

                                    <a class="dropdown-item" href="{{ route('customer.orders') }}">
                                        <i class="fa fa-shopping-bag me-2"></i> Pesanan Saya
                                    </a>

                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fa fa-sign-out-alt me-2"></i> Logout
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>

        <footer>
            <div class="container">
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <h5><i class="fa fa-music me-2"></i>Sound Wave</h5>
                        <p class="small">Toko alat musik terlengkap dan terpercaya. Kami menyediakan berbagai macam instrumen berkualitas untuk menunjang performa musikmu.</p>
                    </div>
                    
                    <div class="col-md-4 mb-4">
                        <h5>Links</h5>
                        <ul class="list-unstyled footer-links">
                            <li><a href="{{ url('/') }}" class="text-decoration-none">Home</a></li>
                            <li><a href="{{ route('products.index') }}" class="text-decoration-none">Katalog Produk</a></li>
                            <li><a href="{{ route('about') }}" class="text-decoration-none">Tentang Kami</a></li>
                            <li><a href="{{ route('privacy') }}" class="text-decoration-none">Kebijakan Privasi</a></li>
                        </ul>
                    </div>
                    
                    <div class="col-md-4 mb-4">
                        <h5>Hubungi Kami</h5>
                        <p class="mb-1"><i class="fa fa-whatsapp me-2 text-success"></i> +62 812 3456 7890</p>
                        <p class="mb-1"><i class="fa fa-envelope me-2 text-primary"></i> info@soundwave.com</p>
                        <p><i class="fa fa-map-marker-alt me-2 text-danger"></i> Jl. Musik No. 10, Jakarta</p>
                    </div>
                </div>
                <hr style="border-color: #333;">
                <div class="text-center small text-secondary">
                    &copy; 2025 Sound Wave Music Store. All Rights Reserved.
                </div>
            </div>
        </footer>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @yield('scripts')
    @stack('scripts')

    <script>
        $(document).ready(function() {
            // Tangkap semua klik pada tombol yang punya class ajax-add-to-cart
            $(document).on('click', '.ajax-add-to-cart', function(e) {
                e.preventDefault(); // Cegah halaman reload
                
                let btn = $(this);
                let url = btn.attr('href');
                let originalHtml = btn.html();

                // Ubah tombol jadi status loading
                btn.html('<i class="fa fa-spinner fa-spin me-1"></i> Proses...');
                btn.css('pointer-events', 'none');

                // Kirim request AJAX (Tanpa Refresh)
                $.ajax({
                    url: url,
                    type: 'GET',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    success: function(response) {
                        if(response.success) {
                            // 1. Update angka keranjang merah di pojok kanan atas
                            $('#cart-badge-count').text(response.cartCount);

                            // 2. Tampilkan Popup Keren
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: response.message,
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 3000,
                                timerProgressBar: true,
                                background: '#1a1a1a',
                                color: '#fff',
                                iconColor: '#03e9f4'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Gagal menambahkan produk ke keranjang!',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000
                        });
                    },
                    complete: function() {
                        // Kembalikan tombol seperti semula
                        btn.html(originalHtml);
                        btn.css('pointer-events', 'auto');
                    }
                });
            });
        });
    </script>
</body>
</html>
