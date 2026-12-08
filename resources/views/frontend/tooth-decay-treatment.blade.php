@extends('layouts.app')

@section('content')

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('assets/images/tooth-decay-banner.webp') }}); --hero-bg-mobile:url({{ asset('assets/images/tooth-decay-banner.webp') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Pediatric Cavity Care' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'Minimally invasive, painless treatments to repair childhood tooth decay and preserve baby teeth.' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('pediatric-dentistry') }}">Pediatric Treatments</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Tooth Decay Treatment' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO -->
  <section class="features features--left section-tight-top">
    <div class="intro-split-row">
      <div class="intro-photo-col">
        <img src="{{ asset('assets/images/tooth-decay-intro.webp') }}" alt="White Fillings at Studio Dentale">
          <div class="intro-floating-badge">
          <p class="intro-floating-badge-title">Pediatric Cavity Care</p>
          <p class="intro-floating-badge-subtitle">Painless Cavity Care</p>
        </div>
      </div>
      <div class="intro-text-col">
        <p class="intro-eyebrow">Pediatric Treatments</p>
        <h2 class="intro-heading-36">White Fillings at Studio Dentale</h2>
        <p class="intro-copy">Dental fillings "fill in" areas of your tooth that have been damaged or broken, ensuring the damage doesn't spread further and restoring oral health, bite, and reducing the chance of infection.</p>
        <p class="intro-copy">White fillings are tooth-coloured materials placed after the decayed part of the tooth is removed. They blend in seamlessly with the colour and lustre of your natural tooth — you'll be surprised how hard it is to tell the restored tooth apart from the rest.</p>
      </div>
    </div>
  </section>

  <!-- PRICING -->
  <section class="features features--pricing features--white">
    <p class="journey-eyebrow text-center">Transparent Pricing</p>
    <h2>White Filling Fees</h2>
    <div class="pricing-list">
      <div class="pricing-row"><span class="name">Composite Restoration Type A: Class I</span><span class="dots"></span><span class="price">NPR 4,000/-</span></div>
      <div class="pricing-row"><span class="name">Composite Restoration Type A: Class II</span><span class="dots"></span><span class="price">NPR 4,800/-</span></div>
      <div class="pricing-row"><span class="name">Composite Restoration Type A: Class III</span><span class="dots"></span><span class="price">NPR 5,500/-</span></div>
      <div class="pricing-row"><span class="name">Composite Restoration Type A: Class IV</span><span class="dots"></span><span class="price">NPR 7,000/-</span></div>
      <div class="pricing-row"><span class="name">GIC Restoration: Class I</span><span class="dots"></span><span class="price">NPR 3,000/-</span></div>
      <div class="pricing-row"><span class="name">GIC Restoration: Class II</span><span class="dots"></span><span class="price">NPR 3,500/-</span></div>
      <div class="pricing-row"><span class="name">GIC Restoration: Cervical Abrasion</span><span class="dots"></span><span class="price">NPR 3,000/-</span></div>
    </div>
  </section>
  <!-- MEDIVISION WEBPACK VIDEO SECTION -->
  <section class="webpack-video-section">
    <div class="webpack-video-container">
      <iframe src="https://webpak.medivision.co.uk/container?id=241" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="Dental Implants Video Guide"></iframe>
    </div>
  </section>
  <!-- WHY CHOOSE -->
  <section class="features features--white">
    <h2>Why Choose White Fillings?</h2>
    <p class="section-lead-720-top">Tooth-coloured fillings are the number one choice of both dentists and patients, for good reason.</p>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 21s-7-4.5-9.5-9A5.5 5.5 0 0 1 12 6a5.5 5.5 0 0 1 9.5 6c-2.5 4.5-9.5 9-9.5 9z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Lower Sensitivity Risk</h3>
        <p>Resin doesn't transfer heat as quickly as metal fillings, reducing sensitivity to hot food.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Biocompatible &amp; Safe</h3>
        <p>Free from the metals and mercury traces found in amalgam fillings.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>More Stable</h3>
        <p>Doesn't expand or contract with temperature changes, meaning less wear over time.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg></div>
        <h3>Natural-Looking Finish</h3>
        <p>Shade-matched to your teeth for a seamless, cosmetic result.</p>
      </div>
    </div>
  </section>

  <!-- WHO CAN BENEFIT -->
  <section class="features features--white">
    <div class="benefit-panel">
      <div class="benefit-panel-text">
        <h2>Who Can Benefit from White Fillings?</h2>
        <p class="lead">White fillings are an affordable, minimally invasive restorative option, ideal for:</p>
        <ul class="benefit-checklist">
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Patients with a decayed or broken tooth needing repair</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Anyone wanting to replace old, visible silver amalgam fillings</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Patients who want a natural-looking, tooth-coloured result</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Cases where minimal tooth structure removal is preferred</li>
        </ul>
      </div>
      <div class="benefit-panel-photo"><img src="{{ asset('assets/images/case-coloured.webp') }}" alt="Dentist performing white fillings procedure"></div>
    </div>
  </section>

  <!-- WHAT TO EXPECT -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Clinical Journey</p>
    <h2>What to Expect During Treatment</h2>
    <div class="journey-grid">
      <div class="journey-step">
        <div class="num">01</div>
        <h3>Preparation</h3>
        <p>The damaged part of the tooth is cleaned and removed.</p>
      </div>
      <div class="journey-step">
        <div class="num">02</div>
        <h3>Etching</h3>
        <p>A special etching compound creates small pores on the enamel for a strong bond.</p>
      </div>
      <div class="journey-step">
        <div class="num">03</div>
        <h3>Filling Placed</h3>
        <p>The white filling is artfully molded to rebuild the tooth's original shape.</p>
      </div>
      <div class="journey-step">
        <div class="num">04</div>
        <h3>Light Cured</h3>
        <p>A special blue light sets the filling in place, completing the restoration.</p>
      </div>
    </div>
  </section>

  <!-- SMILE TRANSFORMATIONS -->
  @include('frontend.partials.smile-transformations-section')

  <!-- CASE STUDY -->
  <section class="features features--white">
    <div class="case-study">
      <div class="case-study-photo"><img src="{{ asset('assets/images/case-fillings.webp') }}" alt="Patient case study"></div>
      <div class="case-study-text">
        <p class="case-study-eyebrow">Case Study</p>
        <blockquote>"One can't help getting older, but one doesn't have to look it."</blockquote>
        <p>When this patient visited Studio Dentale, only his front teeth were giving away his age, and he wanted to change that.</p>
        <p>After a detailed treatment plan, tooth-coloured composite white fillings were placed — and he was thrilled to finally smile without any hesitation.</p>
      </div>
    </div>
  </section>

  <!-- AFTERCARE GUIDE -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Aftercare Guide</p>
    <h2>Steps for Maintaining Your Pediatric Fillings</h2>
    <p class="section-lead-720-top">Taken care of properly, white fillings can last for several years.</p>
    <div class="features-grid features-grid--tight-20">
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-1.svg') }}" alt="coffee or tee cup icon"></div>
        <p class="text-14">Pay attention to the food you consume — hard items can chip or wear fillings prematurely.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-3.svg') }}" alt="calcium-rich and fresh foods icon"></div>
        <p class="text-14">Cut down on sugary foods to protect both fillings and natural teeth.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-2.svg') }}" alt="toothbrush icon"></div>
        <p class="text-14">Follow good oral hygiene practices to extend the life of your fillings.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-6.svg') }}" alt="dental-checkup calendar icon"></div>
        <p class="text-14">Book routine dental cleaning twice a year.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-6.svg') }}" alt="dental-checkup calendar icon"></div>
        <p class="text-14">Visit your dentist for an annual exam to check for wear or new cavities.</p>
      </div>
    </div>
  </section>
  <!-- FAQ -->
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Common questions about white fillings.</p>
    <div class="faq-list">
      @forelse($post->faqs as $faq)
      <div class="faq-item @if($loop->first) is-open @endif">
        <button class="faq-question" type="button">{{ $faq->question }}<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>{{ $faq->answer }}</p></div>
      </div>
      @empty
      <div class="faq-item is-open">
        <button class="faq-question" type="button">Why are white fillings better?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>White fillings closely resemble your natural teeth and are biocompatible, unlike silver amalgam fillings which can be more noticeable and contain trace metals.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Is it worth replacing my amalgam fillings with white ones?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Our dentist can examine your existing fillings and advise whether replacement makes sense for you.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">What are white fillings made of?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>A mix of glass, resin, and other biocompatible ingredients that strengthen and hold the filling in place.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">What are the alternatives to fillings?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Inlays and onlays are alternatives that require more tooth structure removal; veneers may be used for front teeth instead.</p></div>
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

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'wf', 'dark' => true, 'selectedService' => 'preventive'])
    </div>
  </section>

@endsection