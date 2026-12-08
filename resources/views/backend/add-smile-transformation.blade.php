@extends('layouts.backend')
@section('title', $title)
@section('content')
@if (session('error'))
    <div style="color: red;">
        <p>{{ session('error') }}</p>
    </div>
@endif
<form method="POST" action="{{ isset($smiletransformation) ? route('admin.updatesmiletransformations', rtrim(base64_encode($smiletransformation->id), '=')) : route('admin.storesmiletransformations') }}" class="form_auth" enctype="multipart/form-data">
    @csrf
    <div class="card h-100">
        <div class="card-body row">
            <div class="col-sm-12 col-lg-9 col-md-12">
                <div class="row clearfix">
                    <div class="col-sm-12 col-lg-6 col-md-6">
                        <div class="form-group mb-4">
                            <label for="before_image" class="form-label">Before Image</label>
                            <input type="file" name="before_image" class="form-control" id="before_image" accept=".jpeg,.jpg,.png,.webp">
                            @if (isset($smiletransformation) && $smiletransformation->before_image)
                                <div class="mt-2">
                                    <img src="{{ asset($smiletransformation->before_image) }}" alt="Before image" class="img-fluid" style="max-width: 200px; height: auto;">
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-12 col-lg-6 col-md-6">
                        <div class="form-group mb-4">
                            <label for="after_image" class="form-label">After Image</label>
                            <input type="file" name="after_image" class="form-control" id="after_image" accept=".jpeg,.jpg,.png,.webp">
                            @if (isset($smiletransformation) && $smiletransformation->after_image)
                                <div class="mt-2">
                                    <img src="{{ asset($smiletransformation->after_image) }}" alt="After image" class="img-fluid" style="max-width: 200px; height: auto;">
                                </div>
                            @endif
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-3 col-md-12 mt-3 mt-lg-0">
                <div class="form-group form-selectpicker mb-4">
                    <label for="post_id" class="form-label">Assign Treatment Page (Optional)</label>
                    <select class="form-control selectpicker show-tick" name="post_id" id="post_id" data-actions-box="true" data-width="100%">
                        <option value="">-- No Treatment Page Link --</option>
                        @foreach($allpages as $page)
                            <option value="{{ $page->id }}" {{ (old('post_id', $smiletransformation->post_id ?? '') == $page->id) ? 'selected' : '' }}>
                                {{ $page->post_title }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted d-block mt-1">Select a treatment page to feature this transformation on that specific page.</small>
                </div>
                <div class="form-group mb-4">
                    <label for="category_name" class="form-label">Smile Gallery Category Name (Optional)</label>
                    <input type="text" name="category_name" class="form-control" id="category_name" placeholder="e.g. Full Mouth Rehab / Composite Bonding" value="{{ old('category_name', $smiletransformation->category_name ?? '') }}">
                    <small class="text-muted d-block mt-1">Enter a custom category name for the main Smile Gallery page. You can fill both fields or either field!</small>
                </div>
                <div class="form-group mb-4">
                    <label for="priority" class="form-label">Priority (display order)</label>
                    <input type="number" name="priority" class="form-control" id="priority" value="{{ old('priority', $smiletransformation->priority ?? 0) }}">
                </div>
            </div>
        </div>
        @if (session('success'))
            <div style="color: green;">
                <p>{{ session('success') }}</p>
            </div>
        @endif
    </div>
    <div class="page-form-footer">
        <a href="{{ route('admin.smiletransformations') }}" class="btn btn-outline-danger waves-effect w-md fw-bold"> Cancel </a>
        <button type="submit" class="btn btn-primary waves-effect w-md fw-bold px-5">Save</button>
    </div>
</form>
@endsection
