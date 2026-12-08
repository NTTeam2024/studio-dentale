@extends('layouts.app')

@section('content')

  {{--
    Dedicated template for the Dental Implants treatment-detail page, ported from
    studiodentaleorg-content.docx. Follows teeth-whitening.blade.php's exact
    section structure/CSS classes — each treatment page has its own template
    file rather than sharing one generic layout. FAQ section is DB-driven
    via the FAQ module (Post::faqs()) instead of hardcoded per page.
  --}}

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('uploads/page/f0b5d424-dental-implant-banner.jpg') }}); --hero-bg-mobile:url({{ asset('uploads/page/f0b5d424-dental-implant-banner.jpg') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'A Permanent, Natural-Feeling Replacement' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'Titanium tooth roots that restore your bite, confidence, and smile for the long term.' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('general-dentistry') }}">General Dentistry</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Dental Implants' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO -->
  <section class="features features--left section-tight-top">
    <div class="intro-split-row">
      <div class="intro-photo-col">
        <img src="{{ asset('uploads/page/dental-implant.jpg') }}" alt="Dental Implants at Studio Dentale">
      </div>
      <div class="intro-text-col">
        <p class="intro-eyebrow">General Dentistry</p>
        <h2 class="intro-heading-36">Dental Implants at Studio Dentale</h2>
        <p class="intro-copy">We lose teeth for many reasons — injury, decay, gum disease, or age — but no matter the cause, missing teeth should be replaced for both aesthetic and functional reasons.</p>
        <p class="intro-copy">Dental implants are the cutting-edge method for replacing missing teeth. A titanium 'artificial tooth root' sits in the jawbone, giving a strong foundation for a crown, bridge, or denture to be placed just like a natural tooth. Multiple implants can also replace several teeth at once.</p>
      </div>
    </div>
  </section>
  <!-- PRICING -->
  <section class="features features--pricing features--white">
    <p class="journey-eyebrow text-center">Transparent Pricing</p>
    <h2>Dental Implant Fees</h2>
    <div class="pricing-list">
      <div class="pricing-row"><span class="name">Dental Implant with Crown (Per Tooth)</span><span class="dots"></span><span class="price">Starts at NPR 1,20,000/-</span></div>
      <div class="pricing-row"><span class="name">Dental Implant Crown</span><span class="dots"></span><span class="price">Ranges from NPR 27,000 to NPR 50,000/-</span></div>
      <div class="pricing-row"><span class="name">Implant Hybrid Prosthesis</span><span class="dots"></span><span class="price">Ranges from NPR 12,000 to NPR 20,000/-</span></div>
    </div>
  </section>

  <!-- MEDIVISION WEBPACK VIDEO SECTION -->
  <section class="webpack-video-section">
    <div class="webpack-video-container">
      <iframe src="https://webpak.medivision.co.uk/container?id=119" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="Dental Implants Video Guide"></iframe>
    </div>
  </section>

  <!-- WHY CHOOSE -->
  <section class="features features--white">
    <h2>Why Choose Dental Implants?</h2>
    <p class="section-lead-720-top">Whether you're missing one tooth or several, implants are preferred by dentists and patients alike.</p>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Permanent Solution</h3>
        <p>A titanium root integrates with your jawbone for a long-term, stable result.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg></div>
        <h3>Natural Look &amp; Feel</h3>
        <p>Designed to look, feel, and function like your natural teeth.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Flexible for Any Case</h3>
        <p>From a single tooth to a full arch, implants adapt to your specific needs.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Protects Surrounding Teeth</h3>
        <p>Unlike a bridge, implants don't rely on adjacent teeth for support.</p>
      </div>
    </div>
  </section>

  <!-- WHO CAN BENEFIT -->
  <section class="features features--white">
    <div class="benefit-panel">
      <div class="benefit-panel-text">
        <h2>Who Can Benefit from Dental Implants?</h2>
        <p class="lead">Dental implants are an extremely adaptable tooth-replacement option, ideal for:</p>
        <ul class="benefit-checklist">
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Patients missing one tooth, several teeth, or all of their teeth</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Anyone wanting a permanent alternative to removable dentures</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Patients with adequate bone density (or candidates for bone grafting)</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Anyone over 18, once jaw growth is complete</li>
        </ul>
      </div>
      <div class="benefit-panel-photo"><img src="{{ asset('assets/images/implants-benefit.webp') }}" alt="Dentist performing dental implants procedure"></div>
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
        <p>A complete assessment, X-rays, and 3D CT scan plan your implant surgery.</p>
      </div>
      <div class="journey-step">
        <div class="num">02</div>
        <h3>Extraction &amp; Placement</h3>
        <p>Any damaged tooth is removed and the implant is placed, with bone grafting if needed.</p>
      </div>
      <div class="journey-step">
        <div class="num">03</div>
        <h3>Healing (Osseointegration)</h3>
        <p>The bone grows around the implant over several months, securing it firmly in place.</p>
      </div>
      <div class="journey-step">
        <div class="num">04</div>
        <h3>Abutment &amp; Crown</h3>
        <p>Once secure, an abutment and custom crown complete your new tooth.</p>
      </div>
    </div>
  </section>

  <!-- SMILE TRANSFORMATIONS -->
  @include('frontend.partials.smile-transformations-section')

  <!-- CASE STUDY -->
  <section class="features features--white">
    <div class="case-study">
      <div class="case-study-photo"><img src="{{ asset('assets/images/case-implants.webp') }}" alt="Patient case study"></div>
      <div class="case-study-text">
        <p class="case-study-eyebrow">Case Study</p>
        <blockquote>"Everyone realizes the importance of something once it is lost."</blockquote>
        <p>This young patient met with an unfortunate accident and lost one of his front teeth — never imagining he'd have to live with a missing tooth at such a young age.</p>
        <p>A dental implant was the ideal permanent, fixed solution. We were able to restore his missing smile, and he was relieved he no longer had to live with a gap.</p>
      </div>
    </div>
  </section>

  <!-- AFTERCARE GUIDE -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Aftercare Guide</p>
    <h2>Caring for Your Dental Implant</h2>
    <p class="section-lead-720-top">A few consistent habits ensure your implant stays secure and healthy for years to come.</p>
    <div class="features-grid features-grid--tight-20">
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-1.svg') }}" alt="coffee or tee cup icon"></div>
        <p class="text-14">Brush and floss daily to keep gum tissue around the implant clean and infection-free.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-2.svg') }}" alt="toothbrush icon"></div>
        <p class="text-14">Use an oscillating brush to reach between teeth, gums, and the implant itself.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-3.svg') }}" alt="calcium-rich and fresh foods icon"></div>
        <p class="text-14">Keep up with regular dental check-ups to confirm your implant is working properly.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-4.svg') }}" alt="brushing and flossing icon"></div>
        <p class="text-14">Avoid biting hard objects that could damage the implant crown.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-5.svg') }}" alt="Smoking and tobacco warning icon"></div>
        <p class="text-14">Avoid tobacco, which increases the risk of complications.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-6.svg') }}" alt="dental-checkup calendar icon"></div>
        <p class="text-14">Seek treatment promptly if you have a teeth grinding or clenching habit.</p>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Common questions about dental implants.</p>
    <div class="faq-list">
      @forelse($post->faqs as $faq)
      <div class="faq-item @if($loop->first) is-open @endif">
        <button class="faq-question" type="button">{{ $faq->question }}<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>{{ $faq->answer }}</p></div>
      </div>
      @empty
      <div class="faq-item is-open">
        <button class="faq-question" type="button">Is dental implant treatment painful?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Local anaesthesia keeps the treatment area numb throughout, so you shouldn't feel pain — only pressure or vibration. Soft foods are usually advised for a few days after.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">What is the total duration of treatment?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Treatment is customised for each patient, but typically ranges from 8-10 weeks from implant placement to the final crown, occasionally longer for complex cases.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">How long do dental implants last?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>With the right care and maintenance, a dental implant should last a lifetime, with annual x-ray reviews recommended alongside your regular check-ups.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">What is the right age for dental implant treatment?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Dental implants are suitable for any age except individuals below 18, as the jaw is still developing.</p></div>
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

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'di', 'dark' => true, 'selectedService' => 'implants'])
    </div>
  </section>

@endsection
