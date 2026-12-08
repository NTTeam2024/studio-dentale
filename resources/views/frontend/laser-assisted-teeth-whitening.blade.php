@extends('layouts.app')

@section('content')

  {{--
    Dedicated template for the Laser-Assisted Teeth Whitening treatment-detail page, ported from
    studiodentaleorg-content.docx. Follows teeth-whitening.blade.php's exact
    section structure/CSS classes — each treatment page has its own template
    file rather than sharing one generic layout. FAQ section is DB-driven
    via the FAQ module (Post::faqs()) instead of hardcoded per page.
  --}}

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('uploads/page/laser-teeth-whitening-banner.jpg') }}); --hero-bg-mobile:url({{ asset('uploads/page/laser-teeth-whitening-banner.jpg') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Brighter Teeth, Faster — Powered by Laser Technology' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'A comfortable, effective way to enhance your smile in a single visit.' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('pediatric-dentistry') }}">Pediatric &amp; Specialized Care</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Laser-Assisted Teeth Whitening' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO -->
  <section class="features features--left section-tight-top">
    <div class="intro-split-row">
      <div class="intro-photo-col">
        <img src="{{ asset('uploads/page/laser-assisted-teeth-whitening.jpg') }}" alt="Laser-Assisted Teeth Whitening at Studio Dentale">
      </div>
      <div class="intro-text-col">
        <p class="intro-eyebrow">Pediatric &amp; Specialized Care</p>
        <h2 class="intro-heading-36">Laser-Assisted Teeth Whitening at Studio Dentale</h2>
        <p class="intro-copy">Laser therapies are widely used in clinical and corrective medical procedures, and the same is true in dentistry. Teeth whitening is a common cosmetic use of laser technology, alongside several other treatments.</p>
        <p class="intro-copy">If dental drills and machines make you apprehensive, laser dentistry might be the answer. It's regularly preferred by patients as it's more comfortable, effective, and reasonably economical compared to other dental treatments — light energy is focused precisely on the treatment area, avoiding the need for traditional instrumentation.</p>
      </div>
    </div>
  </section>

  <!-- PRICING -->
  <section class="features features--pricing features--white">
    <p class="journey-eyebrow text-center">Transparent Pricing</p>
    <h2>Laser Teeth Whitening Fees</h2>
    <div class="pricing-list">
      <div class="pricing-row"><span class="name">Laser-Assisted Teeth Whitening</span><span class="dots"></span><span class="price">Ranges around NPR 30,000/-</span></div>
    </div>
  </section>

  <!-- MEDIVISION WEBPACK VIDEO SECTION -->
  <section class="webpack-video-section">
    <div class="webpack-video-container">
      <iframe src="https://webpak.medivision.co.uk/container?id=231" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="Dental Implants Video Guide"></iframe>
    </div>
  </section>
  <!-- WHY CHOOSE -->
  <section class="features features--white">
    <h2>Benefits of Laser Whitening</h2>
    <p class="section-lead-720-top">Lasers make the whitening experience faster and considerably more comfortable.</p>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M13 2L4 14h6l-1 8 9-12h-6l1-8z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Pain-Free Experience</h3>
        <p>The biggest advantage of laser treatments — minimal discomfort throughout.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M12 7v5l3.5 2" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Faster Results</h3>
        <p>Lasers work faster than traditional methods, speeding up the whitening process.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>No Sedation Needed</h3>
        <p>Minor laser procedures are performed in a conscious, comfortable state.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg></div>
        <h3>Less Post-Op Discomfort</h3>
        <p>Reduced apprehension and discomfort compared to traditional treatment.</p>
      </div>
    </div>
  </section>

  <!-- WHO CAN BENEFIT -->
  <section class="features features--white">
    <div class="benefit-panel">
      <div class="benefit-panel-text">
        <h2>Who Can Benefit from Laser-Assisted Teeth Whitening?</h2>
        <p class="lead">Laser-assisted whitening is a great option for:</p>
        <ul class="benefit-checklist">
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Anyone wanting a brighter smile in a single visit</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Patients apprehensive about dental drills and machines</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Anyone seeking a faster, more comfortable whitening experience</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Patients looking for a treatment with minimal post-operative discomfort</li>
        </ul>
      </div>
      <div class="benefit-panel-photo"><img src="{{ asset('assets/images/laser-preview.webp') }}" alt="Dentist performing laser-assisted teeth whitening procedure"></div>
    </div>
  </section>

  <!-- WHAT TO EXPECT -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Clinical Journey</p>
    <h2>What to Expect During Treatment</h2>
    <div class="journey-grid">
      <div class="journey-step">
        <div class="num">01</div>
        <h3>Mouth Guard Placement</h3>
        <p>A mouth block is placed to keep your mouth comfortably open during the procedure.</p>
      </div>
      <div class="journey-step">
        <div class="num">02</div>
        <h3>Gum Protection</h3>
        <p>A protective layer is applied to your gums to shield them from the bleaching agent.</p>
      </div>
      <div class="journey-step">
        <div class="num">03</div>
        <h3>Whitening Gel Applied</h3>
        <p>Our specialist applies the whitening gel to the surfaces of your teeth.</p>
      </div>
      <div class="journey-step">
        <div class="num">04</div>
        <h3>Laser Activation</h3>
        <p>A pen-like laser activates the whitening gel across your tooth surfaces until the desired shade is achieved.</p>
      </div>
    </div>
  </section>

  <!-- SMILE TRANSFORMATIONS -->
  @include('frontend.partials.smile-transformations-section')

  <!-- CASE STUDY -->
  <section class="features features--white">
    <div class="case-study">
      <div class="case-study-photo"><img src="{{ asset('assets/images/case-laser-whitening.webp') }}" alt="Patient case study"></div>
      <div class="case-study-text">
        <p class="case-study-eyebrow">Case Study</p>
        <blockquote>"A pain-free path to a brighter smile."</blockquote>
        <p>For a laser whitening session, patients are booked in for an hour-long procedure — a concentrated gel is placed on the tooth surfaces, and the laser speeds up and enhances the whitening process.</p>
        <p>Once the desired shade is achieved, the gel is suctioned out and the mouth is rinsed clean, leaving a visibly brighter smile.</p>
      </div>
    </div>
  </section>

  <!-- AFTERCARE GUIDE -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Aftercare Guide</p>
    <h2>After Your Laser Whitening Session</h2>
    <p class="section-lead-720-top">Lasers ensure a clean, low-risk healing process with minimal aftercare needed.</p>
    <div class="features-grid features-grid--tight-20">
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-1.svg') }}" alt="coffee or tee cup icon"></div>
        <p class="text-14">Expect minimal bleeding and no open wounds after the procedure.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-2.svg') }}" alt="toothbrush icon"></div>
        <p class="text-14">Any mild discomfort or swelling typically subsides quickly.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-3.svg') }}" alt="calcium-rich and fresh foods icon"></div>
        <p class="text-14">Visit our specialist if severe pain or swelling doesn't subside in a few days.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-4.svg') }}" alt="brushing and flossing icon"></div>
        <p class="text-14">Maintain your regular oral hygiene routine to preserve your results.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-5.svg') }}" alt="Smoking and tobacco warning icon"></div>
        <p class="text-14">Avoid heavily staining foods and drinks in the days following treatment.</p>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Common questions about laser-assisted teeth whitening.</p>
    <div class="faq-list">
      @forelse($post->faqs as $faq)
      <div class="faq-item @if($loop->first) is-open @endif">
        <button class="faq-question" type="button">{{ $faq->question }}<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>{{ $faq->answer }}</p></div>
      </div>
      @empty
      <div class="faq-item is-open">
        <button class="faq-question" type="button">Is laser teeth whitening painful?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>No — it's a minimally invasive, pain-free procedure with little to no discomfort.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">How long does the procedure take?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>A typical laser whitening session takes about an hour, completed in a single visit.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Is sedation required?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>No — minor laser procedures like whitening are performed in a conscious, comfortable state without sedation.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Are there side effects?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Lasers cause less bleeding and swelling than traditional methods, with minimal post-operative discomfort.</p></div>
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

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'law', 'dark' => true, 'selectedService' => 'laser'])
    </div>
  </section>

@endsection
