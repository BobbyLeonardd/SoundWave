@extends('layouts.admin')

@section('content')
<div class="">
    <div class="page-title">
        <div class="title_left">
            <h3>Edit Produk</h3>
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="row">
        <div class="col-md-12 col-sm-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Form Edit: <small>{{ $product->name }}</small></h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <br />
                    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="form-horizontal form-label-left">
                        @csrf
                        @method('PUT') 

                        <div class="form-group row">
                            <label class="control-label col-md-3 col-sm-3 ">Kategori</label>
                            <div class="col-md-9 col-sm-9 ">
                                <select name="category_id" class="form-control" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ $cat->id == $product->category_id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="control-label col-md-3 col-sm-3 ">Nama Produk</label>
                            <div class="col-md-9 col-sm-9 ">
                                <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="control-label col-md-3 col-sm-3 ">Harga (Rp)</label>
                            <div class="col-md-9 col-sm-9 ">
                                <input type="number" name="price" class="form-control" value="{{ $product->price }}" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="control-label col-md-3 col-sm-3 ">Stok</label>
                            <div class="col-md-9 col-sm-9 ">
                                <input type="number" name="stock" class="form-control" value="{{ $product->stock }}" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="control-label col-md-3 col-sm-3 ">Deskripsi</label>
                            <div class="col-md-9 col-sm-9 ">
                                <textarea name="description" class="form-control" rows="4">{{ $product->description }}</textarea>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="control-label col-md-3 col-sm-3 ">Foto Saat Ini</label>
                            <div class="col-md-9 col-sm-9 ">
                                @if($product->image)
                                    <img src="{{ asset('assets/images/'.$product->image) }}" width="100" style="border:1px solid #ddd; padding:5px;">
                                @else
                                    <span class="text-muted">Tidak ada gambar</span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="control-label col-md-3 col-sm-3 ">Ganti Foto (Opsional)</label>
                            <div class="col-md-9 col-sm-9 ">
                                <input type="file" name="image" class="form-control">
                                <small class="text-muted">Biarkan kosong jika tidak ingin mengganti foto.</small>
                            </div>
                        </div>

                        <div class="ln_solid"></div>
                        <div class="form-group">
                            <div class="col-md-9 col-sm-9  offset-md-3">
                                <a href="{{ route('admin.products') }}" class="btn btn-secondary">Batal</a>
                                <button type="submit" class="btn btn-primary">Update Perubahan</button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection