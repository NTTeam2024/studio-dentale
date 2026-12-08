@extends('layouts.app')

@section('content')

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('assets/images/treatment-hero.webp') }}); --hero-bg-mobile:url({{ asset('assets/images/treatment-hero.webp') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Prompt Care When You Need It Most' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'Dental emergencies can happen unexpectedly, and when they do, timely care can make an important difference.' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Contact Us for Emergency Care</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Emergency Care' }}</span>
      </nav>
    </div>
  </section>

  <!-- WHEN TO SEEK EMERGENCY CARE -->
  <section class="features features--white">
    <h2>When Should You Seek Emergency Dental Care?</h2>
    <p class="section-lead-720-top">Some dental concerns require prompt attention to relieve pain, manage infection or prevent further damage.</p>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 21s-4-3-4-9c0-3 1-5 4-5s4 2 4 5c0 6-4 9-4 9z" stroke="currentColor" stroke-width="1.4"/><path d="M9 4c1-1.5 2-2 3-2s2 .5 3 2" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Severe Toothache</h3>
        <p>Persistent or intense tooth pain that does not improve and may interfere with eating, sleeping or daily activities.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M12 8v5M12 16h.01" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg></div>
        <h3>Swelling or Infection</h3>
        <p>Swelling around the gums, face or jaw may require urgent dental assessment.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 21s-4-3-4-9c0-3 1-5 4-5s4 2 4 5c0 6-4 9-4 9z" stroke="currentColor" stroke-width="1.4"/><path d="M9 11l2 1-1.5 2" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Broken or Chipped Tooth</h3>
        <p>A damaged tooth should be assessed as soon as possible to prevent further damage and determine the appropriate treatment.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M9 15s-3-2-3-7c0-2.5 1-4 3-4s3 1.5 3 4c0 5-3 7-3 7z" stroke="currentColor" stroke-width="1.4"/><path d="M9 15v5m-2-3l2 2 2-2" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Knocked-Out Tooth</h3>
        <p>If a permanent tooth has been knocked out, seek dental care as soon as possible.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M12 8v8M8 12h8" stroke="currentColor" stroke-width="1.6"/></svg></div>
        <h3>Dental Injury or Trauma</h3>
        <p>Injuries affecting the teeth, gums, lips or jaw should be professionally assessed.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M4 8l4 4 4-6 4 6 4-4-2 10H6L4 8z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Lost Filling, Crown or Restoration</h3>
        <p>A lost or damaged restoration can cause discomfort or leave the tooth exposed and may require prompt attention.</p>
      </div>
    </div>
  </section>

  <!-- WHAT TO DO -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Emergency Guidance</p>
    <h2>What to Do in a Dental Emergency</h2>
    <div class="journey-grid journey-grid--3">
      <div class="journey-step">
        <div class="num">01</div>
        <h3>Stay Calm and Contact Us</h3>
        <p>Call Studio Dentale and explain your symptoms so our team can guide you on the next steps.</p>
      </div>
      <div class="journey-step">
        <div class="num">02</div>
        <h3>Avoid Delaying Care</h3>
        <p>Prompt assessment can help identify the cause of the problem and prevent the condition from worsening.</p>
      </div>
      <div class="journey-step">
        <div class="num">03</div>
        <h3>Protect the Affected Area</h3>
        <p>Avoid chewing on the affected side and follow any instructions provided by the dental team before your visit.</p>
      </div>
    </div>
  </section>

  <!-- FINAL CTA -->
  <section class="cta-banner">
    <h2>Need Urgent Dental Care?</h2>
    <p>Contact Studio Dentale Today</p>
    <div class="hero-btn-row" style="justify-content:center">
      <a href="#contact" class="btn btn-primary">Contact us today!</a>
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
          <div><h3>Hours</h3><p>10:00 AM until 7:00 PM</p></div>
        </div>
        @include('frontend.partials.clinic-locations')
      </div>

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'ec', 'dark' => true])
    </div>
  </section>

@endsection