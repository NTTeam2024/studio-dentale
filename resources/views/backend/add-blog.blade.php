@extends('layouts.backend')
@section('title', $title)
@section('content')
@if (session('error'))
    <div style="color: red;">
        <p>{{ session('error') }}</p>
    </div>
@endif
<form method="POST" enctype="multipart/form-data" action="{{ isset($post) ? route('admin.updateblogs', rtrim(base64_encode($post->id), '=')) : route('admin.storeblogs') }}" class="form_auth">
    @csrf
    <div class="card  h-100">
        <div class="card-body row">
            <div class="col-sm-12 col-lg-9 col-md-12">
                <div class="row clearfix">
                    <div class="col-sm-12 col-lg-6 col-md-6">
                        <div class="form-group mb-4">
                            <label for="post_title" class="form-label">Page Title <span class="text-danger">*</span></label>
                            <input type="text" name="post_title" class="form-control" onblur="myFunction()" id="post_title" value="{{ old('post_title', $post->post_title ?? '') }}" required>
                        </div>
                    </div>
                    <div class="col-sm-12 col-lg-6 col-md-6">
                        <div class="form-group mb-4">
                            <label for="post_url" class="form-label">Page URL <span class="text-danger">*</span></label>
                            <input type="text" name="post_url" class="form-control" id="post_url" value="{{ old('post_url', $post->post_url ?? '') }}" required>
                            @if ($errors->has('post_url'))
                                <small class="text-danger">{{ $errors->first('post_url') }}</small>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-12 col-lg-12 col-md-6">
                        <div class="form-group mb-4">
                            <label for="overview" class="form-label">Overview <span class="text-danger">*</span></label>
                            <textarea name="overview" class="form-control h-100" id="overview" required>{{ old('overview', $post->overview ?? '') }}</textarea>
                            @if ($errors->has('overview'))
                                <small class="text-danger">{{ $errors->first('overview') }}</small>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-12 col-lg-12 col-md-6">
                        <div class="form-group mb-4">
                            <label for="post_content" class="form-label">Post Content <span class="text-danger">*</span></label>
                            <textarea name="post_content" class="form-control h-100 tinymce" id="post_content">{{ old('post_content', $post->details->post_content ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="card-header mb-5">
                    <h4 class="mb-0">SEO Information</h4>
                </div>
                <div class="row clearfix">
                    <div class="col-sm-12 col-lg-6 col-md-6">
                        <div class="form-group mb-4">
                            <label for="meta_title" class="form-label">Meta Title</label>
                            <input type="text" name="meta_title" class="form-control" id="meta_title" value="{{ old('meta_title', $post->details->meta_title ?? '') }}">
                        </div>
                    </div>
                    <div class="col-sm-12 col-lg-6 col-md-6">
                        <div class="form-group mb-4">
                            <label for="meta_keywords" class="form-label">Meta Keywords</label>
                            <input type="text" name="meta_keywords" class="form-control" id="meta_keywords" value="{{ old('meta_keywords', $post->details->meta_keywords ?? '') }}">
                        </div>
                    </div>
                    <div class="col-sm-12 col-lg-12 col-md-12">
                        <div class="form-group mb-4">
                            <label for="meta_description" class="form-label">Meta Descriptions</label>
                            <textarea name="meta_description" class="form-control h-100" id="meta_description">{{ old('meta_description', $post->details->meta_description ?? '') }}</textarea>
                        </div>
                    </div>
                    <div class="col-sm-12 col-lg-12 col-md-12">
                        <div class="form-group mb-4">
                            <label for="custom_schema" class="form-label">Custom Schema / Structured Data (JSON-LD)</label>
                            <textarea name="custom_schema" class="form-control font-monospace" id="custom_schema" rows="6" placeholder="Paste custom JSON-LD schema (e.g. &lt;script type=&quot;application/ld+json&quot;&gt;...&lt;/script&gt;)">{{ old('custom_schema', $post->details->custom_schema ?? '') }}</textarea>
                            <small class="text-muted">Add custom schema for this blog post manually.</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-3 col-md-12 mt-3 mt-lg-0">
                <div class="form-group form-selectpicker mb-4">
                    <label for="category" class="form-label">Category</label>
                    <select class="form-control selectpicker show-tick" name="category" data-actions-box="true" data-width="100%">
                        <option value="">Select Category</option>
                        @foreach($allcategory as $alldata)
                            <option value="{{ $alldata->id }}" {{ isset($post) && $post->category == $alldata->id ? 'selected' : '' }}>
                                {{ $alldata->category_title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group mb-4">
                    <label for="feature_image" class="form-label">Feature Image @if(!isset($post) || !$post->feature_image)<span class="text-danger">*</span>@endif</label>
                    <input type="file" name="feature_image" class="form-control" id="feature_image" accept=".jpeg,.jpg,.png,.webp,.svg" {{ isset($post) && $post->feature_image ? '' : 'required' }}>
                    @if (isset($post) && $post->feature_image)
                        <div class="mt-2">
                            <img src="{{ asset($post->feature_image) }}" alt="Category Image" class="img-fluid" style="max-width: 100%; height: auto;">
                        </div>
                    @endif
                    @if ($errors->has('feature_image'))
                        <small class="text-danger">{{ $errors->first('feature_image') }}</small>
                    @endif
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
        <a href="{{ route('admin.blogs') }}" class="btn btn-outline-danger waves-effect w-md fw-bold"> Cancel </a>
        <button type="submit" class="btn btn-primary waves-effect  w-md fw-bold px-5">Save</button>
    </div>
</form>

@endsection
