@extends('layouts.app')

@section('content')

  {{--
    Dedicated template for the Dentures treatment-detail page, ported from
    studiodentaleorg-content.docx. Follows teeth-whitening.blade.php's exact
    section structure/CSS classes — each treatment page has its own template
    file rather than sharing one generic layout. FAQ section is DB-driven
    via the FAQ module (Post::faqs()) instead of hardcoded per page.
  --}}

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('uploads/page/27f27c3f-dentures-banner.jpg') }}); --hero-bg-mobile:url({{ asset('uploads/page/27f27c3f-dentures-banner.jpg') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Comfortable, Natural-Looking Tooth Replacement' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'Removable dentures designed with modern materials for a confident, natural smile.' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('general-dentistry') }}">General Dentistry</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Dentures' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO -->
  <section class="features features--left section-tight-top">
    <div class="intro-split-row">
      <div class="intro-photo-col">
        <img src="{{ asset('uploads/page/dentures.jpg') }}" alt="Dentures at Studio Dentale">
      </div>
      <div class="intro-text-col">
        <p class="intro-eyebrow">General Dentistry</p>
        <h2 class="intro-heading-36">Dentures at Studio Dentale</h2>
        <p class="intro-copy">A denture is a removable prosthesis that replaces missing teeth and the surrounding tissue that holds them in place. Depending on your case, you may need a complete denture or a removable partial denture.</p>
        <p class="intro-copy">Dentures can be taken out and put back into your mouth as needed. With medical advancement, today's dentures are far more aesthetic and natural-looking than in the past.</p>
      </div>
    </div>
  </section>
  <!-- PRICING -->
  <section class="features features--pricing features--white">
    <p class="journey-eyebrow text-center">Transparent Pricing</p>
    <h2>Denture Fees</h2>
    <div class="pricing-list">
      <div class="pricing-row"><span class="name">Acrylic R.P.D (per arch)</span><span class="dots"></span><span class="price">NPR 9,500/-</span></div>
      <div class="pricing-row"><span class="name">Complete Denture (both arch)</span><span class="dots"></span><span class="price">NPR 48,000/-</span></div>
      <div class="pricing-row"><span class="name">Cast Partial Denture: per arch (5+ teeth missing)</span><span class="dots"></span><span class="price">NPR 45,000/-</span></div>
      <div class="pricing-row"><span class="name">C.P.D Additional Tooth</span><span class="dots"></span><span class="price">NPR 3,500/-</span></div>
      <div class="pricing-row"><span class="name">Overdenture</span><span class="dots"></span><span class="price">NPR 45,000/-</span></div>
      <div class="pricing-row"><span class="name">Flexible Denture (per arch)</span><span class="dots"></span><span class="price">NPR 25,000/-</span></div>
      <div class="pricing-row"><span class="name">Digital Complete Denture (Both Arch)</span><span class="dots"></span><span class="price">NPR 1,05,000/-</span></div>
      <div class="pricing-row"><span class="name">Complete Denture with Metal Reinforced</span><span class="dots"></span><span class="price">NPR 46,000/-</span></div>
      <div class="pricing-row"><span class="name">Digital Complete Denture (Per Arch)</span><span class="dots"></span><span class="price">NPR 60,000/-</span></div>
    </div>
  </section>
  <!-- MEDIVISION WEBPACK VIDEO SECTION -->
  <section class="webpack-video-section">
    <div class="webpack-video-container">
      <iframe src="https://webpak.medivision.co.uk/container?id=328" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="Dental Implants Video Guide"></iframe>
    </div>
  </section>
  <!-- WHY CHOOSE -->
  <section class="features features--white">
    <h2>Complete vs. Partial Dentures</h2>
    <p class="section-lead-720-top">The right type depends on how many teeth are missing and the health of your remaining teeth.</p>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3c-3 0-6 1.5-6 5 0 3 1 5 1.5 8 .3 1.7 1 2 1.5 2s1-1 1-2.5 .5-2.5 2-2.5 2 1 2 2.5S13.5 18 14 18s1.2-.3 1.5-2c.5-3 1.5-5 1.5-8 0-3.5-3-5-6-5z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Complete Dentures</h3>
        <p>The right choice when all teeth are missing, or remaining teeth can't support other treatment.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Immediate Dentures</h3>
        <p>Can be placed right after extraction, planned in advance of the procedure.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Partial Dentures</h3>
        <p>Fill in missing teeth using a clasp attached to healthy neighbouring teeth.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg></div>
        <h3>Natural Aesthetics</h3>
        <p>Old photographs help match the right tooth shade for a natural look.</p>
      </div>
    </div>
  </section>

  <!-- WHO CAN BENEFIT -->
  <section class="features features--white">
    <div class="benefit-panel">
      <div class="benefit-panel-text">
        <h2>Who Can Benefit from Dentures?</h2>
        <p class="lead">Dentures are a well-established, versatile option, ideal for:</p>
        <ul class="benefit-checklist">
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Patients missing all of their teeth</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Patients with one or more missing teeth affecting function or smile</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Anyone wanting a removable, easy-to-maintain solution</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Patients seeking a more affordable alternative to implants</li>
        </ul>
      </div>
      <div class="benefit-panel-photo"><img src="{{ asset('assets/images/dentures-benefit.webp') }}" alt="Dentist performing dentures procedure"></div>
    </div>
  </section>

  <!-- WHAT TO EXPECT -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Clinical Journey</p>
    <h2>What to Expect During Treatment</h2>
    <div class="journey-grid">
      <div class="journey-step">
        <div class="num">01</div>
        <h3>Impressions</h3>
        <p>We record impressions of your teeth, jaw, and surrounding soft structures.</p>
      </div>
      <div class="journey-step">
        <div class="num">02</div>
        <h3>Lab Fabrication</h3>
        <p>Our lab recreates wax and plaster models in the right shape and position.</p>
      </div>
      <div class="journey-step">
        <div class="num">03</div>
        <h3>Trial Fitting</h3>
        <p>A dummy denture confirms the right colour, shape, and fit before the final version is cast.</p>
      </div>
      <div class="journey-step">
        <div class="num">04</div>
        <h3>Final Fitting</h3>
        <p>The final denture is fitted, with adjustments made for comfort.</p>
      </div>
    </div>
  </section>

  <!-- SMILE TRANSFORMATIONS -->
  @include('frontend.partials.smile-transformations-section')

  <!-- CASE STUDY -->
  <section class="features features--white">
    <div class="case-study">
      <div class="case-study-photo"><img src="{{ asset('assets/images/case-dentures.webp') }}" alt="Patient case study"></div>
      <div class="case-study-text">
        <p class="case-study-eyebrow">Case Study</p>
        <blockquote>"I am a foodie and will always be a foodie."</blockquote>
        <p>These were the first words from an elderly patient at Studio Dentale — missing teeth had been putting a damper on his love of food.</p>
        <p>Based on his overall health, we provided him with a Complete Denture. During follow-up visits, he thanked us profusely for being able to taste and chew his food properly again.</p>
      </div>
    </div>
  </section>

  <!-- AFTERCARE GUIDE -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Aftercare Guide</p>
    <h2>Care Instructions for Denture Wearers</h2>
    <p class="section-lead-720-top">Handled with care, dentures can serve you comfortably for years.</p>
    <div class="features-grid features-grid--tight-20">
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-1.svg') }}" alt="coffee or tee cup icon"></div>
        <p class="text-14">Handle your denture carefully and avoid dropping it.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-2.svg') }}" alt="toothbrush icon"></div>
        <p class="text-14">Remove your denture after every meal, wash it with soap and water, then wear it again.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-3.svg') }}" alt="calcium-rich and fresh foods icon"></div>
        <p class="text-14">Remove your dentures at night to give your gums a rest.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-4.svg') }}" alt="brushing and flossing icon"></div>
        <p class="text-14">Massage your gums at night after removing your denture.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-5.svg') }}" alt="Smoking and tobacco warning icon"></div>
        <p class="text-14">Clean dentures using soap water and a denture brush — avoid toothpaste, which can be too abrasive.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-6.svg') }}" alt="dental-checkup calendar icon"></div>
        <p class="text-14">Visit your dentist every 6 months for a routine check-up.</p>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Common questions about dentures.</p>
    <div class="faq-list">
      @forelse($post->faqs as $faq)
      <div class="faq-item @if($loop->first) is-open @endif">
        <button class="faq-question" type="button">{{ $faq->question }}<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>{{ $faq->answer }}</p></div>
      </div>
      @empty
      <div class="faq-item is-open">
        <button class="faq-question" type="button">How long does it take to get used to dentures?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>It's natural to feel some initial discomfort or bulkiness. Our team will guide you through speech and movement exercises to help you adjust.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">How long do dentures last?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>With good care and hygiene, dentures typically last 5-10 years, though routine check-ups help catch any changes in jaw shape early.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Are there alternatives to dentures?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Dental implants are an alternative — an implant-supported overdenture offers more stability and better function than a regular denture.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Will dentures change my appearance?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Dentures are designed with your natural aesthetics in mind, and can even lift your face slightly by supporting the facial muscles.</p></div>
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

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'dn', 'dark' => true, 'selectedService' => 'restorative'])
    </div>
  </section>

@endsection
