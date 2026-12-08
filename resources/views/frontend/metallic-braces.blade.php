@extends('layouts.app')

@section('content')

  {{--
    Dedicated template for the Metal Braces treatment-detail page, ported from
    studiodentaleorg-content.docx. Follows teeth-whitening.blade.php's exact
    section structure/CSS classes — each treatment page has its own template
    file rather than sharing one generic layout. FAQ section is DB-driven
    via the FAQ module (Post::faqs()) instead of hardcoded per page.
  --}}

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('uploads/page/f92f78bb-metallic-braces-banner-1.jpg') }}); --hero-bg-mobile:url({{ asset('uploads/page/f92f78bb-metallic-braces-banner-1.jpg') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Reliable, Time-Tested Orthodontic Treatment' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'Traditional braces that gradually straighten teeth and correct bite alignment.' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('orthodontics') }}">Orthodontics</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Metal Braces' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO -->
  <section class="features features--left section-tight-top">
    <div class="intro-split-row">
      <div class="intro-photo-col">
        <img src="{{ asset('uploads/page/metallic-braces.jpg') }}" alt="Metal Braces at Studio Dentale">
      </div>
      <div class="intro-text-col">
        <p class="intro-eyebrow">Orthodontics</p>
        <h2 class="intro-heading-36">Metal Braces at Studio Dentale</h2>
        <p class="intro-copy">Wanting a perfect smile is everyone's wish, and malaligned teeth can be a hindrance to achieving it. Metal Braces — also known as traditional braces — help correct malocclusion of teeth and jaws.</p>
        <p class="intro-copy">Orthodontic treatment can correct gaps between teeth, crowding, forwardly placed teeth, improper overlap of teeth, and improper jaw position. Metallic brackets are placed on the front of the teeth, applying gentle force to move them into proper position.</p>
      </div>
    </div>
  </section>

  <!-- PRICING -->
  <section class="features features--pricing features--white">
    <p class="journey-eyebrow text-center">Transparent Pricing</p>
    <h2>Metal Braces Fees</h2>
    <div class="pricing-list">
      <div class="pricing-row"><span class="name">Metal Braces Treatment</span><span class="dots"></span><span class="price">Ranges from NPR 1,00,000 to NPR 1,80,000/-</span></div>
    </div>
  </section>

  <!-- MEDIVISION WEBPACK VIDEO SECTION -->
  <section class="webpack-video-section">
    <div class="webpack-video-container">
      <iframe src="https://webpak.medivision.co.uk/container?id=145" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="Dental Implants Video Guide"></iframe>
    </div>
  </section>
  
  <!-- WHY CHOOSE -->
  <section class="features features--white">
    <h2>Why Choose Metal Braces?</h2>
    <p class="section-lead-720-top">Orthodontic treatment is best done on time — waiting only makes correction take longer.</p>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Proven &amp; Reliable</h3>
        <p>Metal Braces can correct even difficult teeth-alignment cases.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Cost Effective</h3>
        <p>Comparatively more affordable than other orthodontic treatment options.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Effective at Any Age</h3>
        <p>Suitable for children and adults, though ideal during the growing years.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg></div>
        <h3>Long-Lasting Results</h3>
        <p>A retainer after treatment keeps your new smile in place.</p>
      </div>
    </div>
  </section>

  <!-- WHO CAN BENEFIT -->
  <section class="features features--white">
    <div class="benefit-panel">
      <div class="benefit-panel-text">
        <h2>Who Can Benefit from Metal Braces?</h2>
        <p class="lead">Benefits of Metal Braces include:</p>
        <ul class="benefit-checklist">
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Corrects difficult teeth-alignment cases</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Cost less than other orthodontic treatment options</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> More affordable overall</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Helps you achieve your ideal smile</li>
        </ul>
      </div>
      <div class="benefit-panel-photo"><img src="{{ asset('assets/images/orthodontics-banner.webp') }}" alt="Dentist performing metal braces procedure"></div>
    </div>
  </section>

  <!-- WHAT TO EXPECT -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Clinical Journey</p>
    <h2>What to Expect During Treatment</h2>
    <div class="journey-grid">
      <div class="journey-step">
        <div class="num">01</div>
        <h3>Assessment</h3>
        <p>We evaluate your bite and teeth position to plan your treatment.</p>
      </div>
      <div class="journey-step">
        <div class="num">02</div>
        <h3>Bracket Placement</h3>
        <p>Metallic brackets are placed on the front of your teeth.</p>
      </div>
      <div class="journey-step">
        <div class="num">03</div>
        <h3>Ongoing Adjustments</h3>
        <p>Regular visits fine-tune the force applied to gradually move your teeth.</p>
      </div>
      <div class="journey-step">
        <div class="num">04</div>
        <h3>Retention</h3>
        <p>Once treatment is complete, a retainer keeps your teeth in their new position.</p>
      </div>
    </div>
  </section>

  <!-- SMILE TRANSFORMATIONS -->
  @include('frontend.partials.smile-transformations-section')

  <!-- CASE STUDY -->
  <section class="features features--white">
    <div class="case-study">
      <div class="case-study-photo"><img src="{{ asset('assets/images/case-metal.webp') }}" alt="Patient case study"></div>
      <div class="case-study-text">
        <p class="case-study-eyebrow">Case Study</p>
        <blockquote>"Having improperly positioned teeth is no one's fault — but not correcting it on time is."</blockquote>
        <p>Orthodontic treatment is most efficient during the growing years, when jaws are still developing and correction takes less time.</p>
        <p>Patients who complete treatment with metal braces consistently report improved confidence in their smile and easier brushing and flossing.</p>
      </div>
    </div>
  </section>

  <!-- AFTERCARE GUIDE -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Aftercare Guide</p>
    <h2>Care Instructions During Orthodontic Treatment</h2>
    <p class="section-lead-720-top">Any ongoing dental treatment needs a little extra care.</p>
    <div class="features-grid features-grid--tight-20">
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-1.svg') }}" alt="coffee or tee cup icon"></div>
        <p class="text-14">Brush twice daily using an orthodontic toothbrush and fluoridated toothpaste.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-2.svg') }}" alt="toothbrush icon"></div>
        <p class="text-14">Rinse each time after eating.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-3.svg') }}" alt="calcium-rich and fresh foods icon"></div>
        <p class="text-14">Use an interdental brush to remove food stuck between teeth and braces.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-4.svg') }}" alt="brushing and flossing icon"></div>
        <p class="text-14">Avoid overly sticky or hard foods.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-5.svg') }}" alt="Smoking and tobacco warning icon"></div>
        <p class="text-14">Follow your dental appointment schedule closely.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-6.svg') }}" alt="dental-checkup calendar icon"></div>
        <p class="text-14">Follow all instructions from your dentist to avoid prolonging treatment.</p>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Common questions about metal braces.</p>
    <div class="faq-list">
      @forelse($post->faqs as $faq)
      <div class="faq-item @if($loop->first) is-open @endif">
        <button class="faq-question" type="button">{{ $faq->question }}<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>{{ $faq->answer }}</p></div>
      </div>
      @empty
      <div class="faq-item is-open">
        <button class="faq-question" type="button">Who is eligible for treatment with Metal Braces?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Anyone with good oral hygiene who wishes to achieve an ideal smile can go ahead with braces.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">What is the ideal age to visit for Metal Braces?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Orthodontic treatment can be done at any age, though the growing years are ideal since problems can be corrected earlier.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Are braces given only for cosmetic reasons?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>No — malaligned teeth also make brushing harder and increase the chance of cavities, so braces serve both functional and cosmetic purposes.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">What happens after removal of Metal Braces?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>You'll be given a retainer to wear, which keeps your teeth in their newly corrected position.</p></div>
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

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'mb', 'dark' => true, 'selectedService' => 'orthodontics'])
    </div>
  </section>

@endsection
