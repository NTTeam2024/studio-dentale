@extends('layouts.app')

@section('content')

  {{-- Dedicated template for the Preventive Treatments treatment-listing page, mirrors cosmetic-dentistry.blade.php's structure. Each category-listing page gets its own template file, matching this app's one-template-per-page pattern. --}}

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('assets/images/treatment-hero.webp') }}); --hero-bg-mobile:url({{ asset('assets/images/treatment-hero.webp') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Preventive & General Dental Care in Kathmandu' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'Routine care designed to keep your teeth and gums healthy, and catch problems before they start.' }}</p>
      <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Preventive Treatments' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO -->
  <section class="features features-light">
    <div class="intro-card">
      <h2>Care That Keeps Problems From Starting</h2>
      <p class="intro-tagline">The best dental treatment is the one you never need.</p>
      <p class="intro-copy">At Studio Dentale, preventive and general dentistry forms the foundation of every patient's care. Regular check-ups, professional cleaning, and protective treatments help catch issues early, when they're simplest and most affordable to treat.</p>
      <p class="intro-copy">From routine check-ups to sealants, fluoride treatment and natural-looking fillings, our preventive care is designed to protect your smile for the long term.</p>
    </div>
  </section>

  <!-- SERVICES -->
  <section class="features features--left features--white">
    <div class="container-inner">
      <h2 class="heading-tight-32">Preventive Treatments Services</h2>
      <div class="service-grid">
        <div class="service-card">
          <h3>Routine Dental Check-Ups</h3>
          <p>Regular examinations to catch problems early and keep your smile on track.</p>
          <a href="{{ site_url('routine-dental-check-ups') }}" class="btn btn-secondary">Know More</a>
        </div>
        <div class="service-card">
          <h3>Oral Prophylaxis (Scaling & Polishing) </h3>
          <p>Professional cleaning to remove plaque and tartar that brushing alone can't reach.</p>
          <a href="{{ site_url('oral-prophylaxis') }}" class="btn btn-secondary">Know More</a>
        </div>
        <div class="service-card">
          <h3>Preventive Fluoride Treatment</h3>
          <p>Strengthens enamel and helps prevent cavities before they start.</p>
          <a href="{{ site_url('preventive-fluoride-treatment') }}" class="btn btn-secondary">Know More</a>
        </div>
        <div class="service-card">
          <h3>Preventive Dental Sealants</h3>
          <p>A protective coating that shields the chewing surfaces of teeth from decay.</p>
          <a href="{{ site_url('preventive-dental-sealants') }}" class="btn btn-secondary">Know More</a>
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

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'pd', 'dark' => true, 'selectedService' => 'preventive'])
    </div>
  </section>

  <!-- FAQ -->
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Common questions about our preventive and general dental care.</p>
    <div class="faq-list">
      <div class="faq-item is-open">
        <button class="faq-question" type="button">How often should I visit the dentist?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Most patients benefit from a check-up and professional cleaning every 6 months, though your dentist may recommend a different schedule based on your oral health.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Are dental sealants only for children?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>No — while commonly recommended for children's molars, sealants can benefit adults with deep grooves prone to decay too.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Do white fillings look natural?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Yes — white fillings are tooth-coloured and designed to blend seamlessly with your natural teeth.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">What happens during a routine check-up?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Your dentist examines your teeth, gums, and any existing restorations, and may take X-rays to catch issues that aren't visible to the eye.</p></div>
      </div>
    </div>
  </section>

@endsection