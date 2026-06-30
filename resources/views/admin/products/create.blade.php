@extends('layouts.admin')

@section('content')
<div class="">
    <div class="page-title">
        <div class="title_left">
            <h3>Tambah Alat Musik Baru</h3>
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="row">
        <div class="col-md-12 col-sm-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Form Produk</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <br />
                    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="form-horizontal form-label-left">
                        @csrf

                        <div class="form-group row">
                            <label class="control-label col-md-3 col-sm-3 ">Kategori</label>
                            <div class="col-md-9 col-sm-9 ">
                                <select name="category_id" class="form-control" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="control-label col-md-3 col-sm-3 ">Nama Produk</label>
                            <div class="col-md-9 col-sm-9 ">
                                <input type="text" name="name" class="form-control" placeholder="Contoh: Fender Stratocaster" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="control-label col-md-3 col-sm-3 ">Harga (Rp)</label>
                            <div class="col-md-9 col-sm-9 ">
                                <input type="number" name="price" class="form-control" placeholder="Contoh: 15000000" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="control-label col-md-3 col-sm-3 ">Stok Awal</label>
                            <div class="col-md-9 col-sm-9 ">
                                <input type="number" name="stock" class="form-control" placeholder="Jumlah stok tersedia" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="control-label col-md-3 col-sm-3 ">Deskripsi</label>
                            <div class="col-md-9 col-sm-9 ">
                                <textarea name="description" class="form-control" rows="4" placeholder="Jelaskan spesifikasi alat musik ini..."></textarea>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="control-label col-md-3 col-sm-3 ">Foto Produk</label>
                            <div class="col-md-9 col-sm-9 ">
                                <input type="file" name="image" class="form-control">
                            </div>
                        </div>

                        <div class="ln_solid"></div>
                        <div class="form-group">
                            <div class="col-md-9 col-sm-9  offset-md-3">
                                <a href="{{ route('admin.products') }}" class="btn btn-secondary">Batal</a>
                                <button type="submit" class="btn btn-success">Simpan Produk</button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection