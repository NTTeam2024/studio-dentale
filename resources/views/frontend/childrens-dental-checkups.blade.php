@extends('layouts.app')

@section('content')

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('assets/images/children-banner.webp') }}); --hero-bg-mobile:url({{ asset('assets/images/children-banner.webp') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Gentle & Fun Dental Check-ups for Children' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'Creating positive, stress-free dental experiences to protect your child\'s growing smile from an early age.' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('pediatric-dentistry') }}">Pediatric &amp; Specialized Care</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Children\'s Dental Check-ups' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO SPLIT ROW -->
  <section class="features features--left section-tight-top">
    <div class="intro-split-row">
      <div class="intro-photo-col">
        <img src="{{ asset('assets/images/inside2.webp') }}" alt="Children's Dental Check-ups at Studio Dentale">
        <div class="intro-floating-badge">
          <p class="intro-floating-badge-title">Child-Friendly Care</p>
          <p class="intro-floating-badge-subtitle">Stress-Free Visits</p>
        </div>
      </div>
      <div class="intro-text-col">
        <p class="intro-eyebrow">Pediatric &amp; Specialized Care</p>
        <h2 class="intro-heading-36">Building Healthy Oral Habits Early</h2>
        <p class="intro-copy">Routine dental visits for children are crucial for monitoring tooth eruption, jaw development, and proper brushing habits. Early check-ups help normalize dental care, ensuring children grow up confident and free of dental anxiety.</p>
        <p class="intro-copy">Our compassionate team uses gentle techniques, child-focused communication, and preventive protections like fluoride varnish and sealants to keep young smiles healthy and strong.</p>
      </div>
    </div>
  </section>

  <!-- PRICING -->
  <section class="features features--pricing features--white">
    <p class="journey-eyebrow text-center">Transparent Pricing</p>
    <h2>Pediatric Check-Up Fees</h2>
    <div class="pricing-list">
      <div class="pricing-row"><span class="name">Pediatric Consultation &amp; Dental Examination</span><span class="dots"></span><span class="price">NPR 1,000/-</span></div>
      <div class="pricing-row"><span class="name">Pediatric Teeth Cleaning &amp; Polishing</span><span class="dots"></span><span class="price">NPR 1,500/-</span></div>
      <div class="pricing-row"><span class="name">Topical Fluoride Application</span><span class="dots"></span><span class="price">NPR 1,200/-</span></div>
    </div>
  </section>

  <!-- WHY CHOOSE -->
  <section class="features features--white">
    <h2>Why Early Check-Ups Matter</h2>
    <p class="section-lead-720-top">Early preventive care protects primary teeth, holds space for permanent teeth, and prevents childhood dental emergencies.</p>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Zero Dental Anxiety</h3>
        <p>Warm, playful environment that helps children feel relaxed and excited about dental health.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Early Cavity Prevention</h3>
        <p>Catches early enamel demineralization before cavities turn into painful toothaches.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M13 2L4 14h6l-1 8 9-12h-6l1-8z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Jaw &amp; Bite Monitoring</h3>
        <p>Tracks jaw growth and tooth spacing to identify orthodontic needs at the ideal age.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 21s-7-4.5-9.5-9A5.5 5.5 0 0 1 12 6a5.5 5.5 0 0 1 9.5 6c-2.5 4.5-9.5 9-9.5 9z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Parent Oral Hygiene Guidance</h3>
        <p>Actionable advice for parents on diet, bottle habits, brushing, and flossing for kids.</p>
      </div>
    </div>
  </section>

  <!-- CLINICAL JOURNEY -->
  <section class="features">
    <p class="journey-eyebrow text-center">Step-by-Step</p>
    <h2 class="text-center">Your Child's Check-Up Experience</h2>
    <div class="journey-grid mt-40">
      <div class="journey-card">
        <div class="journey-card-step">Step 1</div>
        <h3>Friendly Welcome &amp; Orientation</h3>
        <p>A fun, warm introduction to our team and instruments so your child feels comfortable.</p>
      </div>
      <div class="journey-card">
        <div class="journey-card-step">Step 2</div>
        <h3>Gentle Examination</h3>
        <p>Checking every tooth, gum tissue, and bite alignment with a light touch.</p>
      </div>
      <div class="journey-card">
        <div class="journey-card-step">Step 3</div>
        <h3>Cleaning &amp; Fluoride Shield</h3>
        <p>Removing plaque buildup and applying sweet-flavored fluoride to fortify enamel.</p>
      </div>
      <div class="journey-card">
        <div class="journey-card-step">Step 4</div>
        <h3>Parent Briefing &amp; Reward</h3>
        <p>Sharing oral hygiene tips with parents while your child gets a special bravery award!</p>
      </div>
    </div>
  </section>

  <!-- TESTIMONIALS SLIDER -->
  @include('frontend.partials.testimonials-slider')

  <!-- ENQUIRY FORM -->
  <section class="contact" id="contact">
    <div class="contact-grid">
      <div class="contact-info">
        <div>
          <h2 class="heading-md">Schedule Your Child's Visit</h2>
          <p class="lead">Give your child the gift of a healthy, confident smile at Studio Dentale.</p>
        </div>
        <div class="contact-detail">
          <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M12 7v5l3.5 2" stroke="currentColor" stroke-width="1.4"/></svg>
          <div><h3>Hours</h3><p>10:00 AM until 7:00 PM</p></div>
        </div>
        @include('frontend.partials.clinic-locations')
      </div>
      @include('frontend.partials.enquiry-form', ['idPrefix' => 'childrens-checkups', 'dark' => true])
    </div>
  </section>

@endsection
