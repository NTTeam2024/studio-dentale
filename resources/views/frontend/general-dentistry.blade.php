@extends('layouts.app')

@section('content')

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('assets/images/general-banner-new.webp') }}); --hero-bg-mobile:url({{ asset('assets/images/general-banner-new.webp') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'General Dentistry in Kathmandu' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'Comprehensive dental care to repair, restore, and maintain your oral health.' }}</p>
      <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'General Dentistry' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO -->
  <section class="features features-light">
    <div class="intro-card">
      <h2>Restoring Function, Comfort and Confidence</h2>
      <p class="intro-tagline">From a single tooth to a full smile, we rebuild what's needed.</p>
      <p class="intro-copy">At Studio Dentale, general dentistry covers everything from saving a damaged tooth to replacing one that's missing. Using advanced techniques and technology, our team designs treatment plans to restore your bite, comfort, and confidence.</p>
      <p class="intro-copy">Whether you need a root canal, a crown, or treatment for gum disease, our goal is a comfortable, long-lasting result built around your specific case.</p>
    </div>
  </section>

  <!-- SERVICES -->
  <section class="features features--left features--white">
    <div class="container-inner">
      <h2 class="heading-tight-32">General Dentistry Services</h2>
      <div class="service-grid">
        <div class="service-card">
          <h3>Dental Crowns</h3>
          <p>Custom-made covers that restore the shape, strength and function of a damaged tooth.</p>
          <a href="{{ site_url('dental-crowns') }}" class="btn btn-secondary">Know More</a>
        </div>
        <div class="service-card">
          <h3>Dental Bridges</h3>
          <p>A fixed solution to replace missing teeth using support from adjacent natural teeth.</p>
          <a href="{{ site_url('bridges') }}" class="btn btn-secondary">Know More</a>
        </div>
        <div class="service-card">
          <h3>Tooth-Colored Fillings</h3>
          <p>Natural-looking composite restorations designed to repair cavities seamlessly.</p>
          <a href="{{ site_url('tooth-colored-fillings') }}" class="btn btn-secondary">Know More</a>
        </div>
        <div class="service-card">
          <h3>Root Canal Treatment</h3>
          <p>Painless, predictable relief from tooth pain — often completed in a single sitting.</p>
          <a href="{{ site_url('root-canal-treatment') }}" class="btn btn-secondary">Know More</a>
        </div>
        <div class="service-card">
          <h3>Dentures</h3>
          <p>Comfortable, removable prosthetics that restore your smile and chewing function.</p>
          <a href="{{ site_url('dentures') }}" class="btn btn-secondary">Know More</a>
        </div>
        <div class="service-card">
          <h3>Gum Disease Treatment</h3>
          <p>From gentle cleaning to advanced procedures, treating gum health at every stage.</p>
          <a href="{{ site_url('gum-disease') }}" class="btn btn-secondary">Know More</a>
        </div>
        <div class="service-card">
          <h3>Tooth Extraction &amp; Oral Surgery</h3>
          <p>Expert, gentle tooth removal and oral surgical procedures when needed.</p>
          <a href="{{ site_url('extraction') }}" class="btn btn-secondary">Know More</a>
        </div>
      </div>
    </div>
  </section>

  <!-- READY TO MEET / ENQUIRY -->
  <section class="contact" id="contact">
    <div class="contact-grid">
      <div class="contact-info">
        <div>
          <h2 class="heading-md">Ready to Meet Our Experts?</h2>
          <p class="lead">Book a consultation with our team and discover personalized dental care tailored to your needs.</p>
        </div>
        <div class="contact-detail">
          <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M12 7v5l3.5 2" stroke="currentColor" stroke-width="1.4"/></svg>
          <div><h3>Hours</h3><p>10:00 AM until 7:00 PM</p></div>
        </div>
        @include('frontend.partials.clinic-locations')
      </div>
      @include('frontend.partials.enquiry-form', ['idPrefix' => 'general-dentistry', 'dark' => true])
    </div>
  </section>

@endsection
