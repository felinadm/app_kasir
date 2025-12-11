@extends('layout.layout')
@section('content')
<div class="content-body">
    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <div class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active"><a href="/user">{{$title}}</a></li>
                <li class="breadcrumb-item active"><a href="#">{{$sub_title}}</a></li>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">{{$sub_title}} {{$title}}</h4>
                        <hr>
                        <div class="form-validation">
                            <form action="/user/update/{{$dt_user->id}}" class="form-validate" method="post">
                                @csrf
                                <div class="modal-body">
                                    <div class="form-group row">
                                        <label for="val-suggestions" class="col-lg-2 co-fom-label">Nama <span class="text-danger">*</span></label>
                                    <div class="col-lg-4">
                                        <input type="text" class="form-control" name="name" value="{{$dt_user->name}}" required>
                                    </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="val-suggestions" class="col-lg-2 col-form-label">Username <span class="text-danger">*</span></label>
                                        <div class="col-lg-4">
                                            <input type="text" class="form-control" name="email" value="{{$dt_user->email}}" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="val-suggestions" class="col-lg-2 col-form-label">Password <span class="text-danger">*</span></label>
                                        <div class="col-lg-4">
                                            <input type="password" class="form-control" name="password"><span class="text-danger">Kosongkan saja jika tidak update password</span>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="val-suggestions" class="col-lg-2 col-form-label">Role <span class="text-danger">*</span></label>
                                        <div class="col-lg-4">
                                            <select name="role" class="form-control form-control-sm">
                                            <option value="Admin" {{ $dt_user->role == 'Admin' ? 'selected' : '' }}>Admin</option>
<option value="Kasir" {{ $dt_user->role == 'Kasir' ? 'selected' : '' }}>Kasir</option>

                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer col-md-6">
                                    <a href="/user" class="btn btn-sm btn-secondary"><i class="fa fa-undo"></i>Back</a>
                                    <button type="submit" class="btn btn-sm btn-primary"><i class="fa fa-save"></i>Save Changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection