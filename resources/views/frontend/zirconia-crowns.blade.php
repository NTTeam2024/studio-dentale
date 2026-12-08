@extends('layouts.app')

@section('content')

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('assets/images/zirconia-banner.webp') }}); --hero-bg-mobile:url({{ asset('assets/images/zirconia-banner.webp') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'High-Strength, Metal-Free Zirconia Crowns' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'Ultra-durable, natural-looking tooth restoration designed for long-lasting performance and aesthetics.' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
        <a href="{{ site_url('smile-gallery') }}" class="btn btn-secondary btn-secondary--ghost">View Smile Results</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('general-dentistry') }}">General Dentistry</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Zirconia Crowns' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO SPLIT ROW -->
  <section class="features features--left section-tight-top">
    <div class="intro-split-row">
      <div class="intro-photo-col">
        <img src="{{ asset('assets/images/zirconia-intro.webp') }}" alt="Zirconia Crowns at Studio Dentale">
        <div class="intro-floating-badge">
          <p class="intro-floating-badge-title">100% Metal-Free</p>
          <p class="intro-floating-badge-subtitle">Biocompatible Zirconia</p>
        </div>
      </div>
      <div class="intro-text-col">
        <p class="intro-eyebrow">General Dentistry</p>
        <h2 class="intro-heading-36">Unmatched Strength &amp; Natural Aesthetics</h2>
        <p class="intro-copy">Zirconia crowns represent the pinnacle of modern metal-free restorative dentistry. Crafted from monolithic zirconium oxide, these crowns offer exceptional flexural strength and natural translucency without any dark metal sub-structures at the gumline.</p>
        <p class="intro-copy">At Studio Dentale, our in-house digital CAD/CAM milling technology allows us to scan, design, and mill custom monolithic Zirconia crowns with micro-level precision for a comfortable, long-lasting bite.</p>
      </div>
    </div>
  </section>

  <!-- PRICING -->
  <section class="features features--pricing features--white">
    <p class="journey-eyebrow text-center">Transparent Pricing</p>
    <h2>Zirconia Crown Fees</h2>
    <div class="pricing-list">
      <div class="pricing-row"><span class="name">Monolithic Zirconia Crown (Per Tooth)</span><span class="dots"></span><span class="price">NPR 15,000/-</span></div>
      <div class="pricing-row"><span class="name">High-Translucency Layered Zirconia Crown</span><span class="dots"></span><span class="price">NPR 20,000/-</span></div>
      <div class="pricing-row"><span class="name">CAD/CAM Digital Scan &amp; Temporary Crown</span><span class="dots"></span><span class="price">Included</span></div>
    </div>
  </section>

  <!-- MEDIVISION WEBPACK VIDEO SECTION -->
  <section class="webpack-video-section">
    <div class="webpack-video-container">
      <iframe src="https://webpak.medivision.co.uk/container?id=135" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="Zirconia Crowns Video Guide"></iframe>
    </div>
  </section>

  <!-- WHY CHOOSE -->
  <section class="features features--white">
    <h2>Why Choose Zirconia Crowns?</h2>
    <p class="section-lead-720-top">Zirconia combines the ultimate fracture-resistance needed for posterior molars with the natural shade reflection of genuine tooth structure.</p>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Extreme Durability</h3>
        <p>Virtually indestructible material designed to withstand heavy chewing forces without chipping.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>No Grey Gumlines</h3>
        <p>100% metal-free composition prevents dark lines from appearing at the margin of your gums over time.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M13 2L4 14h6l-1 8 9-12h-6l1-8z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>CAD/CAM Precision Fit</h3>
        <p>Milled directly from 3D intraoral digital scans for perfect margin closure and minimal chair time.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 21s-7-4.5-9.5-9A5.5 5.5 0 0 1 12 6a5.5 5.5 0 0 1 9.5 6c-2.5 4.5-9.5 9-9.5 9z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Biocompatible &amp; Safe</h3>
        <p>Hypoallergenic dental material that is gentle on adjacent natural teeth and soft oral tissues.</p>
      </div>
    </div>
  </section>

  <!-- CLINICAL JOURNEY -->
  <section class="features">
    <p class="journey-eyebrow text-center">Step-by-Step</p>
    <h2 class="text-center">Your Zirconia Crown Treatment Journey</h2>
    <div class="journey-grid mt-40">
      <div class="journey-card">
        <div class="journey-card-step">Step 1</div>
        <h3>Digital Consultation &amp; Scan</h3>
        <p>3D intraoral scanning and examination to capture digital impressions without messy putty.</p>
      </div>
      <div class="journey-card">
        <div class="journey-card-step">Step 2</div>
        <h3>Tooth Preparation</h3>
        <p>Minimal, precise tooth reshaping to create a secure foundation for the crown restoration.</p>
      </div>
      <div class="journey-card">
        <div class="journey-card-step">Step 3</div>
        <h3>In-House 3D Milling</h3>
        <p>Our CAD/CAM lab mills your custom Zirconia crown from a solid ceramic block with microscopic accuracy.</p>
      </div>
      <div class="journey-card">
        <div class="journey-card-step">Step 4</div>
        <h3>Final Bonding &amp; Polish</h3>
        <p>The crown is permanently bonded with adhesive resin, polished, and checked for optimal bite alignment.</p>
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
          <h2 class="heading-md">Ready for a Stronger, Brighter Smile?</h2>
          <p class="lead">Book a consultation with our prosthodontic experts at Studio Dentale today.</p>
        </div>
        <div class="contact-detail">
          <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M12 7v5l3.5 2" stroke="currentColor" stroke-width="1.4"/></svg>
          <div><h3>Hours</h3><p>10:00 AM until 7:00 PM</p></div>
        </div>
        @include('frontend.partials.clinic-locations')
      </div>
      @include('frontend.partials.enquiry-form', ['idPrefix' => 'zirconia-crowns', 'dark' => true])
    </div>
  </section>

@endsection
