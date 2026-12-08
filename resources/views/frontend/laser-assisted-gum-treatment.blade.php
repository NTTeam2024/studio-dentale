<!-- Blank Template: Laser Assisted Gum Treatment -->@extends('layouts.app')

@section('content')

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('assets/images/laser-gum-banner.webp') }}); --hero-bg-mobile:url({{ asset('assets/images/laser-gum-banner.webp') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Gentle Gum Care. Advanced Laser Technology.' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'Treat gum problems with precise laser technology designed to reduce bacteria, inflammation and infection while supporting healthier gums. ' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('laser-treatments') }}">Laser Treatments</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Laser Assisted Gum Treatment' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO -->
  <section class="features features--left section-tight-top">
    <div class="intro-split-row">
      <div class="intro-photo-col">
        <img src="{{ asset('uploads/page/laser-gum-surgery.jpg') }}" alt="Laser-Assisted Gum Surgeries at Studio Dentale">
      </div>
      <div class="intro-text-col">
        <p class="intro-eyebrow">Laser Treatments</p>
        <h2 class="intro-heading-36">Laser Assisted Gum Treatment at Studio Dentale</h2>
        <p class="intro-copy">Healthy gums are essential for maintaining strong teeth and a healthy smile. When gum disease causes inflammation, infection or deep gum pockets, timely treatment can help prevent the condition from progressing.</p>
        <p class="intro-copy">At Studio Dentale, laser-assisted gum treatment uses BIOLASE soft-tissue laser technology to target unhealthy gum tissue and bacteria with precision. The minimally invasive approach is designed to provide effective gum care with less discomfort and faster healing compared with more invasive procedures.</p>
      </div>
    </div>
  </section>

  <!-- PRICING -->
  <section class="features features--pricing features--white">
    <p class="journey-eyebrow text-center">Transparent Pricing</p>
    <h2>Laser Assisted Gum Treatment Fees</h2>
    <div class="pricing-list">
      <div class="pricing-row"><span class="name">PER QUADRANT</span><span class="dots"></span><span class="price">RANGE FROM NPR 10,000/- NPR 20,000 (varies based on the case)</span></div>
    </div>
  </section>

  <!-- WHY CHOOSE -->
  <section class="features features--white">
    <h2>What Can Laser-Assisted Gum Treatment Help With?</h2>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <h3>Bacterial Reduction</h3>
        <p>Laser technology helps target and reduce bacteria associated with gum disease.</p>
      </div>
      <div class="feature-card-light">
        <h3>Gum Inflammation </h3>
        <p>Helps address inflamed and unhealthy gum tissue as part of gum disease treatment. </p>
      </div>
      <div class="feature-card-light">
        <h3>Deep Gum Pockets</h3>
        <p>Laser treatment can help treat deep pockets associated with gum disease. </p>
      </div>
      <div class="feature-card-light">
        <h3>Gum Health</h3>
        <p>Supports healthier gums and helps prevent gum problems from progressing. </p>
      </div>
      <div class="feature-card-light">
        <h3>Gum Pigmentation</h3>
        <p>Laser technology can also be used for gum depigmentation when appropriate.</p>
      </div>
    </div>
  </section>

  <!-- WHO CAN BENEFIT -->
  <section class="features features--white">
    <div class="benefit-panel">
      <div class="benefit-panel-text">
        <h2>Why Choose Laser-Assisted Gum Treatment?</h2>
        <!-- <p class="lead">Laser-assisted gum surgery offers real advantages over traditional methods:</p> -->
        <ul class="benefit-checklist">
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Minimally invasive approach to gum care</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Precise treatment targeting affected areas</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Less discomfort compared with more invasive procedures</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Faster healing in appropriate cases</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Helps reduce bacteria and gum inflammation</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Can support both gum health and smile aesthetics</li>
        </ul>
      </div>
      <div class="benefit-panel-photo"><img src="{{ asset('assets/images/laser-gum-benefit.webp') }}" alt="Dentist performing laser-assisted gum treatment procedure"></div>
    </div>
  </section>

  <!-- WHAT TO EXPECT -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Clinical Journey</p>
    <h2>What to Expect During Treatment</h2>
    <div class="journey-grid">
      <div class="journey-step">
        <div class="num">01</div>
        <h3>Gum Assessment</h3>
        <p>Our specialist examines your gums and evaluates the extent of inflammation, infection or gum pockets.</p>
      </div>
      <div class="journey-step">
        <div class="num">02</div>
        <h3>Treatment Planning</h3>
        <p>Based on your condition, the appropriate laser-assisted treatment approach is planned.</p>
      </div>
      <div class="journey-step">
        <div class="num">03</div>
        <h3>Laser Treatment</h3>
        <p>The laser is used precisely on the affected areas to target unhealthy tissue and bacteria.</p>
      </div>
      <div class="journey-step">
        <div class="num">04</div>
        <h3>Recovery & Follow-Up</h3>
        <p>Our specialist provides personalised aftercare instructions and follow-up recommendations to support healing and long-term gum health.</p>
      </div>
    </div>
  </section>

  <!-- SMILE TRANSFORMATIONS -->
  @include('frontend.partials.smile-transformations-section')

  <!-- AFTERCARE GUIDE -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Aftercare Guide</p>
    <h2>Care Instructions After Laser Gum Treatment</h2>
    <p class="section-lead-720-top">Follow these simple steps after laser-assisted gum treatment to support healing and maintain healthy gums.</p>
    <div class="features-grid features-grid--tight-20">
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-1.svg') }}" alt="coffee or tee cup icon"></div>
        <p class="text-14">Follow Your Dentist’s Advice.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-2.svg') }}" alt="toothbrush icon"></div>
        <p class="text-14">Keep Your Mouth Clean</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-3.svg') }}" alt="calcium-rich and fresh foods icon"></div>
        <p class="text-14">Choose Soft Foods </p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-4.svg') }}" alt="brushing and flossing icon"></div>
        <p class="text-14">Avoid Irritants</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-5.svg') }}" alt="Smoking and tobacco warning icon"></div>
        <p class="text-14">Attend Follow-Ups</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-6.svg') }}" alt="dental-checkup calendar icon"></div>
        <p class="text-14">Maintain Regular Care</p>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <!-- <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Common questions about laser-assisted gum surgery.</p>
    <div class="faq-list">
      @forelse($post->faqs as $faq)
      <div class="faq-item @if($loop->first) is-open @endif">
        <button class="faq-question" type="button">{{ $faq->question }}<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>{{ $faq->answer }}</p></div>
      </div>
      @empty
      <div class="faq-item is-open">
        <button class="faq-question" type="button">Is laser gum surgery painful?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>It's minimally invasive with less bleeding and discomfort than traditional gum surgery, thanks to precise laser technology.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">How long does recovery take?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Recovery time varies for each person but is usually around a week, following the care instructions provided.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Can lasers correct a gummy smile?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Yes — gum depigmentation and contouring with BIOLASE laser can correct a gummy smile with minimal invasiveness.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">What conditions can laser gum surgery treat?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>It treats gum disease, deep pockets, and cosmetic concerns such as a gummy smile, along with gum grafting and osseous surgery.</p></div>
      </div>
      @endforelse
    </div>
  </section> -->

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

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'lgs', 'dark' => true, 'selectedService' => 'laser'])
    </div>
  </section>

@endsection
