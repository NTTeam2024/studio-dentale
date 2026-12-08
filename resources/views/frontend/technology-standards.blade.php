@extends('layouts.app')

@section('content')

  {{--
    Dedicated template for the Technology & Sterilization Standards page,
    ported from technology-sterilization.html. Follows the same pattern as
    teeth-whitening.blade.php: hero wired to $post, body static for now.
  --}}

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('uploads/practice-gallery/1788258243_6a96a7c392a6f.jpg') }}); --hero-bg-mobile:url({{ asset('uploads/practice-gallery/1788258243_6a96a7c392a6f.jpg') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Advanced Technology. Precision in Every Detail.' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'At Studio Dentale, technology plays an important role in how we diagnose, plan and deliver dental care. From advanced imaging and digital smile planning to precision-led restorations, our systems help us make informed decisions and create treatment plans tailored to every patient.' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Technology & Sterilization Standards' }}</span>
      </nav>
    </div>
  </section>

  <!-- TECHNOLOGY THAT SUPPORTS BETTER CARE -->
  <section class="features features--left section-tight-top">
    <div class="intro-split-row">
      <div class="intro-photo-col">
        <img src="{{ asset('/uploads/page/laser-tmj-treatment.jpg') }}" alt="Studio Dentale clinical technology in use">
      </div>
      <div class="intro-text-col">
        <p class="intro-eyebrow">Technology That Supports Better Care</p>
        <h2 class="intro-heading-36">Designed for Greater Precision. Planned Around You.</h2>
        <p class="intro-copy">Modern dentistry is not just about having advanced equipment. It is also about using the right technology at every stage of your treatment to improve accuracy, support better planning and create a more comfortable patient experience.</p>
        <p class="intro-copy">Our digital workflows allow us to assess your needs in greater detail, visualise treatment outcomes and approach complex dental procedures with precision.</p>
      </div>
    </div>
  </section>

  <!-- OUR TECHNOLOGY -->
  <section class="features features--white">
    <p class="journey-eyebrow text-center">Our Technology</p>
    <h2>The Systems Behind Every Treatment Plan</h2>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><img src="{{ asset('assets/images/advanced-1.webp') }}" alt="CBCT & 3D Imaging Icon" width="24" height="24"></div>
        <h3>CBCT &amp; 3D Imaging</h3>
        <p class="tech-card-tagline">See More. Plan Better.</p>
        <p>CBCT and 3D imaging provide detailed views of your teeth, jaw and surrounding structures, helping support accurate diagnosis and treatment planning, particularly for complex procedures.</p>
        <p class="text-14 mt-8"><strong>Ideal for:</strong> Implants &bull; Complex cases &bull; Oral surgery &bull; Detailed treatment planning</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><img src="{{ asset('assets/images/advanced-2.webp') }}" alt="Digital Smile Design Icon" width="24" height="24"></div>
        <h3>Digital Smile Design</h3>
        <p class="tech-card-tagline">Visualise Your Smile Before Treatment Begins.</p>
        <p>Digital Smile Design allows us to plan and visualise potential aesthetic changes before treatment begins. By considering your teeth, facial features and smile proportions, we can create a treatment approach tailored to your goals.</p>
        <p class="text-14 mt-8"><strong>Ideal for:</strong> Smile Makeovers &bull; Veneers &bull; Cosmetic Dentistry</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><img src="{{ asset('assets/images/advanced-3.webp') }}" alt="CAD/CAM and In-House Lab icon" width="24" height="24"></div>
        <h3>CAD/CAM &amp; In-House Lab</h3>
        <p class="tech-card-tagline">Precision Restorations. Greater Efficiency.</p>
        <p>Our digital workflow supports the design and creation of customised dental restorations with greater precision. This helps streamline the treatment process and reduce unnecessary waiting time where applicable.</p>
        <p class="text-14 mt-8"><strong>Ideal for:</strong> Crowns &bull; Bridges &bull; Veneers &bull; Restorative Dentistry</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><img src="{{ asset('assets/images/advanced-4.webp') }}" alt="Laser-Assisted Dentistry Icon" width="24" height="24"></div>
        <h3>Laser-Assisted Dentistry</h3>
        <p class="tech-card-tagline">Advanced Care with a Minimally Invasive Approach.</p>
        <p>Laser-assisted procedures can support a more precise and minimally invasive approach to selected dental treatments, with a focus on patient comfort and efficient healing.</p>
        <p class="text-14 mt-8"><strong>Ideal for:</strong> Gum Procedures &bull; Selected Soft-Tissue Treatments</p>
      </div>
    </div>
  </section>

  <!-- DIAGNOSIS TO TREATMENT WORKFLOW -->
  <section class="journey-section journey-section--decorated">
    <h2>From Diagnosis to Treatment&mdash;Connected by Technology.</h2>
    <p class="section-lead-720-top">Every successful treatment begins with careful planning. Our digital approach helps connect diagnosis, treatment planning and execution into a more precise workflow.</p>
    <div class="journey-grid">
      <div class="journey-step">
        <div class="num">01</div>
        <h3>Diagnose</h3>
        <p>Detailed imaging and digital diagnostics help us understand your dental needs.</p>
      </div>
      <div class="journey-step">
        <div class="num">02</div>
        <h3>Plan</h3>
        <p>Technology-assisted planning helps us create a personalised treatment approach.</p>
      </div>
      <div class="journey-step">
        <div class="num">03</div>
        <h3>Visualise</h3>
        <p>Where applicable, digital tools can help you better understand the proposed treatment and expected outcome.</p>
      </div>
      <div class="journey-step">
        <div class="num">04</div>
        <h3>Treat</h3>
        <p>Precision-led workflows support the delivery of carefully planned treatment.</p>
      </div>
    </div>
  </section>

  <!-- STERILIZATION & SAFETY STANDARDS -->
  <section class="icon-feature-section">
    <p class="journey-eyebrow text-center">Sterilization &amp; Safety Standards</p>
    <h2>Your Safety Is Part of Every Treatment.</h2>
    <p>Behind every treatment is a strict commitment to cleanliness, sterilization and infection control. At Studio Dentale, every procedure follows established sterilization and hygiene protocols designed to maintain a safe clinical environment for our patients and team.</p>
    <div class="icon-feature-grid">
      <div class="icon-feature-card">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Strict Sterilization Protocols</h3>
        <p>Every instrument is processed according to established sterilization procedures.</p>
      </div>
      <div class="icon-feature-card">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3l7 3v6c0 5-3.5 8-7 9-3.5-1-7-4-7-9V6l7-3z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Dedicated Infection Control</h3>
        <p>Clinical spaces and equipment are maintained with hygiene and patient safety in mind.</p>
      </div>
      <div class="icon-feature-card">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><rect x="4" y="4" width="16" height="16" rx="2" stroke="currentColor" stroke-width="1.4"/><path d="M8 12h8M8 16h5" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Single-Use Where Required</h3>
        <p>Appropriate disposable materials are used to support safe treatment protocols.</p>
      </div>
      <div class="icon-feature-card">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Clean, Controlled Clinical Environment</h3>
        <p>Our practice follows structured procedures to maintain high standards of cleanliness.</p>
      </div>
    </div>
  </section>

  <!-- FINAL CTA -->
  <section class="cta-banner">
    <h2>Experience Dentistry Planned with Precision.</h2>
    <p>Discover how advanced technology and personalised care come together at Studio Dentale.</p>
    <div class="hero-btn-row" style="justify-content:center">
      <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      <a href="{{ site_url('/#treatments') }}" class="btn btn-white">Explore Our Treatments</a>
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

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'ts', 'dark' => true, 'selectedService' => 'general'])
    </div>
  </section>

@endsection