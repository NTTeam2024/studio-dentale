@extends('layouts.app')

@section('content')

  {{--
    Dedicated template for the Porcelain Veneers treatment-detail page, ported from
    studiodentaleorg-content.docx. Follows teeth-whitening.blade.php's exact
    section structure/CSS classes — each treatment page has its own template
    file rather than sharing one generic layout. FAQ section is DB-driven
    via the FAQ module (Post::faqs()) instead of hardcoded per page.
  --}}

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('assets/images/veneers-banner.webp') }}); --hero-bg-mobile:url({{ asset('assets/images/veneers-banner.webp') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Refine Shape, Colour, and Proportion' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'A thin, custom-made layer of porcelain that transforms chipped, gapped, or discoloured front teeth.' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('cosmetic-dentistry') }}">Cosmetic Dentistry</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Porcelain Veneers' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO -->
  <section class="features features--left section-tight-top">
    <div class="intro-split-row">
      <div class="intro-photo-col">
        <img src="{{ asset('uploads/page/porcelain-veneers.jpg') }}" alt="Porcelain Veneers at Studio Dentale">
      </div>
      <div class="intro-text-col">
        <p class="intro-eyebrow">Cosmetic Dentistry</p>
        <h2 class="intro-heading-36">Porcelain Veneers at Studio Dentale</h2>
        <p class="intro-copy">A veneer is a very thin layer of porcelain, custom made and permanently attached to your tooth. It's much thinner than a crown, so our dentist only needs to remove a small amount of the tooth surface — and the porcelain is matched to your existing teeth so it blends in seamlessly.</p>
        <p class="intro-copy">There are many reasons we recommend porcelain veneers to improve the look of your teeth: chipped teeth from sports injuries or accidents, gaps between front teeth, discoloured front teeth, or in some special cases after root canal treatment.</p>
      </div>
    </div>
  </section>
  <!-- PRICING -->
  <section class="features features--pricing features--white">
    <p class="journey-eyebrow text-center">Transparent Pricing</p>
    <h2>Porcelain Veneer Fees</h2>
    <div class="pricing-list">
      <div class="pricing-row"><span class="name">Composite Veneer (per tooth)</span><span class="dots"></span><span class="price">NPR 8,000/-</span></div>
      <div class="pricing-row"><span class="name">E-max Veneer</span><span class="dots"></span><span class="price">NPR 28,000/-</span></div>
      <div class="pricing-row"><span class="name">Empress Veneer</span><span class="dots"></span><span class="price">NPR 22,000/-</span></div>
    </div>
  </section>

  <!-- MEDIVISION WEBPACK VIDEO SECTION -->
  <section class="webpack-video-section">
    <div class="webpack-video-container">
      <iframe src="https://webpak.medivision.co.uk/container?id=165" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="Porcelain Veneers Video Guide"></iframe>
    </div>
  </section>

  <!-- WHY CHOOSE -->
  <section class="features features--white">
    <h2>Porcelain Veneer vs. Crown — What's the Difference?</h2>
    <p class="section-lead-720-top">Both are made from porcelain, but they serve very different purposes.</p>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Minimal Tooth Reduction</h3>
        <p>A veneer is attached to just the front of the tooth, so far less enamel needs to be removed than for a crown.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Natural, Seamless Blend</h3>
        <p>Porcelain is shade-matched to your existing teeth for a result that looks completely natural.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Long-Lasting</h3>
        <p>With proper care, porcelain veneers can last 10 years or more.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg></div>
        <h3>Stain Resistant</h3>
        <p>Porcelain resists staining far better than natural enamel or composite alternatives.</p>
      </div>
    </div>
  </section>

  <!-- WHO CAN BENEFIT -->
  <section class="features features--white">
    <div class="benefit-panel">
      <div class="benefit-panel-text">
        <h2>Who Can Benefit from Porcelain Veneers?</h2>
        <p class="lead">Veneers preserve the maximum amount of natural tooth structure while delivering a dramatic aesthetic improvement. Ideal for:</p>
        <ul class="benefit-checklist">
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Discoloured or worn-down teeth</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Chipped teeth</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Minor gaps between front teeth</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Minor misaligned or irregularly shaped front teeth</li>
        </ul>
      </div>
      <div class="benefit-panel-photo"><img src="{{ asset('assets/images/cosmetic-preview.webp') }}" alt="Dentist performing porcelain veneers procedure"></div>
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
        <p>We assess your teeth and discuss the shape, shade, and result you're hoping for.</p>
      </div>
      <div class="journey-step">
        <div class="num">02</div>
        <h3>Tooth Preparation</h3>
        <p>A small amount of the tooth surface is gently reshaped to make room for the veneer.</p>
      </div>
      <div class="journey-step">
        <div class="num">03</div>
        <h3>Custom Fabrication</h3>
        <p>Your veneers are crafted in the lab to match your natural teeth precisely.</p>
      </div>
      <div class="journey-step">
        <div class="num">04</div>
        <h3>Bonding</h3>
        <p>Veneers are permanently bonded in place for a seamless, natural-looking smile.</p>
      </div>
    </div>
  </section>

  <!-- SMILE TRANSFORMATIONS -->
  @include('frontend.partials.smile-transformations-section')

  <!-- CASE STUDY -->
  <section class="features features--white">
    <div class="case-study">
      <div class="case-study-photo"><img src="{{ asset('assets/images/case-veneers.webp') }}" alt="Patient case study"></div>
      <div class="case-study-text">
        <p class="case-study-eyebrow">Case Study</p>
        <blockquote>"Lucky are the ones who are blessed with beautiful pearly whites and a healthy smile."</blockquote>
        <p>This young patient's front teeth were smaller than usual, and two of them had interchanged position — leaving her unhappy with her smile.</p>
        <p>At Studio Dentale, we placed porcelain veneers on her upper front teeth, correcting the shape and choosing the ideal colour shade. She was extremely happy with her new smile.</p>
      </div>
    </div>
  </section>

  <!-- AFTERCARE GUIDE -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Aftercare Guide</p>
    <h2>Post-Operative Care for Dental Veneers</h2>
    <p class="section-lead-720-top">A few simple habits will help your veneers look their best for years to come.</p>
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
        <p class="text-14">Avoid biting on hard food substances.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-6.svg') }}" alt="dental-checkup calendar icon"></div>
        <p class="text-14">Wear a night guard if you have a habit of night grinding or clenching.</p>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Common questions about porcelain veneers.</p>
    <div class="faq-list">
      @forelse($post->faqs as $faq)
      <div class="faq-item @if($loop->first) is-open @endif">
        <button class="faq-question" type="button">{{ $faq->question }}<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>{{ $faq->answer }}</p></div>
      </div>
      @empty
      <div class="faq-item is-open">
        <button class="faq-question" type="button">How long does a porcelain veneer last?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Recent studies show porcelain veneers can last at least 10 years, sometimes even 20, with regular check-ups and proper daily care.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">What type of veneers are available?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>The most common are Composite Veneers (made chairside from tooth-coloured composite) and Porcelain Veneers (made in the lab from a customised impression).</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">When are dental veneers needed?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>For discoloured, worn-down, chipped, minor gapped, or irregularly shaped front teeth.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">What are the advantages of veneers?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Minimum tooth preparation, improved appearance, treating multiple aesthetic issues in less time, healthy gum response, and stain resistance.</p></div>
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

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'pv', 'dark' => true, 'selectedService' => 'cosmetic'])
    </div>
  </section>

@endsection
