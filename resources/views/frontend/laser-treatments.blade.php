@extends('layouts.app')

@section('content')

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('assets/images/treatment-hero.webp') }}); --hero-bg-mobile:url({{ asset('assets/images/treatment-hero.webp') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Advanced Laser Dentistry in Nepal' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'Painless, highly precise, and minimally invasive laser care for gums, whitening, TMJ relief, and soft-tissue procedures.' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
        <a href="{{ site_url('smile-gallery') }}" class="btn btn-secondary btn-secondary--ghost">View Smile Results</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">Our Treatments</span>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Laser Dentistry' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO SPLIT ROW -->
  <section class="features features--left section-tight-top">
    <div class="intro-split-row">
      <div class="intro-photo-col">
        <img src="{{ asset('uploads/page/laser-tmj-treatment.jpg') }}" alt="Laser Dentistry at Studio Dentale">
        <div class="intro-floating-badge">
          <p class="intro-floating-badge-title">Minimally Invasive</p>
          <p class="intro-floating-badge-subtitle">Painless Laser Care</p>
        </div>
      </div>
      <div class="intro-text-col">
        <p class="intro-eyebrow">Laser Dentistry</p>
        <h2 class="intro-heading-36">High-Precision Dental Care with Minimal Discomfort</h2>
        <p class="intro-copy">Laser dentistry has transformed modern dental care by offering faster, virtually painless alternatives to traditional scalpels and drills. Using targeted light energy, dental lasers treat hard and soft oral tissues with microscopic accuracy, sealing blood vessels and nerve endings instantly.</p>
        <p class="intro-copy">At Studio Dentale, our advanced laser systems are utilized across cosmetic whitening, periodontal disease treatment, TMJ pain therapy, gum sculpting, and soft-tissue procedures to ensure quick recovery and maximum patient comfort.</p>
      </div>
    </div>
  </section>
  <!-- SERVICES -->
  <section class="features features--left features--white">
    <div class="container-inner">
      <h2 class="heading-tight-32">Our Laser Dental Treatments</h2>
      <div class="service-grid">
        <div class="service-card">
          <h3>Laser-Assisted Teeth Whitening</h3>
          <p>Laser-activated bleaching that lifts deep enamel stains in a single visit with minimal sensitivity and dramatic results up to 8 shades whiter.</p>
          <a href="{{ site_url('laser-assisted-teeth-whitening') }}" class="btn btn-secondary">Know More</a>
        </div>
        <div class="service-card">
          <h3>Laser-Assisted Gum Treatment</h3>
          <p>Treat gum problems with precise laser technology designed to reduce bacteria, inflammation and infection while supporting healthier gums.</p>
          <a href="{{ site_url('laser-assisted-gum-treatment') }}" class="btn btn-secondary">Know More</a>
        </div>
        <div class="service-card">
          <h3>Laser Gum Surgery</h3>
          <p>Targeted laser decontamination of deep periodontal pockets, eliminating harmful bacteria without damaging healthy surrounding gums.</p>
          <a href="{{ site_url('laser-assisted-gum-surgeries') }}" class="btn btn-secondary">Know More</a>
        </div>
        <div class="service-card">
          <h3>Laser-Assisted TMJ Treatment</h3>
          <p>Non-invasive laser therapy providing fast relief for jaw joint pain and stiffness.</p>
          <a href="{{ site_url('laser-assisted-tmj-treatment') }}" class="btn btn-secondary">Know More</a>
        </div>
      </div>
    </div>
  </section>
  <!-- WHY CHOOSE -->
  <section class="features features--white">
    <h2>Benefits of Laser Dentistry</h2>
    <p class="section-lead-720-top">Experience gentle, advanced dental care with faster recovery times and maximum comfort.</p>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Virtually Painless</h3>
        <p>Minimizes the need for traditional drills and injections during soft-tissue procedures.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Bloodless &amp; No Sutures</h3>
        <p>Laser light cauterizes blood vessels immediately, preventing bleeding and eliminating stitches.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M13 2L4 14h6l-1 8 9-12h-6l1-8z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Faster Recovery</h3>
        <p>Causes minimal tissue trauma, promoting rapid natural healing and reduced post-op swelling.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 21s-7-4.5-9.5-9A5.5 5.5 0 0 1 12 6a5.5 5.5 0 0 1 9.5 6c-2.5 4.5-9.5 9-9.5 9z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Sterilizes Treatment Area</h3>
        <p>High-intensity light kills bacteria on contact, drastically lowering infection risks.</p>
      </div>
    </div>
  </section>

  <!-- ENQUIRY FORM -->
  <section class="contact" id="contact">
    <div class="contact-grid">
      <div class="contact-info">
        <div>
          <h2 class="heading-md">Experience Painless Laser Dentistry</h2>
          <p class="lead">Book a consultation with our laser dental specialists at Studio Dentale.</p>
        </div>
        <div class="contact-detail">
          <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M12 7v5l3.5 2" stroke="currentColor" stroke-width="1.4"/></svg>
          <div><h3>Hours</h3><p>10:00 AM until 7:00 PM</p></div>
        </div>
        @include('frontend.partials.clinic-locations')
      </div>
      @include('frontend.partials.enquiry-form', ['idPrefix' => 'laser-treatments', 'dark' => true])
    </div>
  </section>

@endsection
