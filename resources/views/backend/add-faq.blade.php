@extends('layouts.backend')
@section('title', $title)
@section('content')
@if (session('error'))
    <div style="color: red;">
        <p>{{ session('error') }}</p>
    </div>
@endif
<form method="POST" action="{{ isset($faq) ? route('admin.updatefaqs', rtrim(base64_encode($faq->id), '=')) : route('admin.storefaqs') }}" class="form_auth">
    @csrf
    <div class="card h-100">
        <div class="card-body row">
            <div class="col-sm-12 col-lg-9 col-md-12">
                <div class="row clearfix">
                    <div class="col-sm-12 col-lg-12 col-md-12">
                        <div class="form-group mb-4">
                            <label for="question" class="form-label">Question <span class="text-danger">*</span></label>
                            <input type="text" name="question" class="form-control" id="question" value="{{ old('question', $faq->question ?? '') }}" required>
                            @if ($errors->has('question'))
                                <small class="text-danger">{{ $errors->first('question') }}</small>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-12 col-lg-12 col-md-12">
                        <div class="form-group mb-4">
                            <label for="answer" class="form-label">Answer <span class="text-danger">*</span></label>
                            <textarea name="answer" class="form-control h-100" id="answer" rows="6" required>{{ old('answer', $faq->answer ?? '') }}</textarea>
                            @if ($errors->has('answer'))
                                <small class="text-danger">{{ $errors->first('answer') }}</small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-3 col-md-12 mt-3 mt-lg-0">
                <div class="form-group form-selectpicker mb-4">
                    <label for="post_id" class="form-label">Page <span class="text-danger">*</span></label>
                    <select class="form-control selectpicker show-tick" name="post_id" data-actions-box="true" data-width="100%" required>
                        <option value="">Select Page</option>
                        @foreach($allpages as $page)
                            <option value="{{ $page->id }}" {{ (old('post_id', $faq->post_id ?? '') == $page->id) ? 'selected' : '' }}>
                                {{ $page->post_title }}
                            </option>
                        @endforeach
                    </select>
                    @if ($errors->has('post_id'))
                        <small class="text-danger">{{ $errors->first('post_id') }}</small>
                    @endif
                </div>
                <div class="form-group mb-4">
                    <label for="priority" class="form-label">Priority (display order)</label>
                    <input type="number" name="priority" class="form-control" id="priority" value="{{ old('priority', $faq->priority ?? 0) }}">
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
        <a href="{{ route('admin.faqs') }}" class="btn btn-outline-danger waves-effect w-md fw-bold"> Cancel </a>
        <button type="submit" class="btn btn-primary waves-effect w-md fw-bold px-5">Save</button>
    </div>
</form>
@endsection
