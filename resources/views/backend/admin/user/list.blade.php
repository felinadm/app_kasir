@extends('layout.layout')
@section('content')
<div class="content-body">
    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <div class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active"><a href="#">{{$title}}</a></li>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <!--membuay alert setelah pros insert, update dan hapus berhasil-->
                @if(session()->has('true'))
                <div class="alert alert-success text-center">{{session()->get('true')}}</div>
                @endif
                 <!--membuay alert setelah pros insert, update dan hapus gagal-->
                 @if(session()->has('false'))
                <div class="alert alert-danger text-center">{{session()->get('false')}}</div>
                @endif
                <div class="card">
                    <div class="card-body">
                        <div class="card r-2x p">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="font-bold text-u-c">
                                        <h4 class="card-title">{{$title}}</h4>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="font-bold text-u-c" style="float:right">
                                    <a href="/user/create" class="btn btn-md btn-primary align-right"><i class="fa fa-plus"></i>Tambah</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered zero-configuration">
                                <thead>
                                    <tr>
                                        <th>NO</th>
                                        <th>NAMA</th>
                                        <th>EMAIL</th>
                                        <th>ROLE</th>
                                        <th>ACTION</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php 
                                    $no = 1;
                                    @endphp
                                    <!--Perulangan u/ menampilkan data user-->
                                    @foreach($data_user as $row)
                                    <tr>
                                        <td>{{$no++}}</td>
                                        <td>{{$row->name}}</td>
                                        <td>{{$row->email}}</td>
                                        <td>{{$row->role}}</td>
                                        <td>
                                        <!--link atau button untuk menuju form edit-->
                                        <a href="/user/edit/{{$row->id}}" class="btn btn-xs btn-warning">
                                            <i class="fa fa-edit">Edit</i>
                                        </a>
                                         <!--link atau button untuk menuju proses destroy-->
                                         <a href="#modalHapus{{$row->id}}" data-toggle="modal" class="btn btn-xs btn-danger">
                                            <i class="fa fa-trash">Hapus</i>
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
<!--Mmebuat modal untuk hapus-->
@foreach($data_user as $d)
<div class="modal fade" id="modalHapus{{$d->id}}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hapus{{$title}}</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form method="GET" action="/user/destroy/{{$d->id}}">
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