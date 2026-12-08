@extends('layouts.app')

@section('content')

  {{--
    Dedicated template for the Gum Disease Treatment treatment-detail page, ported from
    studiodentaleorg-content.docx. Follows teeth-whitening.blade.php's exact
    section structure/CSS classes — each treatment page has its own template
    file rather than sharing one generic layout. FAQ section is DB-driven
    via the FAQ module (Post::faqs()) instead of hardcoded per page.
  --}}

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('uploads/page/02455e61-Gum-Disease.jpeg') }}); --hero-bg-mobile:url({{ asset('uploads/page/02455e61-Gum-Disease.jpeg') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Catch Gum Disease Early, Before It Progresses' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'From gentle cleaning to advanced procedures, we treat gum disease at every stage.' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('general-dentistry') }}">General Dentistry</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Gum Disease Treatment' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO -->
  <section class="features features--left section-tight-top">
    <div class="intro-split-row">
      <div class="intro-photo-col">
        <img src="{{ asset('uploads/page/gum-disease.jpg') }}" alt="Gum Disease Treatment at Studio Dentale">
      </div>
      <div class="intro-text-col">
        <p class="intro-eyebrow">General Dentistry</p>
        <h2 class="intro-heading-36">Gum Disease Treatment at Studio Dentale</h2>
        <p class="intro-copy">Is spitting blood while brushing normal? Are healthy gums supposed to bleed? The answer to both is no — healthy gums don't bleed, and aren't swollen or reddish.</p>
        <p class="intro-copy">Bleeding, swollen gums are the first sign of underlying gum disease (gingivitis). Left untreated, it progresses into periodontitis — a serious infection affecting the bone that supports your teeth.</p>
      </div>
    </div>
  </section>

  <!-- PRICING -->
  <section class="features features--pricing features--white">
    <p class="journey-eyebrow text-center">Transparent Pricing</p>
    <h2>Gum Disease Treatment Fees</h2>
    <div class="pricing-list">
      <div class="pricing-row"><span class="name">Gum Disease Treatment</span><span class="dots"></span><span class="price">Ranges from NPR 3,000 to NPR 20,000/-</span></div>
    </div>
  </section>

  <!-- MEDIVISION WEBPACK VIDEO SECTION -->
  <section class="webpack-video-section">
    <div class="webpack-video-container">
      <iframe src="https://webpak.medivision.co.uk/container?id=110" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="Dental Implants Video Guide"></iframe>
    </div>
  </section>
  <!-- WHY CHOOSE -->
  <section class="features features--white">
    <h2>Signs of Gum Disease</h2>
    <p class="section-lead-720-top">Recognising these signs early makes treatment simpler and more effective.</p>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Bleeding Gums</h3>
        <p>Often the earliest and most noticeable sign of gum disease.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Swollen or Tender Gums</h3>
        <p>A sign of inflammation that shouldn't be ignored.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Bad Breath</h3>
        <p>Persistent bad breath can point to an underlying gum infection.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M13 2L4 14h6l-1 8 9-12h-6l1-8z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Loose Teeth</h3>
        <p>A sign the disease has progressed and needs prompt attention.</p>
      </div>
    </div>
  </section>

  <!-- WHO CAN BENEFIT -->
  <section class="features features--white">
    <div class="benefit-panel">
      <div class="benefit-panel-text">
        <h2>Who Can Benefit from Gum Disease Treatment?</h2>
        <p class="lead">If proper treatment is taken at the right time, early-stage gingivitis is reversible. Gum disease treatment is important for:</p>
        <ul class="benefit-checklist">
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Patients noticing bleeding or swollen gums</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Anyone with persistent bad breath</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Patients with visible pus around the gums</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Anyone noticing loose or shifting teeth</li>
        </ul>
      </div>
      <div class="benefit-panel-photo"><img src="{{ asset('assets/images/gum-benefit.webp') }}" alt="Dentist performing gum disease treatment procedure"></div>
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
        <p>We evaluate the extent of gum disease and any bone involvement.</p>
      </div>
      <div class="journey-step">
        <div class="num">02</div>
        <h3>Scaling &amp; Root Planing</h3>
        <p>Tartar and calculus are removed from tooth and root surfaces.</p>
      </div>
      <div class="journey-step">
        <div class="num">03</div>
        <h3>Targeted Treatment</h3>
        <p>Antibiotics, flap surgery, or grafting are used depending on severity.</p>
      </div>
      <div class="journey-step">
        <div class="num">04</div>
        <h3>Maintenance</h3>
        <p>A personalised hygiene routine helps prevent recurrence.</p>
      </div>
    </div>
  </section>

  <!-- SMILE TRANSFORMATIONS -->
  @include('frontend.partials.smile-transformations-section')

  <!-- CASE STUDY -->
  <section class="features features--white">
    <div class="case-study">
      <div class="case-study-photo"><img src="{{ asset('assets/images/case-gum.webp') }}" alt="Patient case study"></div>
      <div class="case-study-text">
        <p class="case-study-eyebrow">Case Study</p>
        <blockquote>"Timely treatment is the key to healthy gums."</blockquote>
        <p>Early-stage gingivitis is entirely reversible with proper care and treatment, but progresses to more serious periodontitis if ignored.</p>
        <p>Patients who address symptoms early consistently see the best outcomes and avoid more invasive treatment down the line.</p>
      </div>
    </div>
  </section>

  <!-- AFTERCARE GUIDE -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Aftercare Guide</p>
    <h2>Preventing Gum Disease</h2>
    <p class="section-lead-720-top">Gingivitis is entirely preventable when you follow a consistent routine.</p>
    <div class="features-grid features-grid--tight-20">
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-1.svg') }}" alt="coffee or tee cup icon"></div>
        <p class="text-14">Brush twice daily using fluoridated toothpaste and a soft-bristled toothbrush.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-2.svg') }}" alt="toothbrush icon"></div>
        <p class="text-14">Gargle and rinse after every meal.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-3.svg') }}" alt="calcium-rich and fresh foods icon"></div>
        <p class="text-14">Floss twice daily.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-4.svg') }}" alt="brushing and flossing icon"></div>
        <p class="text-14">Visit the dentist every 6 months for a routine check-up.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-5.svg') }}" alt="Smoking and tobacco warning icon"></div>
        <p class="text-14">Get professional teeth cleaning every 6 months, or as advised by your dentist.</p>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Common questions about gum disease treatment.</p>
    <div class="faq-list">
      @forelse($post->faqs as $faq)
      <div class="faq-item @if($loop->first) is-open @endif">
        <button class="faq-question" type="button">{{ $faq->question }}<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>{{ $faq->answer }}</p></div>
      </div>
      @empty
      <div class="faq-item is-open">
        <button class="faq-question" type="button">Is gingivitis reversible?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Yes — with proper treatment at the right time, early-stage gingivitis is reversible.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">What are signs of gingivitis?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Swollen gums, bleeding gums, pus in the gums, bad breath, and tender gums.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">What are signs of periodontitis?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Pockets around teeth, bad breath, mobile teeth, and tender teeth and gums.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">How can gingivitis be prevented?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Brushing twice daily, flossing daily, rinsing after meals, and visiting the dentist every 6 months for a check-up and professional cleaning.</p></div>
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

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'gd', 'dark' => true, 'selectedService' => 'restorative'])
    </div>
  </section>

@endsection
