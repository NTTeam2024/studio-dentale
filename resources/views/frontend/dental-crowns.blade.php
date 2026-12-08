@extends('layouts.app')

@section('content')

  {{--
    Dedicated template for the Dental Crowns treatment-detail page, ported from
    studiodentaleorg-content.docx. Follows teeth-whitening.blade.php's exact
    section structure/CSS classes — each treatment page has its own template
    file rather than sharing one generic layout. FAQ section is DB-driven
    via the FAQ module (Post::faqs()) instead of hardcoded per page.
  --}}

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('uploads/page/70a9ba0c-dental-crown-banner.jpg') }}); --hero-bg-mobile:url({{ asset('uploads/page/70a9ba0c-dental-crown-banner.jpg') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Restore Shape, Strength, and Function' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'A custom-made cover that protects a damaged tooth while restoring its natural look.' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('general-dentistry') }}">General Dentistry</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Dental Crowns' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO -->
  <section class="features features--left section-tight-top">
    <div class="intro-split-row">
      <div class="intro-photo-col">
        <img src="{{ asset('uploads/page/dental-crown.jpg') }}" alt="Dental Crowns at Studio Dentale">
      </div>
      <div class="intro-text-col">
        <p class="intro-eyebrow">General Dentistry</p>
        <h2 class="intro-heading-36">Dental Crowns at Studio Dentale</h2>
        <p class="intro-copy">Dental crowns are tooth-shaped covers placed over a decayed or damaged tooth to restore its shape, size, and function. They're made from a range of materials — metals, porcelain, resin, and ceramics — and generally need only routine oral hygiene to last.</p>
        <p class="intro-copy">Crowns help secure a decayed tooth and restore both function and aesthetics — preventing a tooth from breaking, replacing a filling that's grown too large, capping an implant, strengthening a tooth after root canal treatment, or covering a stained or misshapen tooth.</p>
      </div>
    </div>
  </section>
  <!-- PRICING -->
  <section class="features features--pricing features--white">
    <p class="journey-eyebrow text-center">Transparent Pricing</p>
    <h2>Dental Crown Fees</h2>
    <div class="pricing-list">
      <div class="pricing-row"><span class="name">Metal Crown</span><span class="dots"></span><span class="price">NPR 12,000/-</span></div>
      <div class="pricing-row"><span class="name">PFM Crown</span><span class="dots"></span><span class="price">NPR 13,500/-</span></div>
      <div class="pricing-row"><span class="name">Ceramage Crown</span><span class="dots"></span><span class="price">NPR 13,500/-</span></div>
      <div class="pricing-row"><span class="name">Single Visit E-max Crown</span><span class="dots"></span><span class="price">NPR 30,000/-</span></div>
      <div class="pricing-row"><span class="name">Single Visit Zirconia Crown</span><span class="dots"></span><span class="price">NPR 35,000/-</span></div>
      <div class="pricing-row"><span class="name">Regular E-max Crown</span><span class="dots"></span><span class="price">NPR 25,000/-</span></div>
      <div class="pricing-row"><span class="name">Empress Crown</span><span class="dots"></span><span class="price">NPR 28,000/-</span></div>
      <div class="pricing-row"><span class="name">Basic Zirconia Crown</span><span class="dots"></span><span class="price">NPR 25,000/-</span></div>
      <div class="pricing-row"><span class="name">Classic Zirconia Crown</span><span class="dots"></span><span class="price">NPR 30,000/-</span></div>
      <div class="pricing-row"><span class="name">Premium Zirconia Crown</span><span class="dots"></span><span class="price">NPR 35,000/-</span></div>
      <div class="pricing-row"><span class="name">Temporary Crown</span><span class="dots"></span><span class="price">Ranges from NPR 2,500 to NPR 5,500/-</span></div>
    </div>
  </section>

  <!-- MEDIVISION WEBPACK VIDEO SECTION -->
  <section class="webpack-video-section">
    <div class="webpack-video-container">
      <iframe src="https://webpak.medivision.co.uk/container?id=348" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="Dental Crowns Video Guide"></iframe>
    </div>
  </section>

  <!-- WHY CHOOSE -->
  <section class="features features--white">
    <h2>Types of Dental Crowns</h2>
    <p class="section-lead-720-top">The right material depends on the tooth's position and your priorities for strength and appearance.</p>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Metal Crowns</h3>
        <p>Strong and durable, ideal for molars where appearance matters less.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg></div>
        <h3>Porcelain-Fused-to-Metal</h3>
        <p>Combines metal strength with a porcelain surface that matches your teeth.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Zirconia Crowns</h3>
        <p>A strong, natural tooth-like finish — our most advanced crown material.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Same-Day Options</h3>
        <p>Certain crowns, like Zirconia, can be made and placed in a single visit.</p>
      </div>
    </div>
  </section>

  <!-- WHO CAN BENEFIT -->
  <section class="features features--white">
    <div class="benefit-panel">
      <div class="benefit-panel-text">
        <h2>Who Can Benefit from Dental Crowns?</h2>
        <p class="lead">A well-placed crown restores strength, shape, and function to a compromised tooth. Ideal for:</p>
        <ul class="benefit-checklist">
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Teeth at risk of breaking from injury or decay</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Teeth that have had root canal treatment</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Teeth that are stained, misshapen, or worn</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Capping an implant to complete a restoration</li>
        </ul>
      </div>
      <div class="benefit-panel-photo"><img src="{{ asset('assets/images/crowns-benefit.webp') }}" alt="Dentist performing dental crowns procedure"></div>
    </div>
  </section>

  <!-- WHAT TO EXPECT -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Clinical Journey</p>
    <h2>What to Expect During Treatment</h2>
    <div class="journey-grid">
      <div class="journey-step">
        <div class="num">01</div>
        <h3>Assessment</h3>
        <p>We evaluate the tooth and discuss the best crown material for your case.</p>
      </div>
      <div class="journey-step">
        <div class="num">02</div>
        <h3>Preparation</h3>
        <p>The tooth is reshaped to accommodate the crown.</p>
      </div>
      <div class="journey-step">
        <div class="num">03</div>
        <h3>Custom Fabrication</h3>
        <p>Your crown is crafted to match the shape, shade, and fit of your natural teeth.</p>
      </div>
      <div class="journey-step">
        <div class="num">04</div>
        <h3>Placement</h3>
        <p>The finished crown is fitted and permanently bonded in place.</p>
      </div>
    </div>
  </section>

  <!-- SMILE TRANSFORMATIONS -->
  @include('frontend.partials.smile-transformations-section')

  <!-- CASE STUDY -->
  <section class="features features--white">
    <div class="case-study">
      <div class="case-study-photo"><img src="{{ asset('assets/images/case-crowns.webp') }}" alt="Patient case study"></div>
      <div class="case-study-text">
        <p class="case-study-eyebrow">Case Study</p>
        <blockquote>"A good crown should be strong enough to trust and natural enough to forget it's there."</blockquote>
        <p>Recent advances mean dental crowns can look precisely like natural teeth — even metal crowns, used mainly on molars, are rarely visible.</p>
        <p>Patients consistently find that with proper care, a well-placed crown becomes indistinguishable from their natural teeth in daily life.</p>
      </div>
    </div>
  </section>

  <!-- AFTERCARE GUIDE -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Aftercare Guide</p>
    <h2>Do's and Don'ts for Your Dental Crown</h2>
    <p class="section-lead-720-top">A little extra care keeps your crown looking and working its best.</p>
    <div class="features-grid features-grid--tight-20">
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-1.svg') }}" alt="coffee or tee cup icon"></div>
        <p class="text-14">Do maintain great oral hygiene through brushing, rinsing, and flossing.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-2.svg') }}" alt="toothbrush icon"></div>
        <p class="text-14">Do ask about a mouth guard if you grind or clench your teeth at night.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-3.svg') }}" alt="calcium-rich and fresh foods icon"></div>
        <p class="text-14">Do visit your dentist regularly to keep your oral health in check.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-4.svg') }}" alt="brushing and flossing icon"></div>
        <p class="text-14">Don't use your teeth to open bottles or hold pins.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-5.svg') }}" alt="Smoking and tobacco warning icon"></div>
        <p class="text-14">Don't chew on ice, hard candy, or bite your nails.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-6.svg') }}" alt="dental-checkup calendar icon"></div>
        <p class="text-14">Avoid sticky food that can pull at your crown.</p>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Common questions about dental crowns.</p>
    <div class="faq-list">
      @forelse($post->faqs as $faq)
      <div class="faq-item @if($loop->first) is-open @endif">
        <button class="faq-question" type="button">{{ $faq->question }}<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>{{ $faq->answer }}</p></div>
      </div>
      @empty
      <div class="faq-item is-open">
        <button class="faq-question" type="button">How long does a dental crown last?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Depending on damage severity, material, and oral hygiene, a crown can last anywhere from 5 to 15 years.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Do dental crowns hurt?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>No — there can be slight discomfort in the gums for a few days after placement, which subsides on its own.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Does one need a crown after root canal treatment?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>It depends on the severity of tooth damage, but a crown after RCT is usually advisable to provide durability and endurance to the tooth.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Do dental crowns look natural?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Yes — modern crown materials are designed to look precisely like your natural teeth.</p></div>
      </div>
      @endforelse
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

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'dc', 'dark' => true, 'selectedService' => 'restorative'])
    </div>
  </section>

@endsection
