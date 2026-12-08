@extends('layouts.app')

@section('content')

  {{--
    Dedicated template for the Laser-Assisted TMJ Treatment treatment-detail page, ported from
    studiodentaleorg-content.docx. Follows teeth-whitening.blade.php's exact
    section structure/CSS classes — each treatment page has its own template
    file rather than sharing one generic layout. FAQ section is DB-driven
    via the FAQ module (Post::faqs()) instead of hardcoded per page.
  --}}

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('uploads/page/654c8222-laser-assisted-tmj-treatment-banner.jpg') }}); --hero-bg-mobile:url({{ asset('uploads/page/654c8222-laser-assisted-tmj-treatment-banner.jpg') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Fast, Non-Invasive Relief for Jaw Joint Pain' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'Laser therapy that relieves TMJ pain and stiffness in just minutes per session.' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('laser-treatments') }}">Laser Treatments</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Laser-Assisted TMJ Treatment' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO -->
  <section class="features features--left section-tight-top">
    <div class="intro-split-row">
      <div class="intro-photo-col">
        <img src="{{ asset('uploads/page/laser-tmj-treatment.jpg') }}" alt="Laser-Assisted TMJ Treatment at Studio Dentale">
      </div>
      <div class="intro-text-col">
        <p class="intro-eyebrow">Laser Treatments</p>
        <h2 class="intro-heading-36">Laser-Assisted TMJ Treatment at Studio Dentale</h2>
        <p class="intro-copy">The temporomandibular joint (TMJ) connects your jawbone to your skull, working like a hinge to let you open and close your mouth. It's one of the most important joints in your face — and one of the most painful when something goes wrong.</p>
        <p class="intro-copy">TMJ disorders can cause pain during mouth opening, closing, and chewing. You don't have to suffer through it — we offer laser treatment specifically for TMJ problems.</p>
      </div>
    </div>
  </section>

    <!-- PRICING -->
  <section class="features features--pricing features--white">
    <p class="journey-eyebrow text-center">Transparent Pricing</p>
    <h2>Laser TMJ Treatment Fees</h2>
    <div class="pricing-list">
      <div class="pricing-row"><span class="name">Laser TMJ Treatment (per session)</span><span class="dots"></span><span class="price">Around NPR 2,500/-</span></div>
    </div>
  </section>

  <!-- WHY CHOOSE -->
  <section class="features features--white">
    <h2>How Does Laser Therapy Work?</h2>
    <p class="section-lead-720-top">A special laser handpiece delivers targeted, local heating to relieve pain and stiffness.</p>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M13 2L4 14h6l-1 8 9-12h-6l1-8z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Increases Circulation</h3>
        <p>Local heating temporarily improves blood flow to the joint area.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 21s-7-4.5-9.5-9A5.5 5.5 0 0 1 12 6a5.5 5.5 0 0 1 9.5 6c-2.5 4.5-9.5 9-9.5 9z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Relaxes Muscles</h3>
        <p>Helps ease tension in the muscles surrounding the joint.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M12 7v5l3.5 2" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Just 10 Minutes</h3>
        <p>Each session takes approximately 10 minutes per area treated.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Fast &amp; Convenient</h3>
        <p>Ideal even for people with busy schedules.</p>
      </div>
    </div>
  </section>

  <!-- WHO CAN BENEFIT -->
  <section class="features features--white">
    <div class="benefit-panel">
      <div class="benefit-panel-text">
        <h2>Who Can Benefit from Laser-Assisted TMJ Treatment?</h2>
        <p class="lead">Laser pain relief therapy for TMJ offers real advantages over other options:</p>
        <ul class="benefit-checklist">
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Non-invasive treatment</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Fast relief from pain and stiffness</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> No months of physical therapy required for results</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> No side effects, unlike some medications</li>
        </ul>
      </div>
      <div class="benefit-panel-photo"><img src="{{ asset('assets/images/tmj-benefti.webp') }}" alt="Dentist performing laser-assisted tmj treatment procedure"></div>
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
        <p>We identify the cause and severity of your TMJ symptoms.</p>
      </div>
      <div class="journey-step">
        <div class="num">02</div>
        <h3>Laser Application</h3>
        <p>The special handpiece delivers local heating to the joint area.</p>
      </div>
      <div class="journey-step">
        <div class="num">03</div>
        <h3>Relief</h3>
        <p>Blood circulation increases and muscles relax, easing pain and stiffness.</p>
      </div>
      <div class="journey-step">
        <div class="num">04</div>
        <h3>Follow-Up Sessions</h3>
        <p>Additional sessions are scheduled based on the severity of your case.</p>
      </div>
    </div>
  </section>

  <!-- SMILE TRANSFORMATIONS -->
  @include('frontend.partials.smile-transformations-section')

  <!-- CASE STUDY -->
  <section class="features features--white">
    <div class="case-study">
      <div class="case-study-photo"><img src="{{ asset('assets/images/case-tmj.webp') }}" alt="Patient case study"></div>
      <div class="case-study-text">
        <p class="case-study-eyebrow">Case Study</p>
        <blockquote>"You don't have to live with TMJ pain."</blockquote>
        <p>Patients dealing with jaw pain, clicking, or difficulty chewing often assume there's no quick solution.</p>
        <p>Laser-assisted TMJ treatment offers a fast, non-invasive alternative that many patients find brings noticeable relief after just a few sessions.</p>
      </div>
    </div>
  </section>

  <!-- AFTERCARE GUIDE -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Aftercare Guide</p>
    <h2>After Your TMJ Laser Session</h2>
    <p class="section-lead-720-top">Simple habits support lasting relief between sessions.</p>
    <div class="features-grid features-grid--tight-20">
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-1.svg') }}" alt="coffee or tee cup icon"></div>
        <p class="text-14">Avoid excessive jaw movement immediately after treatment, such as wide yawning.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-2.svg') }}" alt="toothbrush icon"></div>
        <p class="text-14">Stick to softer foods if your jaw feels tender after a session.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-3.svg') }}" alt="calcium-rich and fresh foods icon"></div>
        <p class="text-14">Manage stress where possible, as it can contribute to jaw clenching.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-4.svg') }}" alt="brushing and flossing icon"></div>
        <p class="text-14">Avoid chewing gum or hard foods that strain the joint.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-5.svg') }}" alt="Smoking and tobacco warning icon"></div>
        <p class="text-14">Attend follow-up sessions as recommended for lasting results.</p>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Common questions about laser-assisted TMJ treatment.</p>
    <div class="faq-list">
      @forelse($post->faqs as $faq)
      <div class="faq-item @if($loop->first) is-open @endif">
        <button class="faq-question" type="button">{{ $faq->question }}<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>{{ $faq->answer }}</p></div>
      </div>
      @empty
      <div class="faq-item is-open">
        <button class="faq-question" type="button">What causes TMJ pain?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Bruxism (teeth grinding), arthritis in the TMJ, acute trauma, stress, improper bite, or disc dislocation.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">What are the symptoms of TMJ problems?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Difficulty opening the mouth, pain near the TMJ, difficulty moving the jaw or chewing, swelling, and headaches.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">How long does a laser TMJ session take?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Approximately 10 minutes per area treated — fast and convenient even for a busy schedule.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">How many sessions will I need?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>The number of sessions depends on the severity of your TMJ problem, determined during your assessment.</p></div>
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

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'tmj', 'dark' => true, 'selectedService' => 'restorative'])
    </div>
  </section>

@endsection
