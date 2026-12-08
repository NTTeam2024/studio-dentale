@extends('layouts.app')

@section('content')

  {{--
    Dedicated template for the Teeth Whitening treatment-detail page, ported
    from teeth-whitening.html. Each treatment listing/detail page gets its
    own template file (not a shared generic one) — matches
    cosmetic-dentistry.blade.php's pattern. Hero wired to $post like every
    other static-mirrored template; body static for now since there's no
    per-treatment content model yet.
  --}}

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('assets/images/treatment-hero.webp') }}); --hero-bg-mobile:url({{ asset('assets/images/treatment-hero.webp') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Every Smile Deserves to Shine' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'Experience professional teeth whitening for a naturally brighter, refreshed appearance.' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
        <a href="#gallery" class="btn btn-secondary btn-secondary--ghost">View Smile Results</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">Our Treatments</span>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Teeth Whitening' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO -->
  <section class="features features--left section-tight-top">
    <div class="intro-split-row">
      <div class="intro-photo-col">
        <img src="{{ asset('assets/images/whitening-intro-photo.webp') }}" alt="Patient receiving teeth whitening treatment">
        <div class="intro-floating-badge">
          <p class="intro-floating-badge-title">Up to 8 shades whiter</p>
          <p class="intro-floating-badge-subtitle">Clinically Proven</p>
        </div>
      </div>
      <div class="intro-text-col">
        <p class="intro-eyebrow">Cosmetic Dentistry</p>
        <h2 class="intro-heading-36">Professional Teeth Whitening at Studio Dentale, Nepal</h2>
        <p class="intro-copy">Over time, coffee, tea, smoking, aging, and everyday habits can cause teeth to lose their natural brightness. At Studio Dentale, our professional whitening treatments are designed to lift stains and restore a brighter, cleaner smile while protecting your enamel and overall oral health.</p>
        <p class="intro-copy">Using advanced whitening systems and personalized treatment planning, we help patients achieve noticeable yet natural-looking results in a comfortable clinical environment.</p>
      </div>
    </div>
  </section>

  <!-- PRICING (MOVED UP AFTER HERO & ABOUT TREATMENT) -->
  <section class="features features--pricing features--white">
    <p class="journey-eyebrow text-center">Transparent Pricing</p>
    <h2>Bleaching &amp; Whitening Fees</h2>
    <div class="pricing-list">
      <div class="pricing-row"><span class="name">In Office Bleach: Zoom</span><span class="dots"></span><span class="price">NPR 35,000/-</span></div>
      <div class="pricing-row"><span class="name">In Office Bleach: Chairside without Laser</span><span class="dots"></span><span class="price">NPR 25,000/-</span></div>
      <div class="pricing-row"><span class="name">In Office Bleach: Chairside with Laser</span><span class="dots"></span><span class="price">NPR 30,000/-</span></div>
      <div class="pricing-row"><span class="name">Home Bleach</span><span class="dots"></span><span class="price">NPR 18,000/-</span></div>
    </div>
  </section>

  <!-- MEDIVISION WEBPACK VIDEO SECTION -->
  <section class="webpack-video-section">
    <div class="webpack-video-container">
      <iframe src="https://webpak.medivision.co.uk/container?id=135" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="Teeth Whitening Video Guide"></iframe>
    </div>
  </section>

  <!-- WHY CHOOSE -->
  <section class="features features--white">
    <h2>Why Choose Professional Teeth Whitening?</h2>
    <p class="section-lead-720-top">Over-the-counter kits often cause sensitivity and yield uneven results. Professional care guarantees safety and aesthetics.</p>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Safer Than DIY Whitening</h3>
        <p>Professional supervision helps minimize sensitivity and protects enamel.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Noticeably Brighter Results</h3>
        <p>Achieve a visibly whiter smile with more effective stain removal.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M13 2L4 14h6l-1 8 9-12h-6l1-8z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Fast &amp; Comfortable Treatment</h3>
        <p>Designed for comfort with efficient treatment sessions and techniques.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 21s-7-4.5-9.5-9A5.5 5.5 0 0 1 12 6a5.5 5.5 0 0 1 9.5 6c-2.5 4.5-9.5 9-9.5 9z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Personalized Whitening Plans</h3>
        <p>Treatments tailored to your smile goals, enamel condition, and sensitivity levels.</p>
      </div>
    </div>
  </section>

  <!-- WHO CAN BENEFIT -->
  <section class="features features--white">
    <div class="benefit-panel">
      <div class="benefit-panel-text">
        <h2>Who Can Benefit from Teeth Whitening?</h2>
        <p class="lead">Professional whitening is an excellent, non-invasive cosmetic enhancement. It is ideal for patients with:</p>
        <ul class="benefit-checklist">
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Stained or yellowing teeth due to aging</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Discoloration from coffee, tea, wine, or smoking</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Dull-looking smiles needing a cosmetic refresh</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Upcoming events like weddings or graduations</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Healthy teeth and gums seeking a confidence boost</li>
        </ul>
      </div>
      <div class="benefit-panel-photo"><img src="{{ asset('assets/images/teeth-whitening-benefit.webp') }}" alt="Dentist performing teeth whitening procedure"></div>
    </div>
  </section>

  <!-- WHAT TO EXPECT -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Clinical Journey</p>
    <h2>What to Expect During Treatment</h2>
    <div class="journey-grid">
      <div class="journey-step">
        <div class="num">01</div>
        <h3>Smile Assessment</h3>
        <p>We evaluate your teeth, enamel health, and whitening goals to ensure you're a perfect candidate.</p>
      </div>
      <div class="journey-step">
        <div class="num">02</div>
        <h3>Professional Cleaning</h3>
        <p>Surface stains and plaque are meticulously removed to ensure even application and optimal results.</p>
      </div>
      <div class="journey-step">
        <div class="num">03</div>
        <h3>Whitening Procedure</h3>
        <p>Advanced whitening agents are carefully applied and activated for safe, effective brightening.</p>
      </div>
      <div class="journey-step">
        <div class="num">04</div>
        <h3>Final Results &amp; Guidance</h3>
        <p>We review your stunning new results and provide aftercare recommendations.</p>
      </div>
    </div>
  </section>

  <!-- SMILE TRANSFORMATIONS -->
  @include('frontend.partials.smile-transformations-section')

  <!-- CASE STUDY -->
  <section class="features features--white">
    <div class="case-study">
      <div class="case-study-photo"><img src="{{ asset('assets/images/case-study.webp') }}" alt="Couple on their wedding day"></div>
      <div class="case-study-text">
        <p class="case-study-eyebrow">Case Study</p>
        <blockquote>"Amongst wedding preparations, there should be at least one thing to worry less about. And that is your smile."</blockquote>
        <p>When this groom-to-be came to Studio Dentale, he wished to look the best at his wedding. He was conscious of the fact that his teeth looked yellowish.</p>
        <p>He wished to have bright and white teeth so that he could smile on his wedding day without any hesitation. The only thing that he required for a perfect smile was to improve the shade of his teeth.</p>
        <p><strong>Teeth whitening was done and he was absolutely delighted with the results.</strong></p>
      </div>
    </div>
  </section>

  <!-- AFTERCARE GUIDE -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Aftercare Guide</p>
    <h2>How to keep your PEARLS bright &amp; white</h2>
    <p class="section-lead-720-top">Follow these daily habits to maintain your pristine smile long after your treatment.</p>
    <div class="features-grid features-grid--tight-20">
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-1.svg') }}" alt="coffee or tee cup icon"></div>
        <p class="text-14">Coffee, tea, wine, and colored foods may gradually stain and dull the brightness of your teeth.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-2.svg') }}" alt="toothbrush icon"></div>
        <p class="text-14">Brush or rinse after sugary, sticky, or stain-causing foods to keep your smile cleaner and fresher.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-3.svg') }}" alt="calcium-rich and fresh foods icon"></div>
        <p class="text-14">Calcium-rich foods and fresh fruits support strong enamel and naturally healthy-looking teeth.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-4.svg') }}" alt="brushing and flossing icon"></div>
        <p class="text-14">Brushing twice daily and flossing regularly reduces plaque buildup and maintains better overall hygiene.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-5.svg') }}" alt="Smoking and tobacco warning icon"></div>
        <p class="text-14">Smoking and tobacco can deeply stain teeth and negatively affect oral health.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-6.svg') }}" alt="dental-checkup calendar icon"></div>
        <p class="text-14">Routine professional check-ups help maintain long-lasting whitening results.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-7.svg') }}" alt="tooth staining removal icon"></div>
        <p class="text-14">Reduces direct contact and minimizes visible tooth staining.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-8.svg') }}" alt="water glass icon"></div>
        <p class="text-14">Drinking enough water throughout the day washes away food particles and keeps your mouth naturally fresh and clean.</p>
      </div>
    </div>
  </section>



  <!-- FAQ -->
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Common questions about our professional teeth whitening treatments.</p>
    <div class="faq-list">
      @forelse($post->faqs as $faq)
      <div class="faq-item{{ $loop->first ? ' is-open' : '' }}">
        <button class="faq-question" type="button">{{ $faq->question }}<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>{{ $faq->answer }}</p></div>
      </div>
      @empty
      <div class="faq-item is-open">
        <button class="faq-question" type="button">Why do teeth stain?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>In spite of good hygiene practices, your teeth undergo changes and are going to get darker as you age. Coffee, tea, wine, and similar food items can leave stains on your teeth. There are some stains that can also be caused as a side effect of medications. Smoking and chewing tobacco can cause staining of teeth and loss of their luster.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">How long will your teeth whitening last?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Results typically last 1-3 years depending on your diet, oral hygiene, and lifestyle habits like smoking or coffee consumption.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Is teeth whitening the right choice for me?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Most patients with healthy teeth and gums are good candidates. Your dentist will assess your enamel and any restorations during your consultation.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Can whitening cause enamel damage and make teeth brittle?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Professionally supervised whitening is safe for enamel when done correctly. DIY or unsupervised whitening carries a higher risk of sensitivity and damage.</p></div>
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

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'tw', 'dark' => true, 'selectedService' => 'teeth-whitening'])
    </div>
  </section>

@endsection
