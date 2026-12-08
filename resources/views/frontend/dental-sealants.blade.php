@extends('layouts.app')

@section('content')

  {{--
    Dedicated template for the Dental Sealants treatment-detail page, ported from
    studiodentaleorg-content.docx. Follows teeth-whitening.blade.php's exact
    section structure/CSS classes — each treatment page has its own template
    file rather than sharing one generic layout. FAQ section is DB-driven
    via the FAQ module (Post::faqs()) instead of hardcoded per page.
  --}}

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('uploads/page/dental-sealants-hero.jpg') }}); --hero-bg-mobile:url({{ asset('uploads/page/dental-sealants-hero.jpg') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'A Protective Shield Against Cavities' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'A thin, painless coating that seals the grooves of your back teeth to keep decay-causing bacteria out.' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('preventive-treatments') }}">Preventive Treatments</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Dental Sealants' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO -->
  <section class="features features--left section-tight-top">
    <div class="intro-split-row">
      <div class="intro-photo-col">
        <img src="{{ asset('uploads/page/dental-sealants.jpg') }}" alt="Dental Sealants at Studio Dentale">
      </div>
      <div class="intro-text-col">
        <p class="intro-eyebrow">Preventive Treatments</p>
        <h2 class="intro-heading-36">Dental Sealants at Studio Dentale</h2>
        <p class="intro-copy">Brushing and flossing are the most effective ways to prevent dental cavities, however routine brushing is sometimes not enough to clean all areas of your teeth.</p>
        <p class="intro-copy">There is a simpler way to keep cavities at bay by adding a barrier on your teeth known as a Dental sealant. Dental Sealants are thin, protective covering that bonds to the biting surface of your back teeth. Sealants are pain-free and a safe way to prevent your teeth from rotting.</p>
        <p class="intro-copy">The sealant forms a hard safeguard that holds food and microscopic organisms back from getting into the little pit and fissures of the teeth and preventing decay. There is no substitute for brushing and flossing, but they can keep cavities at bay and may hamper their advancement.</p>
      </div>
    </div>
  </section>

  <!-- PRICING -->
  <section class="features features--pricing features--white">
    <p class="journey-eyebrow text-center">Transparent Pricing</p>
    <h2>Dental Sealant Fees</h2>
    <div class="pricing-list">
      <div class="pricing-row"><span class="name">Composite Restoration Type A: Pit &amp; Fissure Sealant</span><span class="dots"></span><span class="price">NPR 3,500/-</span></div>
    </div>
  </section>

  <!-- MEDIVISION WEBPACK VIDEO SECTION -->
  <section class="webpack-video-section">
    <div class="webpack-video-container">
      <iframe src="https://webpak.medivision.co.uk/container?id=102" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="Dental Implants Video Guide"></iframe>
    </div>
  </section>
  <!-- WHY CHOOSE -->
  <section class="features features--white">
    <h2>Why you should opt for Dental Sealants?</h2>
    <p class="section-lead-720-top">Scientific Proof proposes that sealants are successful in prevention of caries in kids and teenagers contrasted with no sealants. Pit and crevice sealants are a protected and successful method for precautions against dental caries and ought to be considered by every parent for their child’s preventive oral health.</p>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Waterproof Protection</h3>
        <p>Sealants keep food particles and bacteria out of the pits and grooves of your teeth.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Quick &amp; Painless</h3>
        <p>Application is fast, comfortable, and doesn't require any drilling.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Long-Lasting</h3>
        <p>Sealants typically last for years, with routine checks to confirm the seal stays intact.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg></div>
        <h3>Great for Kids &amp; Adults</h3>
        <p>Most valuable when applied as soon as molars come through, but suitable at any age.</p>
      </div>
    </div>
  </section>

  <!-- WHO CAN BENEFIT -->
  <section class="features features--white">
    <div class="benefit-panel">
      <div class="benefit-panel-text">
        <h2>Benefits of Dental Sealants for your teeth</h2>
        <p class="lead">Dental sealants work to cover and seal the thin grooves and hollows, preventing even the most unsafe microorganisms from harming your tooth. The size and depth of the hollows and furrows in your kid’s teeth will decide if the need for sealants is of utmost importance. These sealants are ordinarily applied on the molars and premolars at the rear of the mouth, as these are the teeth that most often foster surface anomalies. Sealants act to prevent oral bacteria from growing in the mouth and thereby prevent cavities.</p>
      </div>
      <div class="benefit-panel-photo"><img src="{{ asset('assets/images/preventive-preview.webp') }}" alt="Dentist performing dental sealants procedure"></div>
    </div>
  </section>

  <!-- WHAT TO EXPECT -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Clinical Journey</p>
    <h2>What to Expect During Treatment</h2>
    <div class="journey-grid">
      <div class="journey-step">
        <div class="num">01</div>
        <h3>Clean &amp; Dry</h3>
        <p>Your dentist cleans and dries the tooth before treatment.</p>
      </div>
      <div class="journey-step">
        <div class="num">02</div>
        <h3>Etching Gel</h3>
        <p>An acidic gel is applied to the tooth surface to help the sealant bond securely.</p>
      </div>
      <div class="journey-step">
        <div class="num">03</div>
        <h3>Sealant Applied</h3>
        <p>The sealant is painted onto the grooves of the tooth.</p>
      </div>
      <div class="journey-step">
        <div class="num">04</div>
        <h3>Light Cured</h3>
        <p>A special light hardens the sealant, completing the protective layer.</p>
      </div>
    </div>
  </section>

  <!-- SMILE TRANSFORMATIONS -->
  @include('frontend.partials.smile-transformations-section')

  <!-- CASE STUDY -->
  <section class="features features--white">
    <div class="case-study">
      <div class="case-study-photo"><img src="{{ asset('assets/images/case-sealants.webp') }}" alt="Patient case study"></div>
      <div class="case-study-text">
        <p class="case-study-eyebrow">Case Study</p>
        <blockquote>"Prevention is always simpler than treatment."</blockquote>
        <p>Dental sealants are most valuable when placed as soon as a child's first and second molars erupt, typically around ages 6 and 12.</p>
        <p>Patients who received sealants early consistently show fewer cavities in their molars during routine check-ups in the years that follow.</p>
      </div>
    </div>
  </section>

  <!-- AFTERCARE GUIDE -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Aftercare Guide</p>
    <h2>Caring for Your Dental Sealants</h2>
    <p class="section-lead-720-top">Simple habits help your sealants last as long as possible.</p>
    <div class="features-grid features-grid--tight-20">
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-1.svg') }}" alt="coffee or tee cup icon"></div>
        <p class="text-14">Continue brushing twice daily and flossing regularly — sealants aren't a substitute for good hygiene.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-2.svg') }}" alt="toothbrush icon"></div>
        <p class="text-14">Avoid biting on very hard foods that could chip the sealant.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-3.svg') }}" alt="calcium-rich and fresh foods icon"></div>
        <p class="text-14">Visit your dentist routinely so the sealant's condition can be checked.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-4.svg') }}" alt="brushing and flossing icon"></div>
        <p class="text-14">Let your dentist know if a sealant feels rough, loose, or different than usual.</p>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Common questions about dental sealants.</p>
    <div class="faq-list">
      @forelse($post->faqs as $faq)
      <div class="faq-item @if($loop->first) is-open @endif">
        <button class="faq-question" type="button">{{ $faq->question }}<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>{{ $faq->answer }}</p></div>
      </div>
      @empty
      <div class="faq-item is-open">
        <button class="faq-question" type="button">How do sealants work?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Consider them as waterproof shells for your teeth. When the cavity causing microbes that live in everybody’s mouth meet extra food particles, they produce acids that can make cavities in the teeth. Once the sealant is applied to the teeth, it keeps those pieces of food out and prevents microscopic organisms and acidic substances from being deposited on your teeth—very much like a waterproof shell that keeps you spotless and dry during a rain.</p></div>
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

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'ds', 'dark' => true, 'selectedService' => 'preventive'])
    </div>
  </section>

@endsection
