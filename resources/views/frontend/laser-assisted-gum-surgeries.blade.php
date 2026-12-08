@extends('layouts.app')

@section('content')

  {{--
    Dedicated template for the Laser-Assisted Gum Surgeries treatment-detail page, ported from
    studiodentaleorg-content.docx. Follows teeth-whitening.blade.php's exact
    section structure/CSS classes — each treatment page has its own template
    file rather than sharing one generic layout. FAQ section is DB-driven
    via the FAQ module (Post::faqs()) instead of hardcoded per page.
  --}}

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('assets/images/laser-gum-surgery-banner.webp') }}); --hero-bg-mobile:url({{ asset('assets/images/laser-gum-surgery-banner.webp') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Precise, Minimally Invasive Gum Treatment' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'World-class BIOLASE laser technology for gum disease and cosmetic gum correction.' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('laser-treatments') }}">Laser Treatments</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Laser-Assisted Gum Surgeries' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO -->
  <section class="features features--left section-tight-top">
    <div class="intro-split-row">
      <div class="intro-photo-col">
        <img src="{{ asset('assets/images/laser-gum-surgery.webp') }}" alt="Laser-Assisted Gum Surgeries at Studio Dentale">
      </div>
      <div class="intro-text-col">
        <p class="intro-eyebrow">Laser Treatments</p>
        <h2 class="intro-heading-36">Laser-Assisted Gum Surgeries at Studio Dentale</h2>
        <p class="intro-copy">Gums are the support system of your teeth, and it's important to maintain them for healthy teeth overall. With new advances in dentistry, laser treatment has become a real blessing — Studio Dentale uses the world's finest soft tissue laser, BIOLASE, to treat gum issues.</p>
        <p class="intro-copy">Laser can kill the bacteria present due to gum disease, reduce deep pockets, and prevent the disease from progressing further. It can also correct cosmetic concerns like a gummy smile — where the gum level sits lower than usual — using the least invasive method available.</p>
      </div>
    </div>
  </section>

  <!-- PRICING -->
  <section class="features features--pricing features--white">
    <p class="journey-eyebrow text-center">Transparent Pricing</p>
    <h2>Laser Gum Surgery Fees</h2>
    <div class="pricing-list">
      <div class="pricing-row"><span class="name">Laser Gum Surgery (per quadrant)</span><span class="dots"></span><span class="price">Ranges from NPR 15,000/- (varies based on the case)</span></div>
    </div>
  </section>

  <!-- MEDIVISION WEBPACK VIDEO SECTION -->
  <section class="webpack-video-section">
    <div class="webpack-video-container">
      <iframe src="https://webpak.medivision.co.uk/container?id=277" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="Dental Implants Video Guide"></iframe>
    </div>
  </section>
  <!-- WHY CHOOSE -->
  <section class="features features--white">
    <h2>What Laser Gum Surgery Can Treat</h2>
    <p class="section-lead-720-top">BIOLASE laser technology helps ease the gum surgery process while achieving precise, reliable results.</p>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Cuts &amp; Removes Diseased Tissue</h3>
        <p>Precisely targets and removes affected gum tissue.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 21s-7-4.5-9.5-9A5.5 5.5 0 0 1 12 6a5.5 5.5 0 0 1 9.5 6c-2.5 4.5-9.5 9-9.5 9z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Sterilises the Area</h3>
        <p>Laser bacterial reduction helps sterilise the treated area.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg></div>
        <h3>Corrects Gummy Smile</h3>
        <p>Depigmentation and gum contouring for a more balanced smile.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Gum Grafting &amp; Osseous Surgery</h3>
        <p>Supports a range of advanced gum-related procedures.</p>
      </div>
    </div>
  </section>

  <!-- WHO CAN BENEFIT -->
  <section class="features features--white">
    <div class="benefit-panel">
      <div class="benefit-panel-text">
        <h2>Who Can Benefit from Laser-Assisted Gum Surgeries?</h2>
        <p class="lead">Laser-assisted gum surgery offers real advantages over traditional methods:</p>
        <ul class="benefit-checklist">
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Less invasive than traditional gum surgery</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Better prognosis in treating gum disease</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Improves and restores your smile</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Precise — only affected tissue is removed</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Faster recovery due to the minimally invasive approach</li>
        </ul>
      </div>
      <div class="benefit-panel-photo"><img src="{{ asset('assets/images/laser-gum-surgery-benefit.webp') }}" alt="Dentist performing laser-assisted gum surgeries procedure"></div>
    </div>
  </section>

  <!-- WHAT TO EXPECT -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Clinical Journey</p>
    <h2>What to Expect During Treatment</h2>
    <div class="journey-grid">
      <div class="journey-step">
        <div class="num">01</div>
        <h3>Anaesthesia</h3>
        <p>Our specialist delivers anaesthesia to numb the treatment area.</p>
      </div>
      <div class="journey-step">
        <div class="num">02</div>
        <h3>Laser Excision</h3>
        <p>Gums are treated using precise laser technology instead of a surgical blade.</p>
      </div>
      <div class="journey-step">
        <div class="num">03</div>
        <h3>Cleansing</h3>
        <p>The affected area is cleansed and any infection is removed.</p>
      </div>
      <div class="journey-step">
        <div class="num">04</div>
        <h3>Closure</h3>
        <p>The region is closed up using sutures, where needed.</p>
      </div>
    </div>
  </section>

  <!-- SMILE TRANSFORMATIONS -->
  @include('frontend.partials.smile-transformations-section')

  <!-- CASE STUDY -->
  <section class="features features--white">
    <div class="case-study">
      <div class="case-study-photo"><img src="{{ asset('assets/images/case-laser-gum.webp') }}" alt="Patient case study"></div>
      <div class="case-study-text">
        <p class="case-study-eyebrow">Case Study</p>
        <blockquote>"Gum diseases can pose numerous problems — but they can be controlled and treated with BIOLASE lasers."</blockquote>
        <p>This patient faced many difficulties due to gum disease, with bleeding and swollen gums among the symptoms.</p>
        <p>At Studio Dentale, we treated his gum disease using a soft tissue laser. He was thrilled with the quick healing, no sutures, and minimal post-operative discomfort — and thankful to finally be rid of swollen, bleeding gums.</p>
      </div>
    </div>
  </section>

  <!-- AFTERCARE GUIDE -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Aftercare Guide</p>
    <h2>Care Instructions After Laser Gum Surgery</h2>
    <p class="section-lead-720-top">Recovery time varies for each person but is usually about a week — follow these instructions closely.</p>
    <div class="features-grid features-grid--tight-20">
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-1.svg') }}" alt="coffee or tee cup icon"></div>
        <p class="text-14">Do not brush or floss the operated area.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-2.svg') }}" alt="toothbrush icon"></div>
        <p class="text-14">Gently rinse your mouth with water and mouthwash.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-3.svg') }}" alt="calcium-rich and fresh foods icon"></div>
        <p class="text-14">Don't rinse or spit too harshly.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-4.svg') }}" alt="brushing and flossing icon"></div>
        <p class="text-14">Eat a soft diet during recovery.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-5.svg') }}" alt="Smoking and tobacco warning icon"></div>
        <p class="text-14">Take medicines exactly as prescribed by the dentist.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-6.svg') }}" alt="dental-checkup calendar icon"></div>
        <p class="text-14">Don't consume nicotine products or alcohol.</p>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="faq-section">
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

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'lgs', 'dark' => true, 'selectedService' => 'laser'])
    </div>
  </section>

@endsection
