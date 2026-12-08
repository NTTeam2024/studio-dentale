@extends('layouts.app')

@section('content')

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('assets/images/fluoride-treatment-banner.webp') }}); --hero-bg-mobile:url({{ asset('assetsassets/images/fluoride-treatment-banner.webp') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Strengthen Your Enamel, Naturally' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'A quick, professional fluoride application that makes teeth more resistant to decay and acid attack.' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('preventive-treatments') }}">Preventive Treatments</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Preventive Fluoride Treatment' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO -->
  <section class="features features--left section-tight-top">
    <div class="intro-split-row">
      <div class="intro-photo-col">
        <img src="{{ asset('assets/images/fluoride-intro.webp') }}" alt="Fluoride Treatment at Studio Dentale">
      </div>
      <div class="intro-text-col">
        <p class="intro-eyebrow">Preventive Treatments</p>
        <h2 class="intro-heading-36">Fluoride Treatment at Studio Dentale</h2>
        <p class="intro-copy">Fluoride is a natural mineral that strengthens teeth and helps prevent dental cavities. It protects healthy tooth enamel and fights the bacteria that can damage teeth and gums.</p>
        <p class="intro-copy">Healthy gums and teeth are essential to your child's general wellbeing — once your child has a tooth, our dentist may recommend fluoride treatment to help prevent cavities and take optimum care of their oral health.</p>
      </div>
    </div>
  </section>
    <!-- PRICING -->
  <section class="features features--pricing features--white">
    <p class="journey-eyebrow text-center">Transparent Pricing</p>
    <h2>Fluoride Treatment Fees</h2>
    <div class="pricing-list">
      <div class="pricing-row"><span class="name">Fluoride Application</span><span class="dots"></span><span class="price">Ranges around NPR 3,000/-</span></div>
    </div>
  </section>

  <!-- MEDIVISION WEBPACK VIDEO SECTION -->
  <section class="webpack-video-section">
    <div class="webpack-video-container">
      <iframe src="https://webpak.medivision.co.uk/container?id=103" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="Dental Implants Video Guide"></iframe>
    </div>
  </section>
  <!-- WHY CHOOSE -->
  <section class="features features--white">
    <h2>How Does Fluoride Treatment Benefit You?</h2>
    <p class="section-lead-720-top">Fluoride treatment is highly effective against tooth decay, making teeth more resistant to acid attack and sugars in the mouth.</p>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Decreases Cavity Risk</h3>
        <p>Restores minerals to tooth surfaces and suppresses damaging bacteria.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Reverses Early Decay</h3>
        <p>Can help reverse minor pit and fissure caries after application.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 21s-7-4.5-9.5-9A5.5 5.5 0 0 1 12 6a5.5 5.5 0 0 1 9.5 6c-2.5 4.5-9.5 9-9.5 9z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Safe for Children</h3>
        <p>A preventive measure that strengthens developing teeth from an early age.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Quick In-Clinic Visit</h3>
        <p>Applied and set in minutes, with no discomfort during the procedure.</p>
      </div>
    </div>
  </section>

  <!-- WHO CAN BENEFIT -->
  <section class="features features--white">
    <div class="benefit-panel">
      <div class="benefit-panel-text">
        <h2>Who Can Benefit from Fluoride Treatment?</h2>
        <p class="lead">Long-term use of fluoride offers several benefits for the teeth, and is especially valuable for:</p>
        <ul class="benefit-checklist">
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Infants and children between 6 months and 16 years, while permanent teeth come in</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Adults at higher risk of decay</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Patients wanting an added layer of cavity prevention alongside routine hygiene</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Anyone with early signs of enamel demineralization</li>
        </ul>
      </div>
      <div class="benefit-panel-photo"><img src="{{ asset('assets/images/fluoride-preventive-benefit.webp') }}" alt="Dentist performing fluoride treatment procedure"></div>
    </div>
  </section>

  <!-- WHAT TO EXPECT -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Clinical Journey</p>
    <h2>What to Expect During Treatment</h2>
    <div class="journey-grid">
      <div class="journey-step">
        <div class="num">01</div>
        <h3>Consultation</h3>
        <p>A complete assessment determines your (or your child's) oral health and treatment plan.</p>
      </div>
      <div class="journey-step">
        <div class="num">02</div>
        <h3>Application</h3>
        <p>Fluoride varnish is painted onto the top and sides of every tooth with a small brush.</p>
      </div>
      <div class="journey-step">
        <div class="num">03</div>
        <h3>Setting</h3>
        <p>The varnish solidifies on contact with saliva, usually within minutes.</p>
      </div>
      <div class="journey-step">
        <div class="num">04</div>
        <h3>Aftercare Guidance</h3>
        <p>You'll be advised on eating, drinking, and brushing for the following hours.</p>
      </div>
    </div>
  </section>

  <!-- SMILE TRANSFORMATIONS -->
  @include('frontend.partials.smile-transformations-section')

  <!-- CASE STUDY -->
  <section class="features features--white">
    <div class="case-study">
      <div class="case-study-photo"><img src="{{ asset('assets/images/case-fluoride.webp') }}" alt="Patient case study"></div>
      <div class="case-study-text">
        <p class="case-study-eyebrow">Case Study</p>
        <blockquote>"Prevention today means fewer fillings tomorrow."</blockquote>
        <p>Children and adolescents who undergo fluoride treatments for at least a year are likely to have noticeably less tooth decay and fewer cavities.</p>
        <p>The sooner a child is exposed to fluoride treatment, the lower their chances of developing cavities later in life.</p>
      </div>
    </div>
  </section>

  <!-- AFTERCARE GUIDE -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Aftercare Guide</p>
    <h2>Care Instructions After Fluoride Treatment</h2>
    <p class="section-lead-720-top">Follow these steps to get the most benefit from your fluoride application.</p>
    <div class="features-grid features-grid--tight-20">
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-1.svg') }}" alt="coffee or tee cup icon"></div>
        <p class="text-14">Leave the varnish on your teeth — don't try to remove it early.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-2.svg') }}" alt="toothbrush icon"></div>
        <p class="text-14">Don't brush or floss for at least 4 hours after treatment.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-3.svg') }}" alt="calcium-rich and fresh foods icon"></div>
        <p class="text-14">Avoid hard, hot, or sticky foods while the varnish is on your teeth.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-4.svg') }}" alt="brushing and flossing icon"></div>
        <p class="text-14">Don't use fluoridated toothpaste on the same day.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-5.svg') }}" alt="Smoking and tobacco warning icon"></div>
        <p class="text-14">For best results, avoid brushing until the next day.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-6.svg') }}" alt="dental-checkup calendar icon"></div>
        <p class="text-14">A thorough brushing the next day will easily remove any remaining varnish.</p>
      </div>
    </div>
  </section>


  <!-- FAQ -->
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Common questions about fluoride treatment.</p>
    <div class="faq-list">
      @forelse($post->faqs as $faq)
      <div class="faq-item @if($loop->first) is-open @endif">
        <button class="faq-question" type="button">{{ $faq->question }}<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>{{ $faq->answer }}</p></div>
      </div>
      @empty
      <div class="faq-item is-open">
        <button class="faq-question" type="button">How often do I need fluoride treatment?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Most dentists recommend fluoride treatment every 3-6 months, or once a year, depending on your individual risk of decay.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Can fluoride treatment be done for both adults and children?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Yes — fluoride benefits both children and adults, though it's especially valuable for developing teeth.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Is fluoride application painful?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>No — the procedure is painless and quick, though small children may feel some anxiety beforehand.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Is fluoride varnish safe?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Yes — fluoride varnish is safe and used by dentists worldwide. Only a small amount is used, and very little is swallowed.</p></div>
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

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'ft', 'dark' => true, 'selectedService' => 'preventive'])
    </div>
  </section>

@endsection