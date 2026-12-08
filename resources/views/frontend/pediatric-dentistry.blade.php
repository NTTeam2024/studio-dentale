@extends('layouts.app')

@section('content')

  {{-- Dedicated template for the Pediatric &amp; Specialized Care treatment-listing page, mirrors
  cosmetic-dentistry.blade.php's structure. Each category-listing page gets its own template file, matching this app's
  one-template-per-page pattern. --}}

  <!-- PAGE HERO -->
  <section class="page-hero"
    style="--hero-bg-desktop:url({{ asset('assets/images/pediatric-banner.webp') }}); --hero-bg-mobile:url({{ asset('assets/images/pediatric-banner.webp') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">
        {{ $post->post_heading ?? 'Pediatric & Specialized Dental Care in Kathmandu' }}</h1>
      <p class="page-hero-subtitle">
        {{ $post->post_subheading ?? 'Gentle care for growing smiles, plus advanced laser treatments for specialised needs.' }}
      </p>
      <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none">
          <path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" />
        </svg>
        <span class="current">{{ $post->post_title ?? 'Pediatric & Specialized Care' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO -->
  <section class="features features-light">
    <div class="intro-card">
      <h2>Caring for Every Stage of Your Smile</h2>
      <p class="intro-tagline">From your baby's first tooth to advanced laser care.</p>
      <p class="intro-copy">At Studio Dentale, pediatric and specialised care covers everything from guiding your little
        one through teething to advanced laser-assisted treatments for whitening and gum care. Our team takes a gentle,
        patient-focused approach at every age.</p>
      <p class="intro-copy">Pediatric dentistry is a specialty that adapts techniques and procedures from general dentistry and specialties to provide primary and comprehensive preventive and therapeutic oral health care for children.</p>
      <p class="intro-copy">Whether you're supporting a teething baby or exploring laser dentistry for yourself, we tailor
        each visit to your comfort and specific needs.</p>
    </div>
  </section>

  <!-- SERVICES -->
  <section class="features features--left features--white">
    <div class="container-inner">
      <h2 class="heading-tight-32">Pediatric &amp; Specialized Care Services</h2>
      <div class="service-grid">
        <div class="service-card">
          <h3>Children's Dental Check-ups</h3>
          <p>Gentle, stress-free dental visits designed to keep young teeth healthy and growing strong.</p>
          <a href="{{ site_url('childrens-dental-checkups') }}" class="btn btn-secondary">Know More</a>
        </div>
        <div class="service-card">
          <h3>Teething Problems</h3>
          <p>Gentle guidance and care for your baby's first teeth, starting around 6 months.</p>
          <a href="{{ site_url('teething') }}" class="btn btn-secondary">Know More</a>
        </div>
        <div class="service-card">
          <h3>Fluoride Treatment</h3>
          <p>Strengthens growing enamel and protects young teeth against early cavities.</p>
          <a href="{{ site_url('fluoride-treatment') }}" class="btn btn-secondary">Know More</a>
        </div>
        <div class="service-card">
          <h3>Dental Sealants</h3>
          <p>A protective coating shielding children's molars from decay and food accumulation.</p>
          <a href="{{ site_url('dental-sealants') }}" class="btn btn-secondary">Know More</a>
        </div>
        <div class="service-card">
          <h3>Tooth Decay Treatment</h3>
          <p>Painless, tooth-colored composite restorations to repair childhood cavities gently.</p>
          <a href="{{ site_url('tooth-decay-treatment') }}" class="btn btn-secondary">Know More</a>
        </div>
        <div class="service-card">
          <h3>Pediatric Fillings</h3>
          <p>Painless, tooth-colored composite restorations to repair childhood cavities gently.</p>
          <a href="{{ site_url('pediatric-fillings') }}" class="btn btn-secondary">Know More</a>
        </div>
        <div class="service-card">
          <h3>Early Orthodontic Assessment</h3>
          <p>Preventive jaw and bite evaluations starting at age 7 to guide healthy alignment.</p>
          <a href="{{ site_url('early-orthodontic-assessment') }}" class="btn btn-secondary">Know More</a>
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
          <p class="lead">Book a consultation with our team and discover personalized dental care tailored to your needs.
          </p>
        </div>
        <div class="contact-detail">
          <svg viewBox="0 0 24 24" fill="none">
            <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4" />
            <path d="M12 7v5l3.5 2" stroke="currentColor" stroke-width="1.4" />
          </svg>
          <div>
            <h3>Hours</h3>
            <p>10:00 AM until 7:00 PM</p>
          </div>
        </div>
        @include('frontend.partials.clinic-locations')
      </div>

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'peds', 'dark' => true, 'selectedService' => 'pediatric'])
    </div>
  </section>

  <!-- FAQ -->
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Common questions about our pediatric and specialised care.</p>
    <div class="faq-list">
      <div class="faq-item is-open">
        <button class="faq-question" type="button">When should my child first see a dentist?<svg viewBox="0 0 20 20"
            fill="none">
            <path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8" />
          </svg></button>
        <div class="faq-answer">
          <p>It's a good idea to schedule a first visit once teething begins or by their first birthday, so we can monitor
            healthy development from the start.</p>
        </div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Is laser dentistry safe?<svg viewBox="0 0 20 20" fill="none">
            <path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8" />
          </svg></button>
        <div class="faq-answer">
          <p>Yes — laser treatments are minimally invasive, precise, and are a comfortable, well-established option for
            both whitening and gum procedures.</p>
        </div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">What are normal signs of teething?<svg viewBox="0 0 20 20" fill="none">
            <path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8" />
          </svg></button>
        <div class="faq-answer">
          <p>Irritability, fussiness, sore gums, mild temperature, and increased drooling are common. Consult your dentist
            or paediatrician if you notice abnormal signs like high temperature or rash.</p>
        </div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Does laser gum surgery hurt?<svg viewBox="0 0 20 20" fill="none">
            <path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8" />
          </svg></button>
        <div class="faq-answer">
          <p>Laser treatment is minimally invasive with less bleeding and discomfort compared to traditional gum surgery.
          </p>
        </div>
      </div>
    </div>
  </section>

@endsection