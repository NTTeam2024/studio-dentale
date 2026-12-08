@extends('layouts.app')

@section('content')

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('assets/images/ceramic-banner.webp') }}); --hero-bg-mobile:url({{ asset('assets/images/ceramic-banner.webp') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Bespoke All-Ceramic Dental Crowns' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'Seamless aesthetic restorations crafted to match the translucency and shade of your natural teeth.' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
        <a href="{{ site_url('smile-gallery') }}" class="btn btn-secondary btn-secondary--ghost">View Smile Results</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('general-dentistry') }}">General Dentistry</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Ceramic Crowns' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO SPLIT ROW -->
  <section class="features features--left section-tight-top">
    <div class="intro-split-row">
      <div class="intro-photo-col">
        <img src="{{ asset('assets/images/ceramic-crown-intro.webp') }}" alt="Ceramic Crowns at Studio Dentale">
        <div class="intro-floating-badge">
          <p class="intro-floating-badge-title">E.max Lithium Disilicate</p>
          <p class="intro-floating-badge-subtitle">Lifelike Optics</p>
        </div>
      </div>
      <div class="intro-text-col">
        <p class="intro-eyebrow">General Dentistry</p>
        <h2 class="intro-heading-36">Natural Translucency &amp; Premium Aesthetics</h2>
        <p class="intro-copy">All-ceramic dental crowns offer unmatched aesthetic perfection for front and visible teeth. Made from high-grade porcelain materials like E.max lithium disilicate, all-ceramic crowns reflect light in the exact same manner as natural tooth enamel.</p>
        <p class="intro-copy">Whether restoring a single damaged tooth or completing a front-smile restoration, our digital shade-matching and custom staining techniques guarantee a seamless match to surrounding natural teeth.</p>
      </div>
    </div>
  </section>

  <!-- PRICING -->
  <section class="features features--pricing features--white">
    <p class="journey-eyebrow text-center">Transparent Pricing</p>
    <h2>All-Ceramic Crown Fees</h2>
    <div class="pricing-list">
      <div class="pricing-row"><span class="name">All-Ceramic E.max Crown (Per Tooth)</span><span class="dots"></span><span class="price">NPR 18,000/-</span></div>
      <div class="pricing-row"><span class="name">High-Aesthetic Pressed Porcelain Crown</span><span class="dots"></span><span class="price">NPR 22,000/-</span></div>
      <div class="pricing-row"><span class="name">Digital Shade Matching &amp; Fitting</span><span class="dots"></span><span class="price">Included</span></div>
    </div>
  </section>

  <!-- MEDIVISION WEBPACK VIDEO SECTION -->
  <section class="webpack-video-section">
    <div class="webpack-video-container">
      <iframe src="https://webpak.medivision.co.uk/container?id=135" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="Ceramic Crowns Video Guide"></iframe>
    </div>
  </section>

  <!-- WHY CHOOSE -->
  <section class="features features--white">
    <h2>Benefits of All-Ceramic Crowns</h2>
    <p class="section-lead-720-top">Designed for patients who demand pristine, lifelike smile aesthetics without compromise.</p>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Lifelike Translucency</h3>
        <p>Mimics the optical properties and light reflection of natural tooth enamel flawlessly.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Stain-Resistant Glaze</h3>
        <p>Glazed porcelain surface prevents coffee, tea, and food stains from altering the shade.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M13 2L4 14h6l-1 8 9-12h-6l1-8z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Precision Edge Fitting</h3>
        <p>Digitally contoured edges fit seamlessly flush against your natural gum margin.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 21s-7-4.5-9.5-9A5.5 5.5 0 0 1 12 6a5.5 5.5 0 0 1 9.5 6c-2.5 4.5-9.5 9-9.5 9z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Biocompatible &amp; Safe</h3>
        <p>100% metal-free formulation suitable for patients with metal sensitivities or allergies.</p>
      </div>
    </div>
  </section>

  <!-- CLINICAL JOURNEY -->
  <section class="features">
    <p class="journey-eyebrow text-center">Step-by-Step</p>
    <h2 class="text-center">Your All-Ceramic Crown Process</h2>
    <div class="journey-grid mt-40">
      <div class="journey-card">
        <div class="journey-card-step">Step 1</div>
        <h3>Shade Analysis &amp; 3D Scan</h3>
        <p>Digital spectrophotometer shade matching and 3D intraoral optical scanning.</p>
      </div>
      <div class="journey-card">
        <div class="journey-card-step">Step 2</div>
        <h3>Minimal Preparation</h3>
        <p>Conservative tooth reshaping designed to preserve maximum healthy enamel structure.</p>
      </div>
      <div class="journey-card">
        <div class="journey-card-step">Step 3</div>
        <h3>Ceramic Staining &amp; Glazing</h3>
        <p>Custom hand-staining in our digital lab to match natural micro-details and translucency.</p>
      </div>
      <div class="journey-card">
        <div class="journey-card-step">Step 4</div>
        <h3>Permanent Adhesion</h3>
        <p>High-strength resin cementation for an invisible, durable bond with your natural tooth.</p>
      </div>
    </div>
  </section>

  <!-- TESTIMONIALS SLIDER -->
  @include('frontend.partials.testimonials-slider')

  <!-- FAQ MODULE -->
  @if(isset($faqs) && count($faqs) > 0)
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <div class="faq-list">
      @foreach($faqs as $faq)
      <div class="faq-item">
        <button class="faq-question" type="button">{{ $faq->title }}<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>{!! clean_wp_content($faq->content) !!}</p></div>
      </div>
      @endforeach
    </div>
  </section>
  @endif

  <!-- ENQUIRY FORM -->
  <section class="contact" id="contact">
    <div class="contact-grid">
      <div class="contact-info">
        <div>
          <h2 class="heading-md">Restore Your Smile's Natural Beauty</h2>
          <p class="lead">Schedule a consultation for custom all-ceramic crowns at Studio Dentale.</p>
        </div>
        <div class="contact-detail">
          <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M12 7v5l3.5 2" stroke="currentColor" stroke-width="1.4"/></svg>
          <div><h3>Hours</h3><p>10:00 AM until 7:00 PM</p></div>
        </div>
        @include('frontend.partials.clinic-locations')
      </div>
      @include('frontend.partials.enquiry-form', ['idPrefix' => 'ceramic-crowns', 'dark' => true])
    </div>
  </section>

@endsection
