@extends('layouts.admin')

@section('content')
<div class="">
    <div class="page-title">
        <div class="title_left">
            <h3>Buat Berita Baru</h3>
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="row">
        <div class="col-md-12">
            <div class="x_panel">
                <div class="x_content">
                    <br />
                    <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data" class="form-horizontal form-label-left">
                        @csrf

                        <div class="form-group row">
                            <label class="control-label col-md-3">Judul Berita</label>
                            <div class="col-md-9">
                                <input type="text" name="title" class="form-control" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="control-label col-md-3">Gambar Cover</label>
                            <div class="col-md-9">
                                <input type="file" name="image" class="form-control">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="control-label col-md-3">Isi Berita</label>
                            <div class="col-md-9">
                                <textarea name="content" class="form-control" rows="10" required></textarea>
                            </div>
                        </div>

                        <div class="ln_solid"></div>
                        <div class="form-group">
                            <div class="col-md-9 offset-md-3">
                                <a href="{{ route('admin.news') }}" class="btn btn-secondary">Batal</a>
                                <button type="submit" class="btn btn-success">Posting</button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection