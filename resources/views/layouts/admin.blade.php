<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Sound Wave | Admin Panel</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/soundwave-icon.svg') }}">

    <link href="{{ asset('assets/admin/vendors/bootstrap/dist/css/bootstrap.min.css') }}" rel="stylesheet">
    
    <link href="{{ asset('assets/admin/vendors/font-awesome/css/font-awesome.min.css') }}" rel="stylesheet">
    
    <link href="{{ asset('assets/admin/build/css/custom.min.css') }}" rel="stylesheet">

    <style>
        .right_col { min-height: 100vh !important; }
        .left_col { min-height: 100vh !important; height: 100%; }
        .main_container { min-height: 100vh; background: #2A3F54; }
        body { overflow-x: hidden; background: #2A3F54; }
        
        .nav_menu {
            min-height: 57px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 22px 0 0;
        }
        .top_nav .admin-topbar {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .nav.toggle {
            width: auto;
            float: none;
            margin: 0;
            padding: 0;
        }
        .admin-menu-toggle {
            width: 44px;
            height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 0;
            background: transparent;
            color: #2A3F54;
            cursor: pointer;
            border-radius: 4px;
        }
        .admin-menu-toggle:hover,
        .admin-menu-toggle:focus {
            background: #D9DEE4;
            color: #1A2F43;
            outline: 0;
        }
        .admin-menu-toggle i {
            font-size: 24px;
            line-height: 1;
        }
        .top_nav .admin-actions {
            width: auto !important;
            margin: 0 !important;
            display: flex !important;
            align-items: center;
            justify-content: flex-end;
            gap: 14px;
            float: none !important;
            padding: 0;
        }
        .top_nav .admin-actions li {
            display: flex !important;
            align-items: center;
            float: none !important;
            position: static !important;
        }
        .user-profile {
            height: 44px;
            display: inline-flex !important;
            align-items: center;
            gap: 8px;
            margin: 0;
            padding: 0;
            color: #34495E !important;
            font-weight: 600;
            white-space: nowrap;
            line-height: 1;
        }
        .user-profile img {
            width: 32px !important;
            height: 32px !important;
            margin: 0 !important;
            object-fit: cover;
            border-radius: 50%;
        }
        .logout-form {
            margin: 0;
        }
        .logout-button {
            height: 34px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin: 0 !important;
            border-radius: 18px;
            padding: 6px 16px;
            line-height: 1;
            font-weight: 600;
        }
        .site_title {
            display: flex !important;
            align-items: center;
            gap: 10px;
            padding-left: 12px !important;
        }
        .site_title .brand-icon {
            width: 32px;
            height: 32px;
            flex: 0 0 32px;
            border: 1px solid rgba(236, 240, 241, 0.75);
            border-radius: 50%;
            padding: 3px;
            background: rgba(255, 255, 255, 0.08);
        }
        .nav-sm .navbar.nav_title .site_title {
            justify-content: center;
            padding-left: 0 !important;
        }
        .nav-sm .navbar.nav_title .site_title .brand-icon {
            margin: 0;
        }

        /* Modern Admin Styling Overrides */
        .x_panel {
            border: none !important;
            border-radius: 12px !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06) !important;
            background: #fff;
            padding: 20px !important;
            margin-bottom: 24px;
        }
        
        .x_title {
            border-bottom: 1px solid #f1f5f9 !important;
            padding-bottom: 15px !important;
            margin-bottom: 20px !important;
        }

        .x_title h2 {
            font-weight: 700 !important;
            color: #1e293b !important;
        }

        /* Modern Table & Scrollable Area */
        .table-responsive {
            max-height: 65vh; /* Membatasi tinggi maksimum tabel */
            overflow-y: auto; /* Memunculkan scroll bar vertikal jika melebihi batas */
            overflow-x: auto;
            border-radius: 8px;
            border: 1px solid #f1f5f9;
        }

        /* Sticky Header agar judul kolom tidak ikut tergulung */
        .table-responsive thead th {
            position: sticky;
            top: 0;
            z-index: 10;
            background-color: #f1f5f9 !important;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #f8fafc !important;
        }
        
        .table > thead > tr > th {
            border-bottom: 2px solid #e2e8f0 !important;
            color: #475569 !important;
            font-weight: 600 !important;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
            background-color: #f1f5f9;
        }

        .table > tbody > tr > td {
            vertical-align: middle !important;
            border-top: 1px solid #f1f5f9 !important;
            color: #334155;
        }

        /* Modern Badges & General Overrides */
        .badge {
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 11px;
            letter-spacing: 0.5px;
        }

        /* Status Spesifik Order */
        .badge-pending { background-color: #fef08a !important; color: #854d0e !important; border: 1px solid #fde047; }
        .badge-paid { background-color: #bbf7d0 !important; color: #166534 !important; border: 1px solid #86efac; }
        .badge-failed { background-color: #fecaca !important; color: #991b1b !important; border: 1px solid #fca5a5; }
        
        .badge-shipping-pending { background-color: #e2e8f0 !important; color: #475569 !important; border: 1px solid #cbd5e1; }
        .badge-shipping-diproses { background-color: #bae6fd !important; color: #075985 !important; border: 1px solid #7dd3fc; }
        .badge-shipping-dikirim { background-color: #bfdbfe !important; color: #1e40af !important; border: 1px solid #93c5fd; }
        .badge-shipping-selesai { background-color: #86efac !important; color: #14532d !important; border: 1px solid #4ade80; }

        /* Badge Standar Bootstrap */
        .badge-success { background-color: #dcfce7 !important; color: #166534 !important; border: 1px solid #86efac; }
        .badge-danger { background-color: #fee2e2 !important; color: #991b1b !important; border: 1px solid #fca5a5; }
        .badge-warning { background-color: #fef9c3 !important; color: #854d0e !important; border: 1px solid #fde047; }
        .badge-info { background-color: #e0f2fe !important; color: #075985 !important; border: 1px solid #7dd3fc; }
        .badge-secondary { background-color: #f1f5f9 !important; color: #475569 !important; border: 1px solid #cbd5e1; }

        /* Global Buttons */
        .btn, .btn-modern {
            border-radius: 8px !important;
            font-weight: 600 !important;
            transition: all 0.2s !important;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05) !important;
        }
        .btn:hover, .btn-modern:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1) !important;
        }
        .btn-primary { background: #03e9f4 !important; border-color: #03e9f4 !important; color: #000 !important; }
        .btn-primary:hover { background: #02b6c0 !important; border-color: #02b6c0 !important; }

        /* Sidebar & Navigation Modernization */
        .main_container, body { background: #0f172a !important; } /* Dark slate background */
        .left_col { background: #0f172a !important; }
        .nav_title { background: #0f172a !important; }
        .nav.side-menu > li.active > a {
            background: linear-gradient(to right, #03e9f4, #02b6c0) !important;
            color: #000 !important;
            box-shadow: 0 4px 6px -1px rgba(3, 233, 244, 0.4);
            border-radius: 8px;
            margin: 0 10px;
        }
        .nav.side-menu > li > a { margin: 5px 10px; border-radius: 8px; transition: all 0.3s; font-weight: 500;}
        .nav.side-menu > li > a:hover { background: rgba(255,255,255,0.05) !important; }
        .nav.side-menu > li > a i { width: 30px; text-align: center; }
        
        /* Dashboard Tiles Overrides */
        .tile-stats {
            background: #fff;
            border: none !important;
            border-radius: 16px !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06) !important;
            padding: 24px !important;
            transition: transform 0.2s;
            position: relative;
            overflow: hidden;
        }
        .tile-stats:hover { transform: translateY(-5px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1) !important; }
        .tile-stats .icon { width: auto !important; height: auto !important; right: 20px !important; top: 20px !important; }
        .tile-stats .icon i { color: rgba(3, 233, 244, 0.25) !important; font-size: 60px !important; }
        .tile-stats .count { font-size: 32px !important; font-weight: 800 !important; color: #1e293b; margin-left: 0 !important; }
        .tile-stats h3 { font-size: 16px !important; font-weight: 600 !important; color: #64748b; margin-left: 0 !important; margin-top: 5px !important;}
        .tile-stats p { display: none; /* Hide default generic text to make it cleaner */ }
    </style>
  </head>

  <body class="nav-md">
    <div class="container body">
      <div class="main_container">
        
        <div class="col-md-3 left_col">
          <div class="left_col scroll-view">
            <div class="navbar nav_title" style="border: 0;">
              <a href="{{ route('admin.dashboard') }}" class="site_title">
                <img src="{{ asset('assets/images/soundwave-icon.svg') }}" alt="Sound Wave" class="brand-icon">
                <span>Sound Wave</span>
              </a>
            </div>
            <div class="clearfix"></div>

            <div class="profile clearfix">
              <div class="profile_pic">
                <img src="{{ asset('assets/images/user.png') }}" alt="..." class="img-circle profile_img">
              </div>
              <div class="profile_info">
                <span>Welcome,</span>
                <h2>{{ Auth::user()->name ?? 'Admin' }}</h2>
              </div>
            </div>

            <br />

            <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
              <div class="menu_section">
                <h3>General</h3>
                <ul class="nav side-menu">
                  <li><a href="{{ route('admin.dashboard') }}"><i class="fa fa-home"></i> Beranda</a></li>
                  
                  @if(Auth::user()->role == 'super_admin')
                    <li><a href="{{ route('admin.users') }}"><i class="fa fa-users"></i> Users & Customer</a></li>
                  @endif

                  <li><a href="{{ route('admin.categories') }}"><i class="fa fa-list"></i> Kategori Alat Musik</a></li>
                  
                  <li><a href="{{ route('admin.products') }}"><i class="fa fa-headphones"></i> Produk / Alat Musik</a></li>
                  
                  <li><a href="{{ route('admin.orders') }}"><i class="fa fa-shopping-cart"></i> Pesanan</a></li>
                  
                  <li><a href="{{ route('admin.news') }}"><i class="fa fa-newspaper-o"></i> Berita / Artikel</a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>

        <div class="top_nav">
            <div class="nav_menu">
              <div class="admin-topbar">
                <div class="nav toggle">
                  <button type="button" id="menu_toggle" class="admin-menu-toggle" title="Tutup / buka sidebar" aria-label="Tutup / buka sidebar">
                    <i class="fa fa-bars"></i>
                  </button>
                </div>
                
                <nav class="nav navbar-nav">
                  <ul class="navbar-right admin-actions">
                    
                    <li class="nav-item">
                      <a href="javascript:;" class="user-profile">
                        <img src="{{ asset('assets/images/user.png') }}" alt="">
                        {{ Auth::user()->name ?? 'Guest' }}
                      </a>
                    </li>

                    <li class="nav-item pl-2">
                        <form action="{{ route('logout') }}" method="POST" class="logout-form">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm logout-button" title="Keluar / Logout">
                                <i class="fa fa-sign-out"></i> Keluar
                            </button>
                        </form>
                    </li>

                  </ul>
                </nav>
              </div>
            </div>
          </div>
        <div class="right_col" role="main">
            @yield('content')
        </div>

        <footer>
          <div class="pull-right">
            Sound Wave - Sistem Informasi Penjualan Alat Musik
          </div>
          <div class="clearfix"></div>
        </footer>

      </div>
    </div>

    <script src="{{ asset('assets/admin/vendors/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendors/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/admin/build/js/custom.min.js') }}"></script>
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        var oldToggle = document.getElementById('menu_toggle');
        if (!oldToggle) return;

        var toggle = oldToggle.cloneNode(true);
        oldToggle.parentNode.replaceChild(toggle, oldToggle);

        toggle.addEventListener('click', function () {
          document.body.classList.toggle('nav-md');
          document.body.classList.toggle('nav-sm');

          var activeItems = document.querySelectorAll('#sidebar-menu li.active, #sidebar-menu li.active-sm');
          activeItems.forEach(function (item) {
            item.classList.toggle('active');
            item.classList.toggle('active-sm');
          });
        });
      });
    </script>
    
  </body>
</html>
