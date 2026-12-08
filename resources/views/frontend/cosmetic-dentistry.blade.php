@extends('layouts.app')

@section('content')

  {{--
    Dedicated template for the Cosmetic Dentistry treatment-listing page,
    ported from cosmetic-dentistry.html. Each treatment listing/detail page
    gets its own template file (not a shared generic one) — matches
    teeth-whitening.blade.php's pattern. Hero wired to $post like every
    other static-mirrored template; body static for now (service cards,
    FAQ) since there's no per-service content model yet.
  --}}

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('assets/images/cosmetic-dentistry-hero.webp') }}); --hero-bg-mobile:url({{ asset('assets/images/cosmetic-dentistry-hero.webp') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Cosmetic Dentistry in Kathmandu' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'Enhance your smile with personalised cosmetic treatments designed to improve aesthetics while preserving a natural, confident appearance.' }}</p>
      <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Cosmetic Dentistry' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO -->
  <section class="features features-light">
    <div class="intro-card">
      <h2>A More Confident Smile, Designed for You</h2>
      <p class="intro-tagline">Your smile is unique, and your treatment should be too.</p>
      <p class="intro-copy">At Studio Dentale, cosmetic dentistry combines clinical expertise, digital technology and an understanding of facial aesthetics to create smiles that look natural and feel like you. Whether you want to brighten your teeth, refine their shape or completely transform your smile, we create personalised treatment plans based on your goals, dental health and overall facial harmony.</p>
      <p class="intro-copy">Our approach focuses on precision, minimal intervention and natural-looking results, rather than an artificial or "overdone" appearance.</p>
    </div>
  </section>

  <!-- SERVICES -->
  <section class="features features--left features--white">
    <div class="container-inner">
      <h2 class="heading-tight-32">Cosmetic Dentistry Services</h2>
      <div class="service-grid">
        <div class="service-card">
          <h3>Teeth Whitening</h3>
          <p>A brighter smile, without changing what makes it yours.</p>
          <a href="{{ site_url('teeth-whitening') }}" class="btn btn-secondary">Know More</a>
        </div>
        <div class="service-card">
          <h3>Porcelain Veneers</h3>
          <p>Refine shape, colour and proportion with ultra-durable ceramic precision.</p>
          <a href="{{ site_url('porcelain-veneers') }}" class="btn btn-secondary">Know More</a>
        </div>
        <div class="service-card">
          <h3>Smile Makeover</h3>
          <p>A personalised comprehensive plan for a complete smile transformation.</p>
          <a href="{{ site_url('smile-makeover') }}" class="btn btn-secondary">Know More</a>
        </div>
        <div class="service-card">
          <h3>Gum Contouring</h3>
          <p>Create better balance and symmetry between your gums and smile.</p>
          <a href="{{ site_url('gum-contouring') }}" class="btn btn-secondary">Know More</a>
        </div>
        <div class="service-card">
          <h3>Cosmetic Tooth Fillings</h3>
          <p>Seamless, tooth-colored composite restorations designed to blend naturally.</p>
          <a href="{{ site_url('white-fillings') }}" class="btn btn-secondary">Know More</a>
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

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'cd', 'dark' => true, 'selectedService' => 'cosmetic'])
    </div>
  </section>

  <!-- FAQ -->
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Common questions about our cosmetic dentistry treatments.</p>
    <div class="faq-list">
      <div class="faq-item is-open">
        <button class="faq-question" type="button">What cosmetic dentistry treatments are available at Studio Dentale?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>We offer teeth whitening, porcelain veneers, gum contouring, and smile makeovers, with treatment plans tailored to each patient's needs.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">How do I know which cosmetic treatment is right for me?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>During your consultation, our dental team will assess your smile, dental health, and aesthetic goals before recommending the most suitable treatment.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Will my cosmetic dental treatment look natural?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Yes. Our approach focuses on creating balanced, natural-looking results that complement your facial features and existing smile.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">How long do cosmetic dentistry treatments take?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Treatment duration varies depending on the procedure and complexity of your case. Your dentist will provide a personalised timeline during your consultation.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">How much does cosmetic dentistry cost in Kathmandu?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>The cost depends on the treatment, materials, and complexity of your case. A consultation allows us to recommend the appropriate treatment and provide an accurate estimate. </p></div>
      </div>
    </div>
  </section>

@endsection
