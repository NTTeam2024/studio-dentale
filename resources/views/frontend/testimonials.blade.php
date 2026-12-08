@extends('layouts.app')

@section('content')

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('uploads/practice-gallery/1788258535_6a96a8e768470.jpg') }}); --hero-bg-mobile:url({{ asset('uploads/practice-gallery/1788258535_6a96a8e768470.jpg') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Real Stories. Confident Smiles.' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? "Discover how Studio Dentale has helped patients achieve healthier smiles, renewed confidence, and comfortable dental experiences through personalized care and advanced treatment." }}</p>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'What Patients Say' }}</span>
      </nav>
    </div>
  </section>

  <!-- DYNAMIC TESTIMONIALS MODULE (TEXT & VIDEO SHORTS - ALL ITEMS) -->
  @include('frontend.partials.testimonials-slider', ['limit' => 'all'])

  <!-- SMILE TRANSFORMATIONS PREVIEW -->
  @include('frontend.partials.smile-transformations-section')



  <!-- WHY CHOOSE US -->
  <section class="features" id="about">
    <h2>Expert Dentistry, Designed Around You</h2>
    <div class="features-grid">
      <div class="feature-item">
        <img src="{{ asset('assets/images/expert-1.webp') }}" alt="digital dentistry icon" width="80" height="80">
        <h3>Precision-Led Digital Dentistry</h3>
        <p>Digitally planned. Precisely executed.</p>
      </div>
      <div class="feature-item">
        <img src="{{ asset('assets/images/expert-2.webp') }}" alt="healthy tooth icon" width="80" height="80">
        <h3>Experts in Complex Dental Care</h3>
        <p>Advanced cases. Expertly handled.</p>
      </div>
      <div class="feature-item">
        <img src="{{ asset('assets/images/expert-3.webp') }}" alt="dental health and safety commitment icon" width="80" height="80">
        <h3>Personalised, Minimal Intervention Approach</h3>
        <p>Tailored care. Minimally invasive.</p>
      </div>
      <div class="feature-item">
        <img src="{{ asset('assets/images/expert-4.webp') }}" alt="Globe with tooth icon" width="80" height="80">
        <h3>International Standards, Right Here in Nepal</h3>
        <p>Global standards. Local expertise.</p>
      </div>
      <div class="feature-item">
        <img src="{{ asset('assets/images/expert-5.webp') }}" alt="Tooth with heart icon showing patient-centric approach" width="80" height="80">
        <h3>Comfort-First, Patient-Centric Experience</h3>
        <p>Calm, seamless patient experience.</p>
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

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'wps', 'dark' => true])
    </div>
  </section>

@endsection
