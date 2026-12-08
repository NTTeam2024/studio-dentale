@extends('layouts.backend')
@section('title', $title)
@section('content')

@php
    $isEdit = isset($practiceGallery);
    $actionUrl = $isEdit ? route('admin.updatepracticegallery', rtrim(base64_encode($practiceGallery->id), '=')) : route('admin.storepracticegallery');
@endphp

<div class="row">
    <div class="col-lg-12 col-md-12 col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">{{ $title }}</h4>
                <a href="{{ route('admin.practicegalleries') }}" class="btn btn-outline-secondary btn-sm">Back to Practice Gallery</a>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ $actionUrl }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <!-- Caption / Title -->
                        <div class="col-md-6 mb-3">
                            <label for="title" class="form-label">Caption / Photo Title</label>
                            <input type="text" name="title" id="title" class="form-control" placeholder="e.g. CBCT 3D Imaging" value="{{ old('title', $practiceGallery->title ?? '') }}">
                        </div>

                        <!-- Category -->
                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label">Clinic Zone / Category <span class="text-danger">*</span></label>
                            <input type="text" name="category" id="category" class="form-control" placeholder="e.g. Treatment Rooms / Imaging & Diagnostics / In-House Lab / Reception & Lounge" value="{{ old('category', $practiceGallery->category ?? 'treatment-rooms') }}" required list="category_suggestions">
                            <datalist id="category_suggestions">
                                <option value="treatment-rooms">Treatment Rooms</option>
                                <option value="imaging">Imaging & Diagnostics</option>
                                <option value="in-house-lab">In-House Lab</option>
                                <option value="reception-lounge">Reception & Lounge</option>
                            </datalist>
                        </div>

                        <!-- Image File Upload -->
                        <div class="col-md-8 mb-3">
                            <label for="image" class="form-label">Clinic Photo {{ $isEdit ? '' : '*' }}</label>
                            <input type="file" name="image" id="image" class="form-control" accept=".jpeg,.jpg,.png,.webp" {{ $isEdit ? '' : 'required' }}>
                            @if($isEdit && $practiceGallery->image)
                                <div class="mt-2">
                                    <img src="{{ asset($practiceGallery->image) }}" alt="Practice photo" class="img-fluid rounded" style="max-width: 220px; height: auto;">
                                </div>
                            @endif
                        </div>

                        <!-- Priority -->
                        <div class="col-md-4 mb-3">
                            <label for="priority" class="form-label">Priority Order</label>
                            <input type="number" name="priority" id="priority" class="form-control" placeholder="0" value="{{ old('priority', $practiceGallery->priority ?? 0) }}">
                        </div>
                    </div>

                    <div class="text-end mt-3">
                        <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Update Photo' : 'Save Photo' }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
