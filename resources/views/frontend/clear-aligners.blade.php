@extends('layouts.app')

@section('content')

  {{--
    Dedicated template for the Clear Aligners treatment-detail page, ported from
    studiodentaleorg-content.docx. Follows teeth-whitening.blade.php's exact
    section structure/CSS classes — each treatment page has its own template
    file rather than sharing one generic layout. FAQ section is DB-driven
    via the FAQ module (Post::faqs()) instead of hardcoded per page.
  --}}

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('uploads/page/3f148ecf-clear-aligners-banner.jpg') }}); --hero-bg-mobile:url({{ asset('uploads/page/3f148ecf-clear-aligners-banner.jpg') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Straighten Your Teeth, Virtually Invisible' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'Custom-made transparent trays that move your teeth comfortably and discreetly.' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('orthodontics') }}">Orthodontics</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Clear Aligners / Invisible Braces' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO -->
  <section class="features features--left section-tight-top">
    <div class="intro-split-row">
      <div class="intro-photo-col">
        <img src="{{ asset('uploads/page/aligners.jpg') }}" alt="Clear Aligners at Studio Dentale">
      </div>
      <div class="intro-text-col">
        <p class="intro-eyebrow">Orthodontics</p>
        <h2 class="intro-heading-36">Clear Aligners / Invisible Braces at Studio Dentale</h2>
        <p class="intro-copy">Braces aren't for everyone — not everyone is comfortable compromising their look for the time it takes to complete treatment. Clear Aligners (Invisalign) are a boon for adults and teens who wish to undergo orthodontic treatment discreetly.</p>
        <p class="intro-copy">Clear aligners are custom-made transparent trays that gently move your teeth into their ideal position. The trays are digitally designed for each patient, so you can visualise the end result even before starting treatment.</p>
      </div>
    </div>
  </section>

  <!-- PRICING -->
  <section class="features features--pricing features--white">
    <p class="journey-eyebrow text-center">Transparent Pricing</p>
    <h2>Clear Aligners / Invisible Braces Fees</h2>
    <div class="pricing-list">
      <div class="pricing-row"><span class="name">Clear Aligner Treatment</span><span class="dots"></span><span class="price">Ranges from NPR 1,50,000 to NPR 5,00,000/-</span></div>
    </div>
  </section>

  <!-- MEDIVISION WEBPACK VIDEO SECTION -->
  <section class="webpack-video-section">
    <div class="webpack-video-container">
      <iframe src="https://webpak.medivision.co.uk/container?id=316" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="Clear Aligners Video Guide"></iframe>
    </div>
  </section>

  <!-- WHY CHOOSE -->
  <section class="features features--white">
    <h2>Why Choose Clear Aligners?</h2>
    <p class="section-lead-720-top">Clear aligners exert small, continuous forces on your teeth — removable, transparent, and comfortable to wear.</p>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Nearly Invisible</h3>
        <p>Nobody will notice you're undergoing orthodontic treatment.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 21s-7-4.5-9.5-9A5.5 5.5 0 0 1 12 6a5.5 5.5 0 0 1 9.5 6c-2.5 4.5-9.5 9-9.5 9z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Removable &amp; Comfortable</h3>
        <p>No constraints on eating or drinking, and no issue with speech.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Easier Hygiene</h3>
        <p>Removing them for meals makes brushing and flossing simple.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Predictable Results</h3>
        <p>Digitally planned so you can preview the outcome before you start.</p>
      </div>
    </div>
  </section>

  <!-- WHO CAN BENEFIT -->
  <section class="features features--white">
    <div class="benefit-panel">
      <div class="benefit-panel-text">
        <h2>Who Can Benefit from Clear Aligners?</h2>
        <p class="lead">Benefits of clear aligners include:</p>
        <ul class="benefit-checklist">
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Comfortable to wear</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> No dietary restrictions since they're removable</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> No chance of dental cavities forming under brackets, unlike traditional braces</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Relatively less treatment time with predictable results</li>
        </ul>
      </div>
      <div class="benefit-panel-photo"><img src="{{ asset('assets/images/orthodontics-preview.webp') }}" alt="Dentist performing clear aligners procedure"></div>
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
        <p>Photographs and scans determine if clear aligners are the right option for you.</p>
      </div>
      <div class="journey-step">
        <div class="num">02</div>
        <h3>3D Planning</h3>
        <p>A 3D model is created from your scans so you can preview the end result digitally.</p>
      </div>
      <div class="journey-step">
        <div class="num">03</div>
        <h3>Custom Trays</h3>
        <p>Your personalised sequence of clear aligners is fabricated.</p>
      </div>
      <div class="journey-step">
        <div class="num">04</div>
        <h3>Ongoing Adjustment</h3>
        <p>You'll switch trays on schedule as your teeth gradually move into position.</p>
      </div>
    </div>
  </section>

  <!-- SMILE TRANSFORMATIONS -->
  @include('frontend.partials.smile-transformations-section')

  <!-- CASE STUDY -->
  <section class="features features--white">
    <div class="case-study">
      <div class="case-study-photo"><img src="{{ asset('assets/images/case-aligners.webp') }}" alt="Patient case study"></div>
      <div class="case-study-text">
        <p class="case-study-eyebrow">Case Study</p>
        <blockquote>"Age is just a number when it comes to getting your smile aligned."</blockquote>
        <p>Clear aligners have made orthodontic treatment accessible for adults who want results without the visibility of traditional braces.</p>
        <p>Patients consistently report being able to continue their normal routines — work, social events, and photos — throughout treatment.</p>
      </div>
    </div>
  </section>

  <!-- AFTERCARE GUIDE -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Aftercare Guide</p>
    <h2>Care Instructions for Clear Aligners</h2>
    <p class="section-lead-720-top">Follow these instructions to get the best results from your treatment.</p>
    <div class="features-grid features-grid--tight-20">
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-1.svg') }}" alt="coffee or tee cup icon"></div>
        <p class="text-14">Wear your aligners for 20-22 hours a day as instructed by your dentist.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-2.svg') }}" alt="toothbrush icon"></div>
        <p class="text-14">Wash your hands thoroughly with soap and water before handling aligners.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-3.svg') }}" alt="calcium-rich and fresh foods icon"></div>
        <p class="text-14">Handle only one aligner at a time.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-4.svg') }}" alt="brushing and flossing icon"></div>
        <p class="text-14">Rinse your aligners each time you remove or re-wear them.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-5.svg') }}" alt="Smoking and tobacco warning icon"></div>
        <p class="text-14">Make sure aligners are properly seated before final placement — don't bite them into place.</p>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Common questions about clear aligners.</p>
    <div class="faq-list">
      @forelse($post->faqs as $faq)
      <div class="faq-item @if($loop->first) is-open @endif">
        <button class="faq-question" type="button">{{ $faq->question }}<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>{{ $faq->answer }}</p></div>
      </div>
      @empty
      <div class="faq-item is-open">
        <button class="faq-question" type="button">Who is eligible for clear aligners?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Eligibility depends on the severity of your case and your age — usually available to adults or children above 13, following a diagnostic assessment.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">How do clear aligners work?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>After assessment and scans, a 3D model and custom tray sequence are created. The aligners exert continuous, gentle pressure to move your teeth into the desired position.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Is the treatment faster than traditional braces?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>In most cases, yes — clear aligner treatment is often completed faster than treatment with traditional braces.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">What happens if I don't wear my aligners for a day?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Teeth can start shifting back toward their original position, so it's important to wear aligners 20-22 hours a day for results on schedule.</p></div>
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

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'ca', 'dark' => true, 'selectedService' => 'orthodontics'])
    </div>
  </section>

@endsection
