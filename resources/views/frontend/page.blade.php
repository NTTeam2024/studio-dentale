@extends('layouts.app')

@section('content')

  {{--
    Generic fallback template (template_url = 'page') for the ~58 WP pages
    with no bespoke local design (other treatments, other team bios,
    contact, brand-story, category landing pages, etc). Reuses the site's
    real .page-hero / .breadcrumb / .article-body classes from css/style.css
    so it reads as a native page rather than a bare unstyled CMS fallback.
  --}}

  <!-- PAGE HERO -->
  <section class="page-hero page-hero--short" style="background-image:url('{{ !empty($post->feature_image) ? asset($post->feature_image) : asset('assets/images/treatment-hero.webp') }}');">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--xs">{{ $post->post_heading ?? $post->post_title }}</h1>
      @if(!empty($post->post_subheading))
        <p class="page-hero-subtitle">{{ $post->post_subheading }}</p>
      @endif
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title }}</span>
      </nav>
    </div>
  </section>

  <!-- CONTENT -->
  <section class="features features--left">
    <div class="article-body">
      @if(!empty($post?->details?->post_content))
        {!! clean_wp_content($post->details->post_content) !!}
      @elseif(!empty($post->overview))
        <p>{{ $post->overview }}</p>
      @else
        <p>This page is still being prepared. Please check back soon, or get in touch and our team will be happy to help.</p>
      @endif
    </div>
  </section>

  <!-- ENQUIRY -->
  <section class="contact" id="contact">
    <div class="contact-grid">
      <div class="contact-info">
        <div>
          <h2 class="heading-md">Ready to Meet Our Experts?</h2>
          <p class="lead">Book a consultation with our team and discover personalized dental care tailored to your needs.</p>
        </div>
        <div class="contact-detail">
          <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M12 7v5l3.5 2" stroke="currentColor" stroke-width="1.4"/></svg>
          <div><h4>Hours</h4><p>10:00 AM until 7:00 PM</p></div>
        </div>
        @include('frontend.partials.clinic-locations')
      </div>

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'pg2'])
    </div>
  </section>

@endsection
