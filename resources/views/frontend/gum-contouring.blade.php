@extends('layouts.app')

@section('content')

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('assets/images/contouring-banner.webp') }}); --hero-bg-mobile:url({{ asset('assets/images/contouring-banner.webp') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Create Better Balance Between Your Gums and Smile' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'A precise, cosmetic reshaping procedure for a gummy smile or uneven gum line.' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('cosmetic-dentistry') }}">Cosmetic Dentistry</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Gum Contouring' }}</span>
      </nav>
    </div>
  </section>
  <!-- INTRO -->
  <section class="features features--left section-tight-top">
    <div class="intro-split-row">
      <div class="intro-photo-col">
        <img src="{{ asset('uploads/page/gum-contouring.jpg') }}" alt="Gum Contouring at Studio Dentale">
      </div>
      <div class="intro-text-col">
        <p class="intro-eyebrow">Cosmetic Dentistry</p>
        <h2 class="intro-heading-36">Gum Contouring at Studio Dentale</h2>
        <p class="intro-copy">Every person has a unique gum line — some high, some low. If your gummy smile has been bothering you, gum contouring and shaping can help reshape your gum line.</p>
        <p class="intro-copy">Gum contouring is a procedure that helps reshape your gums and resculpt your smile. Excess gum tissue is removed and restored at a higher point — and if recession is causing sensitivity, gum surgery can help cover exposed tooth surfaces too.</p>
      </div>
    </div>
  </section>

  <!-- PRICING -->
  <section class="features features--pricing features--white">
    <p class="journey-eyebrow text-center">Transparent Pricing</p>
    <h2>Gum Contouring Fees</h2>
    <div class="pricing-list">
      <div class="pricing-row"><span class="name">Gum Contouring</span><span class="dots"></span><span class="price">Ranges from NPR 5,500 to NPR 14,000/-</span></div>
    </div>
  </section>

  <!-- MEDIVISION WEBPACK VIDEO SECTION -->
  <section class="webpack-video-section">
    <div class="webpack-video-container">
      <iframe src="https://webpak.medivision.co.uk/container?id=271" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="Dental Implants Video Guide"></iframe>
    </div>
  </section>

  <!-- WHY CHOOSE -->
  <section class="features features--white">
    <h2>Steps Involved in Gum Contouring</h2>
    <p class="section-lead-720-top">A specialist periodontist performs gum surgery in a single sitting, following these steps.</p>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Local Anaesthesia</h3>
        <p>The treatment area is numbed for a comfortable procedure.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M13 2L4 14h6l-1 8 9-12h-6l1-8z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Precise Reshaping</h3>
        <p>A soft-tissue blade or laser removes extra tissue and redesigns the gum line.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Tissue Grafting (if needed)</h3>
        <p>Tissue can be added from another part of the mouth to restructure the smile.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg></div>
        <h3>Single-Sitting Procedure</h3>
        <p>Most gum contouring is completed in one appointment.</p>
      </div>
    </div>
  </section>

  <!-- WHO CAN BENEFIT -->
  <section class="features features--white">
    <div class="benefit-panel">
      <div class="benefit-panel-text">
        <h2>Who Can Benefit from Gum Contouring?</h2>
        <p class="lead">Gum contouring is commonly chosen as a cosmetic procedure for a beautiful, healthy-looking smile. Ideal for patients with:</p>
        <ul class="benefit-checklist">
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> A gummy smile with excess visible gum tissue</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Exposed tooth roots causing sensitivity or pain</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> An uneven or asymmetrical gum line</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Discomfort eating hot or cold food due to gum recession</li>
        </ul>
      </div>
      <div class="benefit-panel-photo"><img src="{{ asset('assets/images/gum-contouring-benefit.webp') }}" alt="Dentist performing gum contouring procedure"></div>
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
        <p>Your gum line is evaluated to plan the exact reshaping needed.</p>
      </div>
      <div class="journey-step">
        <div class="num">02</div>
        <h3>Numbing</h3>
        <p>Local anaesthesia is delivered to the treatment area.</p>
      </div>
      <div class="journey-step">
        <div class="num">03</div>
        <h3>Reshaping</h3>
        <p>Excess tissue is removed or redesigned using a soft-tissue blade or laser.</p>
      </div>
      <div class="journey-step">
        <div class="num">04</div>
        <h3>Recovery Guidance</h3>
        <p>You'll receive aftercare advice to support healing over the following days.</p>
      </div>
    </div>
  </section>

  <!-- SMILE TRANSFORMATIONS -->
  @include('frontend.partials.smile-transformations-section')

  <!-- CASE STUDY -->
  <section class="features features--white">
    <div class="case-study">
      <div class="case-study-photo"><img src="{{ asset('assets/images/case-contouring.webp') }}" alt="Patient case study"></div>
      <div class="case-study-text">
        <p class="case-study-eyebrow">Case Study</p>
        <blockquote>"A confident smile starts with a balanced gum line."</blockquote>
        <p>Patients with a gummy smile often feel self-conscious, even when their teeth themselves are healthy and well cared for.</p>
        <p>Gum contouring reshapes the visible gum tissue to bring teeth and gums into better proportion, giving patients a smile they're proud to show.</p>
      </div>
    </div>
  </section>

  <!-- AFTERCARE GUIDE -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Aftercare Guide</p>
    <h2>Care Instructions After Gum Contouring</h2>
    <p class="section-lead-720-top">Following gum contouring, a little extra care goes a long way.</p>
    <div class="features-grid features-grid--tight-20">
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-1.svg') }}" alt="coffee or tee cup icon"></div>
        <p class="text-14">Expect some mild discomfort — over-the-counter pain medication can help.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-2.svg') }}" alt="toothbrush icon"></div>
        <p class="text-14">You may experience slight bleeding from the surgical site for the first 24 hours.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-3.svg') }}" alt="calcium-rich and fresh foods icon"></div>
        <p class="text-14">Avoid eating any hard food on the day of the procedure.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-4.svg') }}" alt="brushing and flossing icon"></div>
        <p class="text-14">Stick to soft, semi-solid food for the first 24 hours.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-5.svg') }}" alt="Smoking and tobacco warning icon"></div>
        <p class="text-14">Keep the treated area clean.</p>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Common questions about gum contouring.</p>
    <div class="faq-list">
      @forelse($post->faqs as $faq)
      <div class="faq-item @if($loop->first) is-open @endif">
        <button class="faq-question" type="button">{{ $faq->question }}<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>{{ $faq->answer }}</p></div>
      </div>
      @empty
      <div class="faq-item is-open">
        <button class="faq-question" type="button">Is gum contouring a painful procedure?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>You'll be given local anaesthetic beforehand. There can be slight discomfort afterwards, managed with pain medication and a cold compress.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">What is the recovery time from gum surgery?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Recovery typically ranges from a few days to 2 weeks, with tenderness gradually subsiding — avoid hard or spicy food during this time.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">When should one get gum contouring?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>If exposed roots are causing sensitivity or pain, or if a gummy smile is affecting your confidence, gum contouring can help.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">How much does it cost?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Gum contouring is a cosmetic procedure and pricing depends on the extent of the surgery — see the fees below for a general range.</p></div>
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

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'gc', 'dark' => true, 'selectedService' => 'cosmetic'])
    </div>
  </section>

@endsection
