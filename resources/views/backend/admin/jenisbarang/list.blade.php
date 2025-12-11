@extends('layout.layout')
@section('content')
<div class="content-body">
    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <div class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active"><a href="/jenis-barang">{{$title}}</a></li>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                                        <h4 class="card-title">{{$title}}</h4>
                                        <button class="btn btn-primary btn-sm btn-rounded ml-auto" data-toggle="modal" data-target="#modalCreate">
                                            <i class="fa fa-plus"></i>Tambah
                                        </button>
                                    </div>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered zero-configuration">
                                <thead>
                                    <tr>
                                        <th>NO</th>
                                        <th>JENIS BARANG</th>
                                        <th>ACTION</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php 
                                    $no = 1;
                                    @endphp
                                    <!--Perulangan u/ menampilkan data user-->
                                    @foreach($data_jenis as $row)
                                    <tr>
                                        <td>{{$no++}}</td>
                                        <td>{{$row->nama_jenis}}</td>
                                        <td>
                                            <a href="#modalEdit{{$row->id}}" data-toggle="modal" class="btn btn-xs btn-warning">
                                                <i class="fa fa-edit"></i>Edit
                                            </a>
                                            <a href="#modalHapus{{$row->id}}" data-toggle="modal" class="btn btn-xs btn-danger">
                                                 <i class="fa fa-trash"></i>Hapus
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
</div>
<!--Mmebuat modal untuk create-->
<div class="modal fade" id="modalCreate" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah{{$title}}</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form method="post" action="/jenis-barang/store">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Jenis Barang</label>
                        <input type="text" class="form-control" name="nama_jenis" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fa fa-undo"></i>Close
                    </button>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i>Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!--Mmebuat modal untuk hapus-->
@foreach($data_jenis as $u)
<div class="modal fade" id="modalEdit{{$u->id}}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit{{$title}}</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form method="post" action="/jenis-barang/update/{{$u->id}}">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                    <label>Jenis Barang</label>
                        <input type="text" class="form-control" name="nama_jenis" value="{{$u->nama_jenis}}" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fa fa-undo"></i>Close
                    </button>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i>Update Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
<!--Mmebuat modal untuk hapus-->
@foreach($data_jenis as $d)
<div class="modal fade" id="modalHapus{{$d->id}}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hapus{{$title}}</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form method="GET" action="/jenis-barang/destroy/{{$d->id}}">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <h5>Apakah Anda ingin menghapus data ini?</h5>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fa fa-undo"></i>Close
                    </button>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i>Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection