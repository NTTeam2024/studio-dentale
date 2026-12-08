@extends('layouts.backend')
@section('title', $title)
@section('content')

@php
    $isEdit = isset($testimonial);
    $actionUrl = $isEdit ? route('admin.updatetestimonials', rtrim(base64_encode($testimonial->id), '=')) : route('admin.storetestimonials');
@endphp

<div class="row">
    <div class="col-lg-12 col-md-12 col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">{{ $title }}</h4>
                <a href="{{ route('admin.testimonials') }}" class="btn btn-outline-secondary btn-sm">Back to All Testimonials</a>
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

                <form action="{{ $actionUrl }}" method="POST">
                    @csrf
                    <div class="row">
                        <!-- Testimonial Type -->
                        <div class="col-md-6 mb-3">
                            <label for="type" class="form-label">Testimonial Type <span class="text-danger">*</span></label>
                            <select name="type" id="testimonial_type" class="form-select" required onchange="toggleFields()">
                                <option value="text" {{ old('type', $testimonial->type ?? 'text') == 'text' ? 'selected' : '' }}>Text Review</option>
                                <option value="video" {{ old('type', $testimonial->type ?? '') == 'video' ? 'selected' : '' }}>Video Story (YouTube / Shorts)</option>
                            </select>
                        </div>

                        <!-- Patient Name -->
                        <div class="col-md-6 mb-3">
                            <label for="patient_name" class="form-label">Patient Name <span class="text-danger">*</span></label>
                            <input type="text" name="patient_name" id="patient_name" class="form-control" placeholder="e.g. Crystal McWilliams" value="{{ old('patient_name', $testimonial->patient_name ?? '') }}" required>
                        </div>

                        <!-- Treatment Name -->
                        <div class="col-md-6 mb-3">
                            <label for="treatment_name" class="form-label">Treatment Name</label>
                            <input type="text" name="treatment_name" id="treatment_name" class="form-control" placeholder="e.g. Complex Root Canal & Crown" value="{{ old('treatment_name', $testimonial->treatment_name ?? '') }}">
                        </div>

                        <!-- Patient Location / Tag -->
                        <div class="col-md-6 mb-3">
                            <label for="patient_location" class="form-label">Location / Subtitle</label>
                            <input type="text" name="patient_location" id="patient_location" class="form-control" placeholder="e.g. Tourist / Nepal / United Kingdom" value="{{ old('patient_location', $testimonial->patient_location ?? '') }}">
                        </div>

                        <!-- Star Rating -->
                        <div class="col-md-4 mb-3">
                            <label for="rating" class="form-label">Star Rating (1-5)</label>
                            <select name="rating" id="rating" class="form-select">
                                <option value="5" {{ old('rating', $testimonial->rating ?? 5) == 5 ? 'selected' : '' }}>5 Stars ★★★★★</option>
                                <option value="4" {{ old('rating', $testimonial->rating ?? 5) == 4 ? 'selected' : '' }}>4 Stars ★★★★☆</option>
                                <option value="3" {{ old('rating', $testimonial->rating ?? 5) == 3 ? 'selected' : '' }}>3 Stars ★★★☆☆</option>
                                <option value="2" {{ old('rating', $testimonial->rating ?? 5) == 2 ? 'selected' : '' }}>2 Stars ★★☆☆☆</option>
                                <option value="1" {{ old('rating', $testimonial->rating ?? 5) == 1 ? 'selected' : '' }}>1 Star ★☆☆☆☆</option>
                            </select>
                        </div>

                        <!-- Priority -->
                        <div class="col-md-4 mb-3">
                            <label for="priority" class="form-label">Priority Order</label>
                            <input type="number" name="priority" id="priority" class="form-control" placeholder="0" value="{{ old('priority', $testimonial->priority ?? 0) }}">
                        </div>

                        <!-- Related Treatment Post Link -->
                        <div class="col-md-4 mb-3">
                            <label for="post_id" class="form-label">Link to Treatment Page (Optional)</label>
                            <select name="post_id" id="post_id" class="form-select">
                                <option value="">General (Show Everywhere)</option>
                                @foreach($posts as $post)
                                    <option value="{{ $post->id }}" {{ old('post_id', $testimonial->post_id ?? '') == $post->id ? 'selected' : '' }}>{{ $post->post_title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Video URL Field (Shown when type == 'video') -->
                        <div class="col-md-12 mb-3" id="video_url_container" style="display: none;">
                            <label for="video_url" class="form-label">YouTube Shorts / Video URL <span class="text-danger">*</span></label>
                            <input type="url" name="video_url" id="video_url" class="form-control" placeholder="https://youtube.com/shorts/62HZ8WZhpD8" value="{{ old('video_url', $testimonial->video_url ?? '') }}">
                            <small class="text-muted">Paste full YouTube video or Shorts URL (e.g., https://youtube.com/shorts/62HZ8WZhpD8). YouTube ID will be automatically extracted.</small>
                        </div>

                        <!-- Text Review Content Field (Shown when type == 'text') -->
                        <div class="col-md-12 mb-3" id="text_content_container">
                            <label for="content" class="form-label">Review Content <span class="text-danger">*</span></label>
                            <textarea name="content" id="content" class="form-control" rows="5" placeholder="Enter patient review text...">{{ old('content', $testimonial->content ?? '') }}</textarea>
                        </div>
                    </div>

                    <div class="text-end mt-3">
                        <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Update Testimonial' : 'Save Testimonial' }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleFields() {
        var type = document.getElementById('testimonial_type').value;
        var videoContainer = document.getElementById('video_url_container');
        var textContainer = document.getElementById('text_content_container');

        if (type === 'video') {
            videoContainer.style.display = 'block';
            textContainer.style.display = 'block'; // Text optional for video caption
        } else {
            videoContainer.style.display = 'none';
            textContainer.style.display = 'block';
        }
    }

    document.addEventListener("DOMContentLoaded", function() {
        toggleFields();
    });
</script>
@endsection
