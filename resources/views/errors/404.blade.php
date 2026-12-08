@extends('layouts.app')

@section('content')

  <!-- PAGE HERO -->
  <section class="page-hero page-hero--short" style="--hero-bg-desktop:url({{ asset('assets/images/about-hero.webp') }}); --hero-bg-mobile:url({{ asset('assets/images/about-hero.webp') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--xs">404 - Page Not Found</h1>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">Error 404</span>
      </nav>
    </div>
  </section>

  <!-- 404 CONTENT -->
  <section class="error-404-section">
    <div class="error-404-container">
      <div class="error-404-badge">404</div>
      <h2 class="error-404-title">Oops! We couldn't find that page</h2>
      <p class="error-404-desc">
        The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.
      </p>
      <div class="error-404-actions">
        <a href="{{ site_url('/') }}" class="btn btn-primary">
          Back to Home
          <svg width="15" height="16" viewBox="0 0 16 16" fill="none"><path d="M6.5 12.5L2 8l4.5-4.5M2 8h12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </a>
        <a href="{{ site_url('contact') }}" class="btn btn-secondary">
          Contact Us
        </a>
      </div>

      <div class="error-404-links">
        <span>Popular destinations:</span>
        <div class="error-404-link-group">
          <a href="{{ site_url('about-us') }}">About Us</a>
          <a href="{{ site_url('what-patients-say') }}">What Patients Say</a>
          <a href="{{ site_url('dr-nikita-agarwal') }}">Meet Dr. Nikita</a>
          <a href="{{ site_url('smile-gallery') }}">Smile Gallery</a>
          <a href="{{ site_url('blog') }}">Dental Blog</a>
        </div>
      </div>
    </div>
  </section>

@endsection
