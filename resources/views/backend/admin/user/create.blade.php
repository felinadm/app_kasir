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
                            <form action="/user/store" class="form validate" method="post">
                                @csrf
                                <div class="modal-body">
                                    <div class="form-group row">
                                        <label for="val-suggestions" class="col-lg-2 co-fom-label">Nama <span class="text-danger">*</span></label>
                                    <div class="col-lg-4">
                                        <input type="text" class="form-control" name="name" required>
                                    </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="val-suggestions" class="col-lg-2 col-form-label">Username <span class="text-danger">*</span></label>
                                        <div class="col-lg-4">
                                            <input type="text" class="form-control" name="email" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="val-suggestions" class="col-lg-2 col-form-label">Password <span class="text-danger">*</span></label>
                                        <div class="col-lg-4">
                                            <input type="text" class="form-control" name="password" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="val-suggestions" class="col-lg-2 col-form-label">Role <span class="text-danger">*</span></label>
                                        <div class="col-lg-4">
                                            <select name="role" class="form-control form-control-sm">
                                                <option value="">Pilih Role</option>
                                                <option value="Admin">Admin</option>
                                                <option value="Kasir">Kasir</option>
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