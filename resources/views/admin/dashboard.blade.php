@extends('layouts.admin')

@section('content')
<div class="row" style="display: inline-block; width: 100%;">
    <div class="top_tiles">
        
        <div class="animated flipInY col-lg-3 col-md-3 col-sm-6">
            <div class="tile-stats">
                <div class="icon"><i class="fa fa-users text-primary"></i></div>
                <div class="count">{{ $totalUsers }}</div>
                <h3>Customer</h3>
                <p>Total pelanggan terdaftar.</p>
            </div>
        </div>

        <div class="animated flipInY col-lg-3 col-md-3 col-sm-6">
            <div class="tile-stats">
                <div class="icon"><i class="fa fa-headphones text-success"></i></div>
                <div class="count">{{ $totalProducts }}</div>
                <h3>Alat Musik</h3>
                <p>Stok produk tersedia.</p>
            </div>
        </div>

        <div class="animated flipInY col-lg-3 col-md-3 col-sm-6">
            <div class="tile-stats">
                <div class="icon"><i class="fa fa-list text-warning"></i></div>
                <div class="count">{{ $totalCategories }}</div>
                <h3>Kategori</h3>
                <p>Jenis instrumen.</p>
            </div>
        </div>

        <div class="animated flipInY col-lg-3 col-md-3 col-sm-6">
            <div class="tile-stats">
                <div class="icon"><i class="fa fa-shopping-cart text-danger"></i></div>
                <div class="count">{{ $totalOrders }}</div>
                <h3>Pesanan</h3>
                <p>Transaksi masuk.</p>
            </div>
        </div>

    </div>
</div>

<div class="row">
    <div class="col-md-12 col-sm-12">
        <div class="x_panel">
            <div class="x_title" style="border-bottom: 1px solid #f1f5f9; padding-bottom: 15px; margin-bottom: 20px;">
                <div class="row align-items-center">
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <h2 style="font-weight: 700; color: #1e293b; margin:0; line-height: 1.5;">
                            Statistik Penjualan <br>
                            <small style="font-weight: 400; color:#64748b; font-size: 13px;">Pendapatan Tahun {{ $selectedYear }}</small>
                        </h2>
                    </div>
                    <div class="col-md-6 col-sm-6 col-xs-12 text-right mt-2 mt-md-0">
                        <form action="{{ route('admin.dashboard') }}" method="GET" class="d-inline-flex align-items-center justify-content-md-end m-0 w-100">
                            <label for="year" class="me-2 mb-0 fw-bold text-muted small" style="margin-right: 10px;">Pilih Tahun:</label>
                            <select name="year" id="year" class="form-select form-select-sm" onchange="this.form.submit()" style="width: auto; border-radius: 6px; border: 1px solid #cbd5e1; padding: 4px 30px 4px 10px; cursor: pointer;">
                                @foreach($availableYears as $year)
                                    <option value="{{ $year }}" {{ $selectedYear == $year ? 'selected' : '' }}>{{ $year }}</option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <canvas id="salesChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Tabel Pesanan Terbaru -->
    <div class="col-md-8 col-sm-12">
        <div class="x_panel" style="min-height: 400px;">
            <div class="x_title" style="border-bottom: 1px solid #f1f5f9; padding-bottom: 15px; margin-bottom: 20px;">
                <div class="row align-items-center">
                    <div class="col-md-8 col-sm-8 col-xs-12">
                        <h2 style="font-weight: 700; color: #1e293b; margin:0; line-height: 1.5;">
                            Pesanan Terbaru <br>
                            <small style="font-weight: 400; color:#64748b; font-size: 13px;">5 Transaksi Terakhir</small>
                        </h2>
                    </div>
                    <div class="col-md-4 col-sm-4 col-xs-12 text-right mt-2 mt-md-0">
                        <a href="{{ route('admin.orders') }}" class="btn btn-sm btn-light" style="border-radius: 6px; border: 1px solid #cbd5e1; font-weight: 600; color: #475569;">Lihat Semua</a>
                    </div>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="x_content mt-3">
                <div class="table-responsive">
                    <table class="table table-striped jambo_table bulk_action">
                        <thead>
                            <tr class="headings">
                                <th class="column-title">Invoice</th>
                                <th class="column-title">Customer</th>
                                <th class="column-title">Status Bayar</th>
                                <th class="column-title">Pengiriman</th>
                                <th class="column-title" style="text-align: right;">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                            <tr class="even pointer">
                                <td class="fw-bold text-primary">{{ $order->invoice_number }}</td>
                                <td>{{ $order->user->name }}</td>
                                <td><span class="badge badge-{{ $order->payment_status }}">{{ strtoupper($order->payment_status) }}</span></td>
                                <td><span class="badge badge-shipping-{{ $order->status }}">{{ strtoupper($order->status) }}</span></td>
                                <td style="text-align: right;" class="fw-bold">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">Belum ada pesanan terbaru.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Peringatan Stok Menipis -->
    <div class="col-md-4 col-sm-12">
        <div class="x_panel" style="min-height: 400px;">
            <div class="x_title" style="border-bottom: 1px solid #f1f5f9; padding-bottom: 15px; margin-bottom: 20px;">
                <div class="row align-items-center">
                    <div class="col-md-7 col-sm-7 col-xs-12">
                        <h2 style="font-weight: 700; color: #1e293b; margin:0; line-height: 1.5;">
                            Peringatan Stok <br>
                            <small style="font-weight: 400; color:#64748b; font-size: 13px;">Sisa <= 5 Unit</small>
                        </h2>
                    </div>
                    <div class="col-md-5 col-sm-5 col-xs-12 text-right mt-2 mt-md-0">
                        <a href="{{ route('admin.products') }}" class="btn btn-sm btn-light" style="border-radius: 6px; border: 1px solid #cbd5e1; font-weight: 600; color: #475569;">Cek Stok</a>
                    </div>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="x_content mt-3">
                @if($lowStockProducts->count() > 0)
                    <div style="display: flex; flex-direction: column; gap: 15px;">
                        @foreach($lowStockProducts as $product)
                        <div style="display: flex; align-items: center; justify-content: space-between; padding: 12px; background: #f8fafc; border-radius: 8px; border: 1px solid #f1f5f9;">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <img src="{{ $product->image ? asset('assets/images/'.$product->image) : 'https://via.placeholder.com/50' }}" alt="img" style="border-radius: 6px; width: 45px; height: 45px; object-fit: cover;">
                                <div>
                                    <div style="font-weight: 600; color: #1e293b; font-size: 13px;">{{ Str::limit($product->name, 25) }}</div>
                                    <div class="text-muted" style="font-size: 11px;">Kategori: {{ optional($product->category)->name }}</div>
                                </div>
                            </div>
                            <div>
                                <span class="badge badge-danger" style="font-size: 12px;">Sisa {{ $product->stock }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center text-muted py-5" style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 250px;">
                        <i class="fa fa-check-circle text-success" style="font-size: 48px; margin-bottom: 15px; opacity: 0.8;"></i>
                        <h4 style="color: #334155; font-weight: 600;">Stok Aman!</h4>
                        <p style="font-size: 13px;">Semua produk memiliki lebih dari 5 unit stok.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('salesChart').getContext('2d');
        
        let gradientFill = ctx.createLinearGradient(0, 0, 0, 400);
        gradientFill.addColorStop(0, 'rgba(13, 148, 136, 0.5)');
        gradientFill.addColorStop(1, 'rgba(13, 148, 136, 0.0)');

        const salesChart = new Chart(ctx, {
            type: 'line', 
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: ' Pendapatan (Juta Rupiah)',
                    data: @json($salesData), 
                    backgroundColor: gradientFill, 
                    borderColor: '#0d9488',       
                    borderWidth: 3,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#0d9488',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointHoverBackgroundColor: '#0d9488',
                    pointHoverBorderColor: '#ffffff',
                    pointHoverBorderWidth: 3,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                scales: {
                    y: { 
                        beginAtZero: true, 
                        grid: { 
                            color: 'rgba(0, 0, 0, 0.04)',
                            drawBorder: false,
                            borderDash: [5, 5]
                        },
                        ticks: {
                            color: '#64748b',
                            font: { size: 11, family: "'Inter', sans-serif" }
                        }
                    },
                    x: { 
                        grid: { 
                            display: false,
                            drawBorder: false
                        },
                        ticks: {
                            color: '#64748b',
                            font: { size: 11, family: "'Inter', sans-serif" }
                        }
                    }
                },
                plugins: {
                    legend: { 
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        titleColor: '#f8fafc',
                        bodyColor: '#f8fafc',
                        bodyFont: { font: { size: 13, weight: 'bold' } },
                        padding: 12,
                        cornerRadius: 8,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + context.parsed.y + ' Juta';
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endsection