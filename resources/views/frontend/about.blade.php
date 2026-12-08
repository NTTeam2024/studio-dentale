@extends('layouts.app')

@section('content')

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('assets/images/about-us.webp') }}); --hero-bg-mobile:url({{ asset('assets/images/about-us.webp') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title">{{ $post->post_heading ?? 'Raising the Standard of Dental Care in Nepal' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'Modern technology, experienced specialists, and personalised treatment plans.' }}</p>
      <a href="{{ site_url('our-team') }}" class="btn btn-primary">Meet our team</a>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'About Us' }}</span>
      </nav>
    </div>
  </section>

  <!-- THE EXPERTS BEHIND EVERY SMILE -->
  <section class="experts-section">
    <h2>The Experts Behind Every Smile</h2>
    <p>At Studio Dentale, dentistry is led by expertise, precision, and continuous learning. Our team brings together specialists across disciplines, working collaboratively to deliver comprehensive, high-quality care.</p>
    <div class="experts-grid">
      <a href="{{ site_url('dr-nikita-agarwal') }}" class="expert-card">
        <div class="expert-photo"><img src="{{ asset('assets/images/experts-1.webp') }}" alt="Dr. Nikita Agarwal"></div>
        <span class="caption">Meet Dr. Nikita Agarwal <svg viewBox="0 0 16 10" fill="none"><path d="M1 5h14M10 1l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg></span>
      </a>
      <a href="{{ site_url('our-team') }}" class="expert-card">
        <div class="expert-photo"><img src="{{ asset('assets/images/experts-2.webp') }}" alt="The Studio Dentale team"></div>
        <span class="caption">Meet the Team <svg viewBox="0 0 16 10" fill="none"><path d="M1 5h14M10 1l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg></span>
      </a>
    </div>
  </section>

  <!-- VISION & MISSION -->
  <section class="features section-tight-top">
    <div class="framed-banner framed-banner-vision">
      <div class="framed-banner-inner">
        <h2>Our Vision &amp; Mission</h2>
        <div class="value-cards">
          <div class="value-card">
            <div class="icon-badge">
              <img src="{{ asset('assets/images/vision.webp') }}" alt="vision icon" width="24" height="24">
            </div>
            <div>
              <h3>Vision</h3>
              <p>To be widely recognized as the country's leading dental care provider that provides a unique and a wholesome experience with the most current standards that the world of dentistry has to offer all under one roof.</p>
            </div>
          </div>
          <div class="value-card">
            <div class="icon-badge">
              <img src="{{ asset('assets/images/mission.webp') }}" alt="flag icon to represent mission" width="24" height="24">
            </div>
            <div>
              <h3>Mission</h3>
              <p>To accomplish the vision through patient centric care, team work and work ethics. To update and upgrade continuously in the field of dentistry by investing in education and fostering innovation.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- WHY STUDIO DENTALE -->
  <section class="icon-feature-section">
    <h2>Why Studio Dentale</h2>
    <p>We don't just treat teeth; we treat people. Here is what makes the Studio Dentale experience truly different.</p>
    <div class="icon-feature-grid">
      <div class="icon-feature-card">
        <div class="icon-badge"><img src="{{ asset('assets/images/precision.svg') }}" alt="precision icon"></div>
        <h3>Precision-Led Digital Dentistry</h3>
        <p>Digitally planned treatments for accurate, predictable outcomes.</p>
      </div>
      <div class="icon-feature-card">
        <div class="icon-badge"><img src="{{ asset('assets/images/modern.svg') }}" alt="modern icon"></div>
        <h3>Modern Technology &amp; Equipment</h3>
        <p>CBCT, digital workflows, and minimally invasive techniques.</p>
      </div>
      <div class="icon-feature-card">
        <div class="icon-badge"><img src="{{ asset('assets/images/experts.svg') }}" alt="experts icon"></div>
        <h3>Experts in Advanced Cases</h3>
        <p>Implants, smile design, and full-mouth rehabilitation specialists.</p>
      </div>
      <div class="icon-feature-card">
        <div class="icon-badge"><img src="{{ asset('assets/images/personalised.svg') }}" alt="personalisedicon"></div>
        <h3>Personalised Treatment Approach</h3>
        <p>Every plan tailored to your needs and long-term oral health.</p>
      </div>
      <div class="icon-feature-card">
        <div class="icon-badge"><img src="{{ asset('assets/images/international.svg') }}" alt="personalisedicon"></div>
        <h3>International Standards of Care</h3>
        <p>Global protocols, delivered with consistency and precision.</p>
      </div>
      <div class="icon-feature-card">
        <div class="icon-badge"><img src="{{ asset('assets/images/comfort.svg') }}" alt="comfort"></div>
        <h3>Comfort-First Patient Experience</h3>
        <p>Designed to be calm, seamless, and stress-free.</p>
      </div>
    </div>
  </section>

  <!-- ADVANCED TECHNOLOGY -->
  <section class="features tech-heading">
    <h2>Advanced Technology. Absolute Precision</h2>
    <p class="section-lead-826">Technology is at the core of how we diagnose, plan, and treat. Our systems are designed to enhance accuracy, reduce treatment time, and improve patient comfort.</p>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><img src="{{ asset('assets/images/advanced-1.webp') }}" alt="CBCT & 3D Imaging Icon" width="24" height="24"></div>
        <h3>CBCT &amp; 3D Imaging</h3>
        <p>High-resolution diagnostics for precise treatment planning and better outcomes.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><img src="{{ asset('assets/images/advanced-2.webp') }}" alt="Digital Smile Design Icon" width="24" height="24"></div>
        <h3>Digital Smile Design</h3>
        <p>Preview your smile transformation before treatment begins.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><img src="{{ asset('assets/images/advanced-3.webp') }}" alt="CAD/CAM and In-House Lab icon" width="24" height="24"></div>
        <h3>CAD/CAM &amp; In-House Lab</h3>
        <p>Faster, more accurate restorations with reduced chair time.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><img src="{{ asset('assets/images/advanced-4.webp') }}" alt="Laser-Assisted Dentistry Icon" width="24" height="24"></div>
        <h3>Laser-Assisted Dentistry</h3>
        <p>Minimally invasive procedures with faster healing and greater comfort.</p>
      </div>
    </div>
    <div class="callout-strip callout-strip--boxed">
      Medical-Grade Sterilization Standards — Every procedure follows strict sterilization and infection-control protocols.
    </div>
  </section>

  <!-- INSIDE STUDIO DENTALE GALLERY -->
  @include('frontend.partials.smile-transformations-section')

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
