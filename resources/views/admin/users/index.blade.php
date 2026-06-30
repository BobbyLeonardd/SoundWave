@extends('layouts.admin')

@section('content')
<div class="">
    <div class="page-title">
        <div class="title_left">
            <h3>Data Pelanggan</h3>
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="row">
        <div class="col-md-12 col-sm-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Daftar Customer Terdaftar</h2>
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
                                    <th class="column-title">Nama Lengkap </th>
                                    <th class="column-title">Email </th>
                                    <th class="column-title">Role </th>
                                    <th class="column-title">Bergabung Sejak </th>
                                    <th class="column-title last"><span class="nobr">Aksi</span></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($users as $key => $user)
                                <tr class="even pointer">
                                    <td class=" ">{{ $key + 1 }}</td>
                                    <td class=" ">
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('assets/images/user.png') }}" class="avatar mr-2" style="width: 30px; border-radius: 50%;">
                                            <strong>{{ $user->name }}</strong>
                                        </div>
                                    </td>
                                    <td class=" ">{{ $user->email }}</td>
                                    <td class=" "><span class="badge badge-primary">{{ $user->role }}</span></td>
                                    <td class=" ">{{ $user->created_at->format('d M Y') }}</td>
                                    <td class=" last">
                                        <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user ini? Data pesanan mereka mungkin akan hilang/error.')">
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