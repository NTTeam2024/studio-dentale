@extends('layouts.app')

@section('content')

  {{--
    Dedicated template for the Smile Makeover treatment-detail page, ported from
    studiodentaleorg-content.docx. Follows teeth-whitening.blade.php's exact
    section structure/CSS classes — each treatment page has its own template
    file rather than sharing one generic layout. FAQ section is DB-driven
    via the FAQ module (Post::faqs()) instead of hardcoded per page.
  --}}

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('assets/images/smile-makeover-banner.webp') }}); --hero-bg-mobile:url({{ asset('assets/images/smile-makeover-banner.webp') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'A Personalised Plan for a Complete Smile Transformation' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'Combining whitening, veneers, bonding, and more into one plan designed around your goals.' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('cosmetic-dentistry') }}">Cosmetic Dentistry</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Smile Makeover' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO -->
  <section class="features features--left section-tight-top">
    <div class="intro-split-row">
      <div class="intro-photo-col">
        <img src="{{ asset('uploads/page/smile-makeover.jpg') }}" alt="Smile Makeover at Studio Dentale">
      </div>
      <div class="intro-text-col">
        <p class="intro-eyebrow">Cosmetic Dentistry</p>
        <h2 class="intro-heading-36">Smile Makeovers at Studio Dentale</h2>
        <p class="intro-copy">A smile makeover is a cosmetic plan that recreates or redesigns your smile — brighter, in the right shape and size, and in correct alignment. Smile transformations are very real at Studio Dentale, thanks to advanced technology and our team's expertise.</p>
        <p class="intro-copy">Your cosmetic dentist considers skin tone, facial appearance, hair colour, and tooth colour, size, and shape to suggest a plan that ends with the most natural-looking smile possible — a process sometimes called smile design.</p>
      </div>
    </div>
  </section>
    <!-- PRICING -->
  <section class="features features--pricing features--white">
    <p class="journey-eyebrow text-center">Transparent Pricing</p>
    <h2>Smile Makeover Fees</h2>
    <div class="pricing-list">
      <div class="pricing-row"><span class="name">Digital Smile Makeover Consult with Treatment Planning</span><span class="dots"></span><span class="price">NPR 5,000/-</span></div>
      <div class="pricing-row"><span class="name">DSD Planning</span><span class="dots"></span><span class="price">NPR 10,000/-</span></div>
    </div>
  </section>

  <!-- MEDIVISION WEBPACK VIDEO SECTION -->
  <section class="webpack-video-section">
    <div class="webpack-video-container">
      <iframe src="https://webpak.medivision.co.uk/container?id=121" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="Dental Implants Video Guide"></iframe>
    </div>
  </section>
  <!-- WHY CHOOSE -->
  <section class="features features--white">
    <h2>What Can a Smile Makeover Include?</h2>
    <p class="section-lead-720-top">Every smile makeover is unique, built from a combination of treatments tailored to you.</p>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Composite Bonding</h3>
        <p>Changes the shape and colour of teeth as part of your makeover.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg></div>
        <h3>Teeth Whitening</h3>
        <p>Lightens the shade of your teeth for a brighter overall result.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Veneers</h3>
        <p>Refines shape, colour, and proportion of your front teeth.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 21s-7-4.5-9.5-9A5.5 5.5 0 0 1 12 6a5.5 5.5 0 0 1 9.5 6c-2.5 4.5-9.5 9-9.5 9z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Implants</h3>
        <p>Replaces damaged or missing teeth as part of the wider plan.</p>
      </div>
    </div>
  </section>

  <!-- WHO CAN BENEFIT -->
  <section class="features features--white">
    <div class="benefit-panel">
      <div class="benefit-panel-text">
        <h2>Who Can Benefit from Smile Makeover?</h2>
        <p class="lead">A smile makeover is ideal for anyone who isn't confident about their smile due to staining, chipping, or alignment issues. Especially valuable for:</p>
        <ul class="benefit-checklist">
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Patients wanting to address multiple smile concerns in one coordinated plan</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Anyone preparing for a major life event (wedding, milestone celebration)</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Patients who've tried single treatments and want a complete transformation</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Anyone ready for a personalised, expert-guided smile design consultation</li>
        </ul>
      </div>
      <div class="benefit-panel-photo"><img src="{{ asset('assets/images/makeover-benefit.webp') }}" alt="Dentist performing smile makeover procedure"></div>
    </div>
  </section>

  <!-- WHAT TO EXPECT -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Clinical Journey</p>
    <h2>What to Expect During Treatment</h2>
    <div class="journey-grid">
      <div class="journey-step">
        <div class="num">01</div>
        <h3>Initial Consultation</h3>
        <p>A full assessment determines the health of your teeth and what's needed to achieve your goals.</p>
      </div>
      <div class="journey-step">
        <div class="num">02</div>
        <h3>Smile Preview</h3>
        <p>Impressions and digital imaging create a preview of your expected "after" result.</p>
      </div>
      <div class="journey-step">
        <div class="num">03</div>
        <h3>Treatment Planning</h3>
        <p>A written plan and timeline is created, tailored entirely to you.</p>
      </div>
      <div class="journey-step">
        <div class="num">04</div>
        <h3>Transformation</h3>
        <p>Your plan is carried out step by step, from a single visit to several months, depending on scope.</p>
      </div>
    </div>
  </section>

  <!-- SMILE TRANSFORMATIONS -->
  @include('frontend.partials.smile-transformations-section')


  <!-- CASE STUDY -->
  <section class="features features--white">
    <div class="case-study">
      <div class="case-study-photo"><img src="{{ asset('assets/images/case-makeover.webp') }}" alt="Patient case study"></div>
      <div class="case-study-text">
        <p class="case-study-eyebrow">Case Study</p>
        <blockquote>"All makeovers should be about enhancing who you are."</blockquote>
        <p>This patient wished for a beautiful, healthy smile but worried a complete change would alter her face. We digitally designed her new smile and showed her the result first.</p>
        <p>She was thrilled with what she saw and went ahead with the smile makeover — walking away with a smile she can proudly show off.</p>
      </div>
    </div>
  </section>

  <!-- AFTERCARE GUIDE -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Aftercare Guide</p>
    <h2>Maintaining Your New Smile</h2>
    <p class="section-lead-720-top">Your cosmetic dentist is the ultimate authority on caring for your results — here's where to start.</p>
    <div class="features-grid features-grid--tight-20">
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-1.svg') }}" alt="coffee or tee cup icon"></div>
        <p class="text-14">Avoid highly abrasive toothpaste and brushes, which can scratch veneers and restorative work.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-2.svg') }}" alt="toothbrush icon"></div>
        <p class="text-14">Floss daily — especially important for maintaining healthy gums around veneers.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-3.svg') }}" alt="calcium-rich and fresh foods icon"></div>
        <p class="text-14">Choose an alcohol-free mouthwash, as alcohol can affect composite fillings over time.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-4.svg') }}" alt="brushing and flossing icon"></div>
        <p class="text-14">Limit staining foods and drinks like coffee, tea, wine, and anything with strong colour.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-5.svg') }}" alt="Smoking and tobacco warning icon"></div>
        <p class="text-14">Limit sugar intake, snacking between meals, and alcohol consumption.</p>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Common questions about smile makeovers.</p>
    <div class="faq-list">
      @forelse($post->faqs as $faq)
      <div class="faq-item @if($loop->first) is-open @endif">
        <button class="faq-question" type="button">{{ $faq->question }}<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>{{ $faq->answer }}</p></div>
      </div>
      @empty
      <div class="faq-item is-open">
        <button class="faq-question" type="button">What is the duration of treatment for a smile makeover?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Every smile makeover is unique — a written treatment plan with timelines is provided after a detailed consultation.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">What treatment options are included in smile makeovers?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Teeth whitening, dental implants, white fillings, bridgework, porcelain veneers, tooth bonding, crowns, and Invisalign can all be part of a smile makeover.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">How long do smile makeovers last?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>With good care and hygiene practices, the results of a smile makeover can last a very long time.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Who is a good candidate for a smile makeover?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Anyone who isn't confident about their smile due to staining, chipping, or alignment issues is a good candidate.</p></div>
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

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'sm', 'dark' => true, 'selectedService' => 'cosmetic'])
    </div>
  </section>

@endsection
