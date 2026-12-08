@extends('layouts.app')

@section('content')

  {{--
    Dedicated template for the Root Canal Treatment treatment-detail page, ported from
    studiodentaleorg-content.docx. Follows teeth-whitening.blade.php's exact
    section structure/CSS classes — each treatment page has its own template
    file rather than sharing one generic layout. FAQ section is DB-driven
    via the FAQ module (Post::faqs()) instead of hardcoded per page.
  --}}

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('uploads/page/40dfb423-root-canal-treatment-banner.jpg') }}); --hero-bg-mobile:url({{ asset('uploads/page/40dfb423-root-canal-treatment-banner.jpg') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Painless, Predictable Relief From Tooth Pain' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'Modern root canal treatment — often completed in a single, comfortable sitting.' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('general-dentistry') }}">General Dentistry</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Root Canal Treatment' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO -->
  <section class="features features--left section-tight-top">
    <div class="intro-split-row">
      <div class="intro-photo-col">
        <img src="{{ asset('uploads/page/root-canal-treatment.jpg') }}" alt="Root Canal Treatment at Studio Dentale">
      </div>
      <div class="intro-text-col">
        <p class="intro-eyebrow">General Dentistry</p>
        <h2 class="intro-heading-36">Root Canal Treatment at Studio Dentale</h2>
        <p class="intro-copy">Root canal treatment is needed when the dental pulp inside your tooth becomes inflamed or infected — often caused by tooth decay, and unlikely to resolve on its own. Left untreated, the infection can spread to other teeth and gums.</p>
        <p class="intro-copy">Root canal treatment often conjures a frightening picture of pain and multiple visits. With recent advances in dentistry, it's not only painless but, in most cases, can be completed in one sitting.</p>
      </div>
    </div>
  </section>

    <!-- PRICING -->
  <section class="features features--pricing features--white">
    <p class="journey-eyebrow text-center">Transparent Pricing</p>
    <h2>Root Canal Treatment Fees</h2>
    <div class="pricing-list">
      <div class="pricing-row"><span class="name">Root Canal Treatment: Anterior</span><span class="dots"></span><span class="price">NPR 15,000/-</span></div>
      <div class="pricing-row"><span class="name">Root Canal Treatment: Pre-Molar</span><span class="dots"></span><span class="price">NPR 16,000/-</span></div>
      <div class="pricing-row"><span class="name">Root Canal Treatment: Molar</span><span class="dots"></span><span class="price">NPR 19,000/-</span></div>
      <div class="pricing-row"><span class="name">Post and Core: Core Buildup</span><span class="dots"></span><span class="price">NPR 3,500/-</span></div>
      <div class="pricing-row"><span class="name">Post and Core: Fibre Post</span><span class="dots"></span><span class="price">NPR 4,000/-</span></div>
      <div class="pricing-row"><span class="name">Post and Core: Casted Post and Core</span><span class="dots"></span><span class="price">NPR 8,000/-</span></div>
      <div class="pricing-row"><span class="name">Repeat Root Canal Treatment</span><span class="dots"></span><span class="price">Ranges from NPR 15,000 to NPR 21,000/-</span></div>
      <div class="pricing-row"><span class="name">Single Visit RCT (Anterior)</span><span class="dots"></span><span class="price">NPR 17,000/-</span></div>
      <div class="pricing-row"><span class="name">Single Visit RCT (Pre-Molar)</span><span class="dots"></span><span class="price">NPR 19,000/-</span></div>
      <div class="pricing-row"><span class="name">Single Visit RCT (Molar)</span><span class="dots"></span><span class="price">NPR 21,000/-</span></div>
    </div>
  </section>

  <!-- MEDIVISION WEBPACK VIDEO SECTION -->
  <section class="webpack-video-section">
    <div class="webpack-video-container">
      <iframe src="https://webpak.medivision.co.uk/container?id=191" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="Root Canal Treatment Video Guide"></iframe>
    </div>
  </section>

  <!-- WHY CHOOSE -->
  <section class="features features--white">
    <h2>When Do You Need a Root Canal?</h2>
    <p class="section-lead-720-top">Several situations can mean the pulp inside your tooth needs treatment.</p>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Extensive Decay</h3>
        <p>Decay reaching the pulp causes pain, sensitivity, and needs prompt treatment.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M13 2L4 14h6l-1 8 9-12h-6l1-8z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Trauma or Fracture</h3>
        <p>A blow or fracture can expose or damage the pulp, even without visible cracks.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Prolonged Sensitivity</h3>
        <p>When desensitizing treatments don't resolve extreme sensitivity.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Pus or Infection</h3>
        <p>A sign of bacterial infection that root canal treatment can resolve.</p>
      </div>
    </div>
  </section>

  <!-- WHO CAN BENEFIT -->
  <section class="features features--white">
    <div class="benefit-panel">
      <div class="benefit-panel-text">
        <h2>Who Can Benefit from Root Canal Treatment?</h2>
        <p class="lead">Why Choose Studio Dentale for your root canal treatment?</p>
        <ul class="benefit-checklist">
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Advanced, painless root canal treatments — often completed in one sitting</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Average treatment duration of just 45 minutes</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Digital X-rays for accurate diagnosis</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Nearly painless local anaesthesia delivery system</li>
        </ul>
      </div>
      <div class="benefit-panel-photo"><img src="{{ asset('assets/images/rct-benefit.webp') }}" alt="Dentist performing root canal treatment procedure"></div>
    </div>
  </section>

  <!-- WHAT TO EXPECT -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Clinical Journey</p>
    <h2>What to Expect During Treatment</h2>
    <div class="journey-grid">
      <div class="journey-step">
        <div class="num">01</div>
        <h3>Diagnosis</h3>
        <p>Digital X-rays confirm the extent of infection and plan your treatment.</p>
      </div>
      <div class="journey-step">
        <div class="num">02</div>
        <h3>Anaesthesia</h3>
        <p>The area is numbed for a comfortable procedure.</p>
      </div>
      <div class="journey-step">
        <div class="num">03</div>
        <h3>Cleaning &amp; Disinfection</h3>
        <p>The infected pulp is removed and the canal thoroughly disinfected.</p>
      </div>
      <div class="journey-step">
        <div class="num">04</div>
        <h3>Filling &amp; Crown</h3>
        <p>The canal is filled, and a crown is often placed to protect the tooth.</p>
      </div>
    </div>
  </section>

  <!-- SMILE TRANSFORMATIONS -->
  @include('frontend.partials.smile-transformations-section')

  <!-- CASE STUDY -->
  <section class="features features--white">
    <div class="case-study">
      <div class="case-study-photo"><img src="{{ asset('assets/images/case-rct.webp') }}" alt="Patient case study"></div>
      <div class="case-study-text">
        <p class="case-study-eyebrow">Case Study</p>
        <blockquote>"Modern root canal treatment isn't what it used to be."</blockquote>
        <p>With advanced techniques and equipment, most root canal treatments today are completed comfortably in a single visit.</p>
        <p>Patients consistently report far less discomfort than they expected, thanks to precise anaesthesia and modern instrumentation.</p>
      </div>
    </div>
  </section>

  <!-- AFTERCARE GUIDE -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Aftercare Guide</p>
    <h2>After Your Root Canal Treatment</h2>
    <p class="section-lead-720-top">A few simple habits support full healing after your procedure.</p>
    <div class="features-grid features-grid--tight-20">
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-1.svg') }}" alt="coffee or tee cup icon"></div>
        <p class="text-14">Avoid chewing on the treated tooth until your crown or permanent filling is placed.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-2.svg') }}" alt="toothbrush icon"></div>
        <p class="text-14">Maintain your regular brushing and flossing routine.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-3.svg') }}" alt="calcium-rich and fresh foods icon"></div>
        <p class="text-14">Take any prescribed medication as directed.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-4.svg') }}" alt="brushing and flossing icon"></div>
        <p class="text-14">Attend your follow-up visit for the final restoration.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-5.svg') }}" alt="Smoking and tobacco warning icon"></div>
        <p class="text-14">Contact us if you experience unusual pain or swelling.</p>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Common questions about root canal treatment.</p>
    <div class="faq-list">
      @forelse($post->faqs as $faq)
      <div class="faq-item @if($loop->first) is-open @endif">
        <button class="faq-question" type="button">{{ $faq->question }}<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>{{ $faq->answer }}</p></div>
      </div>
      @empty
      <div class="faq-item is-open">
        <button class="faq-question" type="button">What exactly is root canal treatment?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>A tooth has an outer enamel/dentin layer and an inner pulp containing nerves and blood vessels. When the pulp is inflamed or infected, root canal treatment removes and disinfects it to save the tooth.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Is root canal treatment painful?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>With modern anaesthesia and technique, root canal treatment is largely painless and often completed in one sitting.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">How long does treatment take?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Average treatment duration is around 45 minutes, and multiple canals can often be treated in a single visit.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Do I need a crown after a root canal?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Often, yes — a crown provides durability and protects the tooth after the pulp has been removed.</p></div>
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

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'rct', 'dark' => true, 'selectedService' => 'restorative'])
    </div>
  </section>

@endsection
