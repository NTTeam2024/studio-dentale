@extends('layouts.app')

@section('content')

  {{--
    Dedicated template for the Extraction &amp; Oral Surgery treatment-detail page, ported from
    studiodentaleorg-content.docx. Follows teeth-whitening.blade.php's exact
    section structure/CSS classes — each treatment page has its own template
    file rather than sharing one generic layout. FAQ section is DB-driven
    via the FAQ module (Post::faqs()) instead of hardcoded per page.
  --}}

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('uploads/page/95ad8d54-extraction-banner.jpg') }}); --hero-bg-mobile:url({{ asset('uploads/page/95ad8d54-extraction-banner.jpg') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Expert, Painless Tooth Removal When It\'s Needed Most' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'We try to save every tooth first — but when extraction is the best option, it\'s handled gently and expertly.' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('general-dentistry') }}">General Dentistry</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Extraction & Oral Surgery' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO -->
  <section class="features features--left section-tight-top">
    <div class="intro-split-row">
      <div class="intro-photo-col">
        <img src="{{ asset('uploads/page/extraction.jpg') }}" alt="Extraction &amp; Oral Surgery at Studio Dentale">
      </div>
      <div class="intro-text-col">
        <p class="intro-eyebrow">General Dentistry</p>
        <h2 class="intro-heading-36">Extraction &amp; Oral Surgery at Studio Dentale</h2>
        <p class="intro-copy">Losing a tooth is everyone's worry — but sometimes extraction is genuinely the best option. A tooth can be so severely damaged by decay, trauma, or gum disease that it's beyond repair.</p>
        <p class="intro-copy">We always try to save your tooth with every possible treatment option first. But when it truly can't be saved, or a tooth needs to be removed to make way for orthodontic treatment, we remove it expertly and with your comfort as the priority.</p>
      </div>
    </div>
  </section>
  
    <!-- PRICING -->
  <section class="features features--pricing features--white">
    <p class="journey-eyebrow text-center">Transparent Pricing</p>
    <h2>Extraction Fees</h2>
    <div class="pricing-list">
      <div class="pricing-row"><span class="name">Transalveolar Extraction: Type I</span><span class="dots"></span><span class="price">NPR 8,000/-</span></div>
      <div class="pricing-row"><span class="name">Transalveolar Extraction: Type II</span><span class="dots"></span><span class="price">NPR 8,500/-</span></div>
      <div class="pricing-row"><span class="name">Transalveolar Extraction: Type III</span><span class="dots"></span><span class="price">NPR 9,000/-</span></div>
      <div class="pricing-row"><span class="name">Surgical Extraction / Impaction Type I</span><span class="dots"></span><span class="price">NPR 10,000/-</span></div>
      <div class="pricing-row"><span class="name">Surgical Extraction / Impaction Type II</span><span class="dots"></span><span class="price">NPR 13,000/-</span></div>
      <div class="pricing-row"><span class="name">Surgical Extraction / Impaction Type III</span><span class="dots"></span><span class="price">NPR 14,000/-</span></div>
      <div class="pricing-row"><span class="name">Surgical Extraction / Impaction Type IV</span><span class="dots"></span><span class="price">NPR 19,000/-</span></div>
    </div>
  </section>

  <!-- MEDIVISION WEBPACK VIDEO SECTION -->
  <section class="webpack-video-section">
    <div class="webpack-video-container">
      <iframe src="https://webpak.medivision.co.uk/container?id=111" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="Dental Implants Video Guide"></iframe>
    </div>
  </section>
  <!-- WHY CHOOSE -->
  <section class="features features--white">
    <h2>When Might You Need an Extraction?</h2>
    <p class="section-lead-720-top">There are several situations where extraction is the recommended path forward.</p>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Severe Decay or Fracture</h3>
        <p>When a tooth is too damaged to repair with a filling or crown.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Wisdom Tooth Removal</h3>
        <p>Including impacted teeth that could pose a risk if infected.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Orthodontic Purposes</h3>
        <p>Sometimes needed to create space for braces or aligners.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg></div>
        <h3>Gum Disease</h3>
        <p>Severely affected teeth may need removal to protect overall oral health.</p>
      </div>
    </div>
  </section>

  <!-- WHO CAN BENEFIT -->
  <section class="features features--white">
    <div class="benefit-panel">
      <div class="benefit-panel-text">
        <h2>Who Can Benefit from Extraction &amp; Oral Surgery?</h2>
        <p class="lead">Extraction is recommended when a tooth is beyond repair. Common reasons include:</p>
        <ul class="benefit-checklist">
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Severely decayed, irreparable tooth</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Fractured tooth with a vertical fracture</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Advanced gum disease</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Wisdom tooth or impacted tooth removal</li>
        </ul>
      </div>
      <div class="benefit-panel-photo"><img src="{{ asset('assets/images/extraction-benefit.webp') }}" alt="Dentist performing extraction &amp; oral surgery procedure"></div>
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
        <p>We review your medical history, medications, and any allergies before the procedure.</p>
      </div>
      <div class="journey-step">
        <div class="num">02</div>
        <h3>Anaesthesia</h3>
        <p>The area is fully numbed, making the procedure painless.</p>
      </div>
      <div class="journey-step">
        <div class="num">03</div>
        <h3>Extraction</h3>
        <p>The tooth is carefully and gently removed.</p>
      </div>
      <div class="journey-step">
        <div class="num">04</div>
        <h3>Aftercare Guidance</h3>
        <p>You'll receive clear instructions to support fast, comfortable healing.</p>
      </div>
    </div>
  </section>

  <!-- SMILE TRANSFORMATIONS -->
  @include('frontend.partials.smile-transformations-section')

  <!-- CASE STUDY -->
  <section class="features features--white">
    <div class="case-study">
      <div class="case-study-photo"><img src="{{ asset('assets/images/case-extraction.webp') }}" alt="Patient case study"></div>
      <div class="case-study-text">
        <p class="case-study-eyebrow">Case Study</p>
        <blockquote>"A painless procedure, handled with care from start to finish."</blockquote>
        <p>Patients are often most anxious about the extraction itself — but with proper anaesthesia, the procedure is genuinely painless.</p>
        <p>Most patients are surprised at how straightforward recovery is when aftercare instructions are followed closely.</p>
      </div>
    </div>
  </section>

  <!-- AFTERCARE GUIDE -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Aftercare Guide</p>
    <h2>Care Instructions After Extraction</h2>
    <p class="section-lead-720-top">Following these steps closely supports fast, comfortable healing.</p>
    <div class="features-grid features-grid--tight-20">
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-1.svg') }}" alt="coffee or tee cup icon"></div>
        <p class="text-14">Place an ice pack on the outside of the extraction site to reduce swelling.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-2.svg') }}" alt="toothbrush icon"></div>
        <p class="text-14">Do not spit, rinse, or gargle for 24 hours.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-3.svg') }}" alt="calcium-rich and fresh foods icon"></div>
        <p class="text-14">Eat cold, semi-solid, or liquid food on the day of the procedure.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-4.svg') }}" alt="brushing and flossing icon"></div>
        <p class="text-14">Avoid hot or hard food for 24 hours.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-5.svg') }}" alt="Smoking and tobacco warning icon"></div>
        <p class="text-14">Take medicines exactly as prescribed by your dentist.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-6.svg') }}" alt="dental-checkup calendar icon"></div>
        <p class="text-14">Attend your follow-up visit as scheduled.</p>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Common questions about tooth extraction.</p>
    <div class="faq-list">
      @forelse($post->faqs as $faq)
      <div class="faq-item @if($loop->first) is-open @endif">
        <button class="faq-question" type="button">{{ $faq->question }}<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>{{ $faq->answer }}</p></div>
      </div>
      @empty
      <div class="faq-item is-open">
        <button class="faq-question" type="button">Is extraction painful?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>You'll be given anaesthesia beforehand, making the removal a completely painless procedure.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">How much time is required for my gums to heal?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Initial healing takes about a week, with gums fully healing in around 3 weeks. The underlying bone takes 2-3 months to heal completely.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Do I need to replace my missing tooth?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Yes — replacing the tooth is advised to maintain proper chewing function and prevent neighbouring teeth from shifting.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">When is extraction recommended?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>For severely decayed or fractured teeth, advanced gum disease, orthodontic space needs, or wisdom/impacted tooth removal.</p></div>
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

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'ex', 'dark' => true, 'selectedService' => 'restorative'])
    </div>
  </section>

@endsection
