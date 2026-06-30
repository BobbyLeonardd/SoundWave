@extends('layouts.admin')

@section('content')
<div class="">
    <div class="page-title">
        <div class="title_left">
            <h3>Produk / Alat Musik</h3>
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="row">
        <div class="col-md-12 col-sm-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Daftar Alat Musik <small>Stok gudang</small></h2>
                    <ul class="nav navbar-right panel_toolbox">
                        <li><a href="{{ route('admin.products.create') }}" class="btn btn-primary text-white"><i class="fa fa-plus"></i> Tambah Produk</a></li>
                    </ul>
                    <div class="clearfix"></div>
                </div>

                <div class="x_content">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped jambo_table bulk_action">
                            <thead>
                                <tr class="headings">
                                    <th class="column-title">No</th>
                                    <th class="column-title">Foto</th>
                                    <th class="column-title">Nama Produk</th>
                                    <th class="column-title">Kategori</th>
                                    <th class="column-title">Harga</th>
                                    <th class="column-title">Stok</th>
                                    <th class="column-title last text-center" style="width: 15%;"><span class="nobr">Aksi</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($products as $key => $product)
                                <tr class="even pointer">
                                    <td class=" ">{{ $key + 1 }}</td>
                                    <td class=" ">
                                        @if($product->image)
                                            <img src="{{ asset('assets/images/'.$product->image) }}" width="50" style="border-radius: 4px;">
                                        @else
                                            <span class="badge badge-secondary">No Image</span>
                                        @endif
                                    </td>
                                    <td class=" "><strong>{{ $product->name }}</strong></td>
                                    <td class=" "><span class="badge badge-info">{{ $product->category->name }}</span></td>
                                    <td class=" ">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                    <td class=" ">
                                        @if($product->stock > 0)
                                            <span class="badge badge-success">{{ $product->stock }} Unit</span>
                                        @else
                                            <span class="badge badge-danger">Habis</span>
                                        @endif
                                    </td>
                                    
                                    <td class="last text-center" style="white-space: nowrap;">
                                        
                                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-warning btn-sm text-white" title="Edit" style="margin-right: 5px;">
                                            <i class="fa fa-pencil"></i>
                                        </a>

                                        <form action="{{ route('admin.products.delete', $product->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>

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