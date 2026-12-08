@extends('layouts.app')

@section('content')

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('assets/images/about-hero.webp') }}); --hero-bg-mobile:url({{ asset('assets/images/about-hero.webp') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title">{{ $post->post_heading ?? 'Contact Us' }}</h1>
      <!-- <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'Modern technology, experienced specialists, and personalised treatment plans.' }}</p> -->
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Contact Us' }}</span>
      </nav>
    </div>
  </section>





  <!-- VISIT US (2 locations) + ENQUIRY FORM -->
  <section class="contact" id="contact">
    <div class="contact-grid">
      <div class="contact-info">
        <div>
          <h2>Visit Us</h2>
          <p class="lead">Conveniently located in the city center with ample parking.</p>
        </div>
        <div class="contact-detail">
          <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M12 7v5l3.5 2" stroke="currentColor" stroke-width="1.4"/></svg>
          <div>
            <h3>Hours</h3>
            <p>10:00 AM until 7:00 PM</p>
          </div>
        </div>

        @include('frontend.partials.clinic-locations')
      </div>

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'about', 'dark' => true])
    </div>
  </section>

@endsection