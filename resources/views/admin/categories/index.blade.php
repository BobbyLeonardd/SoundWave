@extends('layouts.admin')

@section('content')
<div class="">
    <div class="page-title">
        <div class="title_left">
            <h3>Kategori Alat Musik</h3>
        </div>
    </div>

    <div class="clearfix"></div>

    <div class="row">
        <div class="col-md-12 col-sm-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Daftar Kategori <small>Kelola jenis alat musik</small></h2>
                    <ul class="nav navbar-right panel_toolbox">
                        <li><a href="{{ route('admin.categories.create') }}" class="btn btn-primary text-white"><i class="fa fa-plus"></i> Tambah Baru</a></li>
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
                                    <th class="column-title">No </th>
                                    <th class="column-title">Nama Kategori </th>
                                    <th class="column-title">Slug </th>
                                    <th class="column-title no-link last"><span class="nobr">Aksi</span></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($categories as $key => $category)
                                <tr class="even pointer">
                                    <td class=" ">{{ $key + 1 }}</td>
                                    <td class=" ">{{ $category->name }}</td>
                                    <td class=" ">{{ $category->slug }}</td>
                                    <td class=" last">
                                        <form action="{{ route('admin.categories.delete', $category->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i> Hapus</button>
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