@extends('layouts.backend')
@section('title', $title)
@section('content')
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <strong>Please fix the following issues:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
<form method="POST" action="{{ isset($user) ? route('admin.updateuser', $user->id) : route('admin.storeuser') }}" class="form_auth">
    @csrf
    <div class="card  h-100">
        <div class="card-header">
            <h4 class="mb-0">General Information</h4>
        </div>
        <div class="card-body row">
            <div class="col-sm-12 col-lg-12 col-md-12">
                <div class="row clearfix">
                    <div class="col-sm-12 col-lg-4 col-md-6">
                        <div class="form-group mb-4">
                            <label for="full_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="full_name" class="form-control" id="full_name" value="{{ old('full_name', $user->name ?? '') }}" required>
                        </div>
                    </div>
                    <div class="col-sm-12 col-lg-4 col-md-6">
                        <div class="form-group mb-4">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="text" name="email" class="form-control" id="email" value="{{ old('email', $user->email ?? '') }}" required>
                        </div>
                    </div>
                    <div class="col-sm-12 col-lg-4 col-md-6">
                        <div class="form-group mb-4">
                            <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                            <input type="text" name="username" class="form-control" id="username" value="{{ old('username', $user->username ?? '') }}" required> 
                        </div>
                    </div>
                    <div class="col-sm-12 col-lg-4 col-md-6">
                        <div class="form-group position-relative mb-4">
                            <label for="password" class="form-label">Password @if(isset($user))<small class="text-muted">(leave blank to keep current)</small>@else<span class="text-danger">*</span>@endif</label>
                            <div class="input-icon">
                                <input type="password" id="password" name="password" class="form-control" placeholder="Min. 6 characters" @if (!isset($user)) required @endif>
                                <i class="toggle-password uil uil-eye position-absolute" role="button"></i>
                                <span class="regenreate-icon"><i class="uil uil-sync input-sync toggle-regenrate position-absolute" role="button"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-lg-4 col-md-6">
                        <div class="form-group position-relative mb-4">
                            <label for="confirmpassword" class="form-label">Confirm Password @if(!isset($user))<span class="text-danger">*</span>@endif</label>
                            <div class="input-icon">
                                <input type="password" class="form-control" id="confirmpassword" name="confirmpassword" placeholder="Re-enter password" @if (!isset($user)) required @endif> 
                                <i class="uil uil-eye toggle-password position-absolute" role="button"></i> 
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="page-form-footer">
        <a href="{{ route('admin.users') }}" class="btn btn-outline-danger waves-effect w-md fw-bold"> Cancel </a>
        <button type="submit" class="btn btn-primary waves-effect  w-md fw-bold px-5">Save</button>
    </div>
</form>
@endsection