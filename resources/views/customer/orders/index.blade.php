@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h3 class="fw-bold"><i class="fa fa-shopping-bag me-2"></i>Pesanan Saya</h3>
            <a href="{{ route('products.index') }}" class="btn btn-primary rounded-pill px-4">Lanjut Belanja</a>
        </div>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-body p-0">
            @if($orders->isEmpty())
                <div class="text-center py-5">
                    <i class="fa fa-box-open fa-4x text-muted mb-3"></i>
                    <h4>Belum ada pesanan</h4>
                    <p class="text-muted">Anda belum melakukan pesanan apapun.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="py-3 ps-4">Invoice</th>
                                <th class="py-3">Tanggal</th>
                                <th class="py-3">Total Belanja</th>
                                <th class="py-3">Status Pembayaran</th>
                                <th class="py-3">Status Pengiriman</th>
                                <th class="py-3 text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            <tr>
                                <td class="ps-4 fw-bold text-dark">{{ $order->invoice_number }}</td>
                                <td>{{ $order->created_at->format('d M Y, H:i') }}</td>
                                <td>Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
                                <td>
                                    @if($order->payment_status == 'pending')
                                        <span class="badge bg-warning text-dark"><i class="fa fa-clock me-1"></i> Menunggu Pembayaran</span>
                                    @elseif($order->payment_status == 'paid')
                                        <span class="badge bg-success"><i class="fa fa-check-circle me-1"></i> Lunas</span>
                                    @else
                                        <span class="badge bg-danger"><i class="fa fa-times-circle me-1"></i> Gagal/Expired</span>
                                    @endif
                                </td>
                                <td>
                                    @if($order->status == 'pending')
                                        <span class="badge bg-secondary">Menunggu Diproses</span>
                                    @elseif($order->status == 'diproses')
                                        <span class="badge bg-info text-dark">Diproses</span>
                                    @elseif($order->status == 'dikirim')
                                        <span class="badge bg-primary">Dalam Pengiriman</span>
                                    @elseif($order->status == 'selesai')
                                        <span class="badge bg-success">Selesai</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('customer.orders.show', $order->id) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">Detail</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
