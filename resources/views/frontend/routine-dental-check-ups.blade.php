@extends('layouts.app')

@section('content')

  {{--
    Dedicated template for the Routine Dental Check-Ups treatment-detail page, ported from
    studiodentaleorg-content.docx. Follows teeth-whitening.blade.php's exact
    section structure/CSS classes — each treatment page has its own template
    file rather than sharing one generic layout. FAQ section is DB-driven
    via the FAQ module (Post::faqs()) instead of hardcoded per page.
  --}}

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('uploads/page/76c4f0eb-Routine-dental-checkup-banner.jpg') }}); --hero-bg-mobile:url({{ asset('uploads/page/76c4f0eb-Routine-dental-checkup-banner.jpg') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Prevention Starts With a Routine Check-Up' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'A thorough, twice-yearly examination that catches problems while they\'re still small and easy to treat.' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('preventive-treatments') }}">Preventive Treatments</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Routine Dental Check-Ups' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO -->
  <section class="features features--left section-tight-top">
    <div class="intro-split-row">
      <div class="intro-photo-col">
        <img src="{{ asset('uploads/page/routine-check-up.jpg') }}" alt="Routine Dental Check-Ups at Studio Dentale">
      </div>
      <div class="intro-text-col">
        <p class="intro-eyebrow">Preventive Treatments</p>
        <h2 class="intro-heading-36">Routine Dental Check-Ups at Studio Dentale</h2>
        <p class="intro-copy">As hard as you might try, it isn't always possible to clean every nook and corner of your mouth. Routine dental examinations matter because they help keep your teeth and gums healthy — you should have a standard dental visit at regular intervals, or as recommended by your dentist.</p>
        <p class="intro-copy">During your visit, our dentist checks for early tooth decay, early signs of gum disease, signs of oral cancer, oral signs of systemic health issues, hidden cavities, and your everyday oral hygiene habits.</p>
      </div>
    </div>
  </section>
  <!-- PRICING -->
  <section class="features features--pricing features--white">
    <p class="journey-eyebrow text-center">Transparent Pricing</p>
    <h2>Routine Check-Up Fees</h2>
    <div class="pricing-list">
      <div class="pricing-row"><span class="name">Registration + Checkup + Treatment Plan</span><span class="dots"></span><span class="price">NPR 800/-</span></div>
      <div class="pricing-row"><span class="name">RVG / X-ray</span><span class="dots"></span><span class="price">Ranges around NPR 500/-</span></div>
      <div class="pricing-row"><span class="name">OPG</span><span class="dots"></span><span class="price">NPR 1,500/-</span></div>
      <div class="pricing-row"><span class="name">Lateral Ceph</span><span class="dots"></span><span class="price">NPR 1,200/-</span></div>
      <div class="pricing-row"><span class="name">Ceph + OPG</span><span class="dots"></span><span class="price">NPR 1,950/-</span></div>
    </div>
  </section>
  <!-- MEDIVISION WEBPACK VIDEO SECTION -->
  <section class="webpack-video-section">
    <div class="webpack-video-container">
      <iframe src="https://webpak.medivision.co.uk/container?id=373" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="Dental Implants Video Guide"></iframe>
    </div>
  </section>

  <!-- WHY CHOOSE -->
  <section class="features features--white">
    <h2>What Happens at Your Routine Dental Visit?</h2>
    <p class="section-lead-720-top">A routine check-up at Studio Dentale involves a 35-point checklist covering both inside the mouth and externally on the face, split into two parts — the check-up (assessment) and the cleaning (oral prophylaxis).</p>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Cavity &amp; Plaque Check</h3>
        <p>Dental X-rays where needed, plus a check for plaque and tartar buildup on every surface.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 21s-7-4.5-9.5-9A5.5 5.5 0 0 1 12 6a5.5 5.5 0 0 1 9.5 6c-2.5 4.5-9.5 9-9.5 9z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Gum Health Assessment</h3>
        <p>A special device measures the space between teeth and gums to catch early gum disease.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg></div>
        <h3>Full Head &amp; Neck Screening</h3>
        <p>Tongue, throat, face, head, and neck are checked for swelling, redness, or signs of concern.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M12 7v5l3.5 2" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Twice-a-Year Rhythm</h3>
        <p>Regular six-monthly visits are essential to keep dental disease at bay and maintain hygiene.</p>
      </div>
    </div>
  </section>

  <!-- WHO CAN BENEFIT -->
  <section class="features features--white">
    <div class="benefit-panel">
      <div class="benefit-panel-text">
        <h2>Who Can Benefit from Routine Dental Check-Ups?</h2>
        <p class="lead">Routine check-ups are ideal for anyone who wants to catch problems early and keep long-term dental costs down. It is especially valuable for:</p>
        <ul class="benefit-checklist">
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Patients who haven't had a dental visit in the last 6 months</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Anyone wanting early detection of cavities or gum disease</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Patients on medication that can affect oral health</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Families wanting a consistent oral health routine for children and adults alike</li>
        </ul>
      </div>
      <div class="benefit-panel-photo"><img src="{{ asset('assets/images/preventive-preview.webp') }}" alt="Dentist performing routine dental check-ups procedure"></div>
    </div>
  </section>

  <!-- WHAT TO EXPECT -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Clinical Journey</p>
    <h2>What to Expect During Treatment</h2>
    <div class="journey-grid">
      <div class="journey-step">
        <div class="num">01</div>
        <h3>Examination</h3>
        <p>Our dentist checks your general oral wellbeing for cavities, plaque, tartar, and any pain or discomfort.</p>
      </div>
      <div class="journey-step">
        <div class="num">02</div>
        <h3>Gum Assessment</h3>
        <p>Gum pockets are measured to check for early signs of gum disease.</p>
      </div>
      <div class="journey-step">
        <div class="num">03</div>
        <h3>Cleaning</h3>
        <p>Any plaque and tartar buildup is removed, and teeth may be polished.</p>
      </div>
      <div class="journey-step">
        <div class="num">04</div>
        <h3>Guidance</h3>
        <p>You'll receive personalised advice on brushing, flossing, and diet to protect your results.</p>
      </div>
    </div>
  </section>

  <!-- SMILE TRANSFORMATIONS -->
  @include('frontend.partials.smile-transformations-section')

  <!-- CASE STUDY -->
  <section class="features features--white">
    <div class="case-study">
      <div class="case-study-photo"><img src="{{ asset('assets/images/case-routine.webp') }}" alt="Patient case study"></div>
      <div class="case-study-text">
        <p class="case-study-eyebrow">Case Study</p>
        <blockquote>"Twice-a-year check-ups are essential to keep dental diseases at bay and maintain your hygiene."</blockquote>
        <p>There are two parts to a standard dental visit at Studio Dentale: the examination and the cleaning.</p>
        <p>During the examination, our dental expert checks your general oral wellbeing for any pain and discomfort. During the cleaning, plaque and tartar buildup is removed and your teeth may be polished.</p>
      </div>
    </div>
  </section>

  <!-- AFTERCARE GUIDE -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Aftercare Guide</p>
    <h2>Oral Hygiene Practices for Home</h2>
    <p class="section-lead-720-top">Plaque is continually developing on your teeth — here's how to manage it between visits.</p>
    <div class="features-grid features-grid--tight-20">
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-1.svg') }}" alt="coffee or tee cup icon"></div>
        <p class="text-14">Clean your teeth twice a day using a fluoridated toothpaste.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-2.svg') }}" alt="toothbrush icon"></div>
        <p class="text-14">Floss every day to reach between your teeth.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-3.svg') }}" alt="calcium-rich and fresh foods icon"></div>
        <p class="text-14">Use a mouthwash to help control plaque.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-4.svg') }}" alt="brushing and flossing icon"></div>
        <p class="text-14">Watch out for bad breath and any bleeding gums, and mention them early.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-5.svg') }}" alt="Smoking and tobacco warning icon"></div>
        <p class="text-14">Keep a consistent brushing and flossing routine, morning and night.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-6.svg') }}" alt="dental-checkup calendar icon"></div>
        <p class="text-14">Book your next routine check-up every 6 months.</p>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Common questions about our routine dental check-ups.</p>
    <div class="faq-list">
      @forelse($post->faqs as $faq)
      <div class="faq-item @if($loop->first) is-open @endif">
        <button class="faq-question" type="button">{{ $faq->question }}<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>{{ $faq->answer }}</p></div>
      </div>
      @empty
      <div class="faq-item is-open">
        <button class="faq-question" type="button">How often should I get a dental check-up?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Most patients should visit every six months, or as recommended by their dentist based on their individual oral health.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Is a routine check-up painful?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>No — a routine examination and cleaning is non-invasive and generally comfortable, with only mild sensitivity possible during cleaning.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">What happens if a problem is found?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Our dentist will explain the finding and walk you through a personalised treatment plan before any further treatment begins.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Do children need routine check-ups too?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Yes — regular check-ups from an early age help build good habits and catch developmental issues early.</p></div>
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

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'rdcu', 'dark' => true, 'selectedService' => 'preventive'])
    </div>
  </section>

@endsection
