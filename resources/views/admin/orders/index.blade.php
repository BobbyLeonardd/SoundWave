@extends('layouts.admin')

@section('content')
<div class="">
    <div class="page-title">
        <div class="title_left">
            <h3>Daftar Pesanan Masuk</h3>
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="row">
        <div class="col-md-12 col-sm-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Transaksi Penjualan</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <div class="table-responsive">
                        <table class="table table-striped jambo_table bulk_action">
                            <thead>
                                <tr class="headings">
                                    <th class="column-title">No </th>
                                    <th class="column-title">Invoice </th>
                                    <th class="column-title">Nama Customer </th>
                                    <th class="column-title">Tanggal </th>
                                    <th class="column-title">Total Bayar </th>
                                    <th class="column-title">Status Bayar </th>
                                    <th class="column-title">Pengiriman </th>
                                    <th class="column-title last"><span class="nobr">Aksi</span></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($orders as $key => $order)
                                <tr class="even pointer">
                                    <td class=" ">{{ $key + 1 }}</td>
                                    <td class="fw-bold text-primary">{{ $order->invoice_number }}</td>
                                    <td class=" ">{{ $order->user->name }}</td>
                                    <td class=" ">{{ $order->created_at->format('d M Y H:i') }}</td>
                                    <td class="fw-bold">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
                                    <td class=" ">
                                        <span class="badge badge-{{ $order->payment_status }}">
                                            {{ strtoupper($order->payment_status) }}
                                        </span>
                                    </td>
                                    <td class=" ">
                                        <span class="badge badge-shipping-{{ $order->status }}">
                                            {{ strtoupper($order->status) }}
                                        </span>
                                    </td>
                                    <td class=" last">
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-modern btn-info btn-sm text-white">
                                            <i class="fa fa-eye"></i> Lihat
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection