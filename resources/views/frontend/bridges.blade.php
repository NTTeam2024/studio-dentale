@extends('layouts.app')

@section('content')

  {{--
    Dedicated template for the Dental Bridges treatment-detail page, ported from
    studiodentaleorg-content.docx. Follows teeth-whitening.blade.php's exact
    section structure/CSS classes — each treatment page has its own template
    file rather than sharing one generic layout. FAQ section is DB-driven
    via the FAQ module (Post::faqs()) instead of hardcoded per page.
  --}}

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('assets/images/general-preview.webp') }}); --hero-bg-mobile:url({{ asset('assets/images/general-preview.webp') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'A Fixed Solution for Missing Teeth' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'Replace one or more missing teeth using the support of your neighbouring teeth.' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('general-dentistry') }}">General Dentistry</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Dental Bridges' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO -->
  <section class="features features--left section-tight-top">
    <div class="intro-split-row">
      <div class="intro-photo-col">
        <img src="{{ asset('uploads/page/bridges.jpg') }}" alt="Dental Bridges at Studio Dentale">
      </div>
      <div class="intro-text-col">
        <p class="intro-eyebrow">General Dentistry</p>
        <h2 class="intro-heading-36">Dental Bridges at Studio Dentale</h2>
        <p class="intro-copy">Missing a tooth or teeth and want a fixed solution without implants? A dental bridge is a fixed treatment option that replaces one or a few missing teeth by taking support from adjacent teeth.</p>
        <p class="intro-copy">Since a bridge depends on the neighbouring teeth, they need to be healthy. A bridge can usually be placed once the gums have healed — about 3 weeks — though a temporary bridge can be given immediately for a missing front tooth to avoid any embarrassment in the meantime.</p>
      </div>
    </div>
  </section>
  <!-- PRICING -->
  <section class="features features--pricing features--white">
    <p class="journey-eyebrow text-center">Transparent Pricing</p>
    <h2>Dental Bridge Fees</h2>
    <div class="pricing-list">
      <div class="pricing-row"><span class="name">Metal Crown (per tooth)</span><span class="dots"></span><span class="price">NPR 12,000/-</span></div>
      <div class="pricing-row"><span class="name">PFM Crown (per tooth)</span><span class="dots"></span><span class="price">NPR 13,500/-</span></div>
      <div class="pricing-row"><span class="name">Zirconia Crown: Basic (per tooth)</span><span class="dots"></span><span class="price">NPR 25,000/-</span></div>
      <div class="pricing-row"><span class="name">Zirconia Crown: Classic (per tooth)</span><span class="dots"></span><span class="price">NPR 30,000/-</span></div>
      <div class="pricing-row"><span class="name">Zirconia Crown: Premium (per tooth)</span><span class="dots"></span><span class="price">NPR 35,000/-</span></div>
    </div>
  </section>
  <!-- MEDIVISION WEBPACK VIDEO SECTION -->
  <section class="webpack-video-section">
    <div class="webpack-video-container">
      <iframe src="https://webpak.medivision.co.uk/container?id=188" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="Dental Implants Video Guide"></iframe>
    </div>
  </section>
  <!-- WHY CHOOSE -->
  <section class="features features--white">
    <h2>Types of Dental Bridges</h2>
    <p class="section-lead-720-top">The right bridge design depends on which tooth is missing and the condition of neighbouring teeth.</p>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Traditional Fixed Bridge</h3>
        <p>Adjacent teeth are prepared to support a bridge that fully covers them.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Maryland Bonded Bridge</h3>
        <p>Minimal preparation, bonded to the inner surface of neighbouring teeth — ideal for a single missing front tooth.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Restores Function</h3>
        <p>Chewing forces are distributed evenly, giving relief to the rest of your teeth.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg></div>
        <h3>Restores Aesthetics</h3>
        <p>Fills the gap and maintains the natural shape of your face.</p>
      </div>
    </div>
  </section>

  <!-- WHO CAN BENEFIT -->
  <section class="features features--white">
    <div class="benefit-panel">
      <div class="benefit-panel-text">
        <h2>Who Can Benefit from Dental Bridges?</h2>
        <p class="lead">Benefits of dental bridges include:</p>
        <ul class="benefit-checklist">
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Restores your smile and aesthetics</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Restores your ability to chew food properly</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Distributes chewing forces evenly across your teeth</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Prevents neighbouring teeth from drifting into the gap</li>
        </ul>
      </div>
      <div class="benefit-panel-photo"><img src="{{ asset('assets/images/bridges-benefit.webp') }}" alt="Dentist performing dental bridges procedure"></div>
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
        <p>Once healed, neighbouring teeth are checked to confirm they can support a bridge.</p>
      </div>
      <div class="journey-step">
        <div class="num">02</div>
        <h3>Preparation</h3>
        <p>Adjacent teeth are prepared according to the bridge type being placed.</p>
      </div>
      <div class="journey-step">
        <div class="num">03</div>
        <h3>Impression</h3>
        <p>A customised impression records the prepared teeth and available space.</p>
      </div>
      <div class="journey-step">
        <div class="num">04</div>
        <h3>Placement</h3>
        <p>Your bridge is crafted in the lab and then fitted — usually over 3 to 4 appointments.</p>
      </div>
    </div>
  </section>

  <!-- SMILE TRANSFORMATIONS -->
  @include('frontend.partials.smile-transformations-section')

  <!-- CASE STUDY -->
  <section class="features features--white">
    <div class="case-study">
      <div class="case-study-photo"><img src="{{ asset('assets/images/case-bridges.webp') }}" alt="Patient case study"></div>
      <div class="case-study-text">
        <p class="case-study-eyebrow">Case Study</p>
        <blockquote>"A missing tooth affects more than just your smile."</blockquote>
        <p>Left unreplaced, a missing tooth can affect speech, chewing, and cause neighbouring teeth to drift out of position over time.</p>
        <p>A well-placed dental bridge restores both function and confidence, letting patients eat and smile without hesitation.</p>
      </div>
    </div>
  </section>

  <!-- AFTERCARE GUIDE -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Aftercare Guide</p>
    <h2>Caring for Your Dental Bridge</h2>
    <p class="section-lead-720-top">These habits help your bridge last as long as possible.</p>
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
        <p class="text-14">Floss twice daily, cleaning carefully around the bridge where plaque can accumulate.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-4.svg') }}" alt="brushing and flossing icon"></div>
        <p class="text-14">Keep the supporting teeth healthy with thorough brushing.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-5.svg') }}" alt="Smoking and tobacco warning icon"></div>
        <p class="text-14">Visit the dentist every 6 months for a routine check-up.</p>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Common questions about dental bridges.</p>
    <div class="faq-list">
      @forelse($post->faqs as $faq)
      <div class="faq-item @if($loop->first) is-open @endif">
        <button class="faq-question" type="button">{{ $faq->question }}<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>{{ $faq->answer }}</p></div>
      </div>
      @empty
      <div class="faq-item is-open">
        <button class="faq-question" type="button">What happens if I don't replace missing teeth?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Bone can resorb, speech may be affected, chewing becomes less efficient, remaining teeth bear extra load, and neighbouring teeth can drift into the gap.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">How many appointments are required for a dental bridge?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Usually 3 to 4 appointments, from assessment through to final placement.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">When can I replace my missing teeth with a bridge?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Once your gums have healed — typically around 3 weeks — though a temporary bridge can be provided immediately for a missing front tooth.</p></div>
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

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'br', 'dark' => true, 'selectedService' => 'restorative'])
    </div>
  </section>

@endsection
