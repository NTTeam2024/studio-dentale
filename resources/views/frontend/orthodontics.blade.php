@extends('layouts.app')

@section('content')

  {{-- Dedicated template for the Orthodontics treatment-listing page, mirrors cosmetic-dentistry.blade.php's structure. Each category-listing page gets its own template file, matching this app's one-template-per-page pattern. --}}

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('assets/images/orthodontics-banner.webp') }}); --hero-bg-mobile:url({{ asset('assets/images/orthodontics-banner.webp') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Orthodontic Treatment in Kathmandu' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'Straighter teeth and a healthier bite, with treatment options to suit every lifestyle.' }}</p>
      <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Orthodontics' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO -->
  <section class="features features-light">
    <div class="intro-card">
      <h2>Straighten Your Smile, Your Way</h2>
      <p class="intro-tagline">From subtle to discreet, we have an option that fits your life.</p>
      <p class="intro-copy">At Studio Dentale, orthodontic treatment goes beyond straight teeth — it's about correcting bite alignment, improving oral function, and giving you a smile you're confident in. We offer a range of options, from virtually invisible clear aligners to traditional metallic braces.</p>
      <p class="intro-copy">Every treatment plan begins with a thorough assessment of your bite and jaw alignment, so we can recommend the option best suited to your case and your lifestyle.</p>
    </div>
  </section>

  <!-- SERVICES -->
  <section class="features features--left features--white">
    <div class="container-inner">
      <h2 class="heading-tight-32">Orthodontics Services</h2>
      <div class="service-grid">
        <div class="service-card">
          <h3>Clear Aligners / Invisible Braces</h3>
          <p>Virtually invisible, removable aligners designed to straighten your teeth comfortably and discreetly.</p>
          <a href="{{ site_url('clear-aligners') }}" class="btn btn-secondary">Know More</a>
        </div>
        <div class="service-card">
          <h3>Metal Braces</h3>
          <p>Reliable, time-tested orthodontic treatment designed to correct bite alignment and alignment.</p>
          <a href="{{ site_url('metallic-braces') }}" class="btn btn-secondary">Know More</a>
        </div>
        <div class="service-card">
          <h3>Ceramic Braces / Tooth-Colored Braces</h3>
          <p>Tooth-coloured braces offering effective alignment with a subtle, aesthetic appearance.</p>
          <a href="{{ site_url('ceramic-braces') }}" class="btn btn-secondary">Know More</a>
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

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'ortho', 'dark' => true, 'selectedService' => 'orthodontics'])
    </div>
  </section>

  <!-- FAQ -->
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Common questions about our orthodontic treatments.</p>
    <div class="faq-list">
      <div class="faq-item is-open">
        <button class="faq-question" type="button">How do I know which orthodontic option is right for me?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>During your consultation, we assess your bite, jaw alignment and lifestyle needs to recommend clear aligners, metallic braces, or ceramic braces as appropriate.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">How long does orthodontic treatment take?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Treatment duration varies by case and option chosen, typically ranging from several months to a couple of years.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Are clear aligners as effective as braces?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>For many cases, yes — clear aligners can achieve similar results to braces while being removable and less visible.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">What is malocclusion?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Malocclusion refers to a misaligned bite, where the teeth don't fit together properly when the jaws close.</p></div>
      </div>
    </div>
  </section>

@endsection
