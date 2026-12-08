@extends('layouts.app')

@section('content')

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('assets/images/blogs-hero.webp') }}); --hero-bg-mobile:url({{ asset('assets/images/blogs-hero.webp') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">Your Guide to Better Oral Health</h1>
      <p class="page-hero-subtitle">Explore expert-backed articles on dental care, treatments, and smile wellness.</p>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">Blogs</span>
      </nav>
    </div>
  </section>

  <section class="blog-section" data-blog-listing data-blog-endpoint="{{ route('blog.data') }}">
    <h2 class="heading-md text-center mb-32">Featured Blogs</h2>

    <div class="blog-filters">
      <button type="button" data-blog-filter="all" class="{{ $activeCategory === 'all' ? 'is-active' : '' }}">All</button>
      @foreach ($categories as $cat)
        <button type="button" data-blog-filter="{{ $cat->category_url }}" class="{{ $activeCategory === $cat->category_url ? 'is-active' : '' }}">{{ $cat->category_title }}</button>
      @endforeach
    </div>

    <div data-blog-results>
      @include('frontend.partials.blog-grid')
    </div>
  </section>

  <section class="features features-light">
    <div class="social-follow social-follow--borderless">
      <h2>Experience Modern Dentistry at Studio Dentale</h2>
      <p>Book your consultation and discover a dental experience built around comfort, technology, and personalized care.</p>
      <a href="{{ site_url('/') }}#contact" class="btn btn-primary">Book a Consultation
        <svg width="15" height="16" viewBox="0 0 15 16" fill="none"><path d="M4 2v2M11 2v2M2 6h11M2 4h11v9H2V4z" stroke="currentColor" stroke-width="1.3"/></svg>
      </a>
    </div>
  </section>

@endsection
