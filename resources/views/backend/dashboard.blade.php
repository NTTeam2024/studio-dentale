@extends('layouts.backend')
@section('title', $title)
@section('content')
    <div class="row">
        <div class="col-xl-3 col-md-12 col-12 mb-5">
            <a href="{{ url('/admin/users') }}">
                <div class="card h-100 card-lift">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semi-bold ">Total User</span>
                            <span><i data-feather="users" class="text-gray-400"></i></span>
                        </div>
                        <div class="mt-4 mb-2 ">
                            <h3 class="fw-bold mb-0">{{str_pad($allusers, 2, '0', STR_PAD_LEFT)}}</h3>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-md-12 col-12 mb-5">
            <a href="{{ url('/admin/pages') }}">
                <div class="card h-100 card-lift">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semi-bold ">Total Pages</span>
                            <span><i data-feather="file" class="text-gray-400"></i></span>
                        </div>
                        <div class="mt-4 mb-2 ">
                            <h3 class="fw-bold mb-0">{{str_pad($allpages, 2, '0', STR_PAD_LEFT)}}</h3>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-md-12 col-12 mb-5">
            <a href="{{ url('/admin/categories') }}">
                <div class="card h-100 card-lift">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semi-bold ">Total Category</span>
                            <span><i data-feather="file-text" class="text-gray-400"></i></span>
                        </div>
                        <div class="mt-4 mb-2 ">
                            <h3 class="fw-bold mb-0">{{str_pad($allcategory, 2, '0', STR_PAD_LEFT)}}</h3>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-md-12 col-12 mb-5">
            <a href="{{ url('/admin/blogs') }}">
                <div class="card h-100 card-lift">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semi-bold ">Total Blogs</span>
                            <span><i data-feather="file-text" class="text-gray-400"></i></span>
                        </div>
                        <div class="mt-4 mb-2 ">
                            <h3 class="fw-bold mb-0">{{str_pad($allblog, 2, '0', STR_PAD_LEFT)}}</h3>
                        </div>
                    </div>
                </div>
            </a>
        </div>
   </div>
@endsection
