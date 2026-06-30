@extends('layouts.admin')

@section('content')
<div class="">
    <div class="page-title">
        <div class="title_left">
            <h3>Detail Pesanan</h3>
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="row">
        <div class="col-md-12">
            
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="x_panel">
                <div class="x_title">
                    <h2>Invoice: <small class="text-primary">{{ $order->invoice_number }}</small></h2>
                    <ul class="nav navbar-right panel_toolbox">
                        <li><a href="{{ route('admin.orders') }}" class="btn btn-secondary btn-sm text-white"><i class="fa fa-arrow-left"></i> Kembali</a></li>
                    </ul>
                    <div class="clearfix"></div>
                </div>
                
                <div class="x_content">
                    <section class="content invoice">
                        <div class="row invoice-info">
                            <div class="col-sm-4 invoice-col">
                                Kepada (Customer)
                                <address>
                                    <strong>{{ $order->user->name }}</strong>
                                    <br>{{ $order->user->email }}
                                    <br><strong>Alamat Pengiriman:</strong>
                                    <br>{{ $order->shipping_address }}
                                </address>
                            </div>
                            <div class="col-sm-4 invoice-col">
                                <b>Invoice {{ $order->invoice_number }}</b>
                                <br>
                                <b>Order ID:</b> #{{ $order->id }}
                                <br>
                                <b>Tanggal:</b> {{ $order->created_at->format('d/m/Y H:i') }}
                                <br>
                                <b>Status Pengiriman:</b> 
                                    @if($order->status == 'pending') <span class="badge badge-secondary">Menunggu Diproses</span>
                                    @elseif($order->status == 'diproses') <span class="badge badge-info">Diproses</span>
                                    @elseif($order->status == 'dikirim') <span class="badge badge-primary">Dalam Pengiriman</span>
                                    @elseif($order->status == 'selesai') <span class="badge badge-success">Selesai</span>
                                    @endif
                            </div>
                            <div class="col-sm-4 invoice-col">
                                <b>Detail Pembayaran & Kurir</b>
                                <br>
                                <b>Metode Bayar:</b> {{ $order->payment_method }}
                                <br>
                                <b>Kode Bayar:</b> {{ $order->payment_code }}
                                <br>
                                <b>Status Pembayaran:</b> 
                                    @if($order->payment_status == 'pending') <span class="badge badge-warning text-dark">PENDING</span>
                                    @elseif($order->payment_status == 'paid') <span class="badge badge-success">LUNAS</span>
                                    @elseif($order->payment_status == 'failed') <span class="badge badge-danger">GAGAL/EXPIRED</span>
                                    @endif
                                <br>
                                <b>Kurir:</b> {{ strtoupper($order->shipping_method) }}
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-xs-12 table">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Qty</th>
                                            <th>Produk</th>
                                            <th>Harga Satuan</th>
                                            <th>Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($order->items as $item)
                                        <tr>
                                            <td>{{ $item->quantity }}</td>
                                            <td>{{ $item->product ? $item->product->name : 'Produk Dihapus' }}</td>
                                            <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <!-- Admin Action Panel -->
                                <div class="card bg-light p-3 border">
                                    <h5 class="fw-bold"><i class="fa fa-cogs"></i> Kontrol Admin</h5>
                                    
                                    @if($order->payment_status == 'pending')
                                        <p class="text-warning"><i class="fa fa-exclamation-triangle"></i> Pembayaran belum dilunasi oleh customer.</p>
                                        <form action="{{ route('admin.orders.verify', $order->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-success btn-lg" onclick="return confirm('Apakah Anda yakin dana sudah masuk dan ingin memverifikasi pesanan ini?')">
                                                <i class="fa fa-check-circle"></i> Verifikasi Pembayaran
                                            </button>
                                        </form>
                                    @elseif($order->payment_status == 'paid')
                                        <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="form-group">
                                                <label>Update Status Pengiriman:</label>
                                                <div class="input-group">
                                                    <select name="status" class="form-control">
                                                        <option value="diproses" {{ $order->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                                        <option value="dikirim" {{ $order->status == 'dikirim' ? 'selected' : '' }}>Dalam Pengiriman</option>
                                                        <option value="selesai" {{ $order->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                                    </select>
                                                    <span class="input-group-btn">
                                                        <button type="submit" class="btn btn-primary">Update Status</button>
                                                    </span>
                                                </div>
                                            </div>
                                        </form>
                                    @elseif($order->payment_status == 'failed')
                                        <p class="text-danger"><i class="fa fa-times-circle"></i> Pesanan ini telah kadaluarsa atau gagal pembayarannya.</p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <p class="lead">Ringkasan Biaya</p>
                                <div class="table-responsive">
                                    <table class="table">
                                        <tbody>
                                            <tr>
                                                <th style="width:50%">Subtotal Barang:</th>
                                                <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                            </tr>
                                            <tr>
                                                <th>Ongkos Kirim:</th>
                                                <td>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</td>
                                            </tr>
                                            <tr>
                                                <th class="text-primary" style="font-size: 18px;">Total Bayar:</th>
                                                <td class="text-primary" style="font-size: 18px;"><b>Rp {{ number_format($order->grand_total, 0, ',', '.') }}</b></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="row no-print mt-4">
                            <div class="col-xs-12 text-right">
                                <button class="btn btn-default" onclick="window.print();"><i class="fa fa-print"></i> Print Invoice</button>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection