@extends('layouts.app')

@section('content')

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('assets/images/early-banner.webp') }}); --hero-bg-mobile:url({{ asset('assets/images/early-banner.webp') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Early Orthodontic Evaluation for Growing Children' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'Preventive orthodontic assessments starting at age 7 to guide jaw growth and simplify future alignment.' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('orthodontics') }}">Orthodontics</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Early Orthodontic Assessment' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO SPLIT ROW -->
  <section class="features features--left section-tight-top">
    <div class="intro-split-row">
      <div class="intro-photo-col">
        <img src="{{ asset('uploads/page/early-intro.jpg') }}" alt="Early Orthodontic Assessment at Studio Dentale">
        <div class="intro-floating-badge">
          <p class="intro-floating-badge-title">Age 7 Evaluation</p>
          <p class="intro-floating-badge-subtitle">Preventive Orthodontics</p>
        </div>
      </div>
      <div class="intro-text-col">
        <p class="intro-eyebrow">Orthodontics &amp; Pediatric Care</p>
        <h2 class="intro-heading-36">Guiding Jaw Development for Lifelong Alignment</h2>
        <p class="intro-copy">The American Association of Orthodontists recommends that children receive their first orthodontic evaluation around age 7. At this stage, subtle jaw growth discrepancies and bite misalignments can be detected while bone structure is still flexible.</p>
        <p class="intro-copy">Early interceptive orthodontics can expand narrow dental arches, correct crossbites, and reduce the need for permanent tooth extractions or complex braces during teenage years.</p>
      </div>
    </div>
  </section>

  <!-- PRICING -->
  <section class="features features--pricing features--white">
    <p class="journey-eyebrow text-center">Transparent Pricing</p>
    <h2>Early Orthodontic Evaluation Fees</h2>
    <div class="pricing-list">
      <div class="pricing-row"><span class="name">Early Orthodontic Screening &amp; Growth Analysis</span><span class="dots"></span><span class="price">NPR 1,500/-</span></div>
      <div class="pricing-row"><span class="name">Digital Cephalometric &amp; Panoramic X-Ray Analysis</span><span class="dots"></span><span class="price">NPR 2,500/-</span></div>
      <div class="pricing-row"><span class="name">Palatal Expander / Interceptive Appliance (If Needed)</span><span class="dots"></span><span class="price">NPR 20,000/-</span></div>
    </div>
  </section>

  <!-- WHY CHOOSE -->
  <section class="features features--white">
    <h2>Benefits of Early Evaluation</h2>
    <p class="section-lead-720-top">Interceptive care guides natural facial development and simplifies future orthodontic treatment.</p>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Guides Jaw Growth</h3>
        <p>Uses natural childhood growth spurts to correct upper and lower jaw asymmetries.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Creates Space for Erupting Teeth</h3>
        <p>Gently widens dental arches to accommodate incoming adult teeth without crowding.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M13 2L4 14h6l-1 8 9-12h-6l1-8z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Prevents Tooth Extraction</h3>
        <p>Reduces the probability of needing permanent tooth extractions during adolescent braces.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 21s-7-4.5-9.5-9A5.5 5.5 0 0 1 12 6a5.5 5.5 0 0 1 9.5 6c-2.5 4.5-9.5 9-9.5 9z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Corrects Harmful Habits</h3>
        <p>Helps intercept thumb-sucking, tongue-thrusting, and mouth-breathing early.</p>
      </div>
    </div>
  </section>

  <!-- CLINICAL JOURNEY -->
  <section class="features">
    <p class="journey-eyebrow text-center">Step-by-Step</p>
    <h2 class="text-center">Early Evaluation Process</h2>
    <div class="journey-grid mt-40">
      <div class="journey-card">
        <div class="journey-card-step">Step 1</div>
        <h3>Visual Examination</h3>
        <p>Assessing facial symmetry, tooth eruption, and upper/lower jaw relationships.</p>
      </div>
      <div class="journey-card">
        <div class="journey-card-step">Step 2</div>
        <h3>Digital X-Ray Imaging</h3>
        <p>Panoramic X-ray to check unerupted permanent teeth beneath the gumline.</p>
      </div>
      <div class="journey-card">
        <div class="journey-card-step">Step 3</div>
        <h3>Growth Report &amp; Strategy</h3>
        <p>Determining whether immediate interceptive treatment or periodic monitoring is recommended.</p>
      </div>
      <div class="journey-card">
        <div class="journey-card-step">Step 4</div>
        <h3>Personalized Appliance Plan</h3>
        <p>Designing a comfortable palatal expander or space maintainer if early intervention is beneficial.</p>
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
          <h2 class="heading-md">Guide Your Child's Smile Growth</h2>
          <p class="lead">Book an early orthodontic evaluation with our specialists at Studio Dentale.</p>
        </div>
        <div class="contact-detail">
          <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M12 7v5l3.5 2" stroke="currentColor" stroke-width="1.4"/></svg>
          <div><h3>Hours</h3><p>10:00 AM until 7:00 PM</p></div>
        </div>
        @include('frontend.partials.clinic-locations')
      </div>
      @include('frontend.partials.enquiry-form', ['idPrefix' => 'early-ortho', 'dark' => true])
    </div>
  </section>

@endsection
