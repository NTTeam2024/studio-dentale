@extends('layouts.app')

@section('content')

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('uploads/page/b227a027-teething-banner.jpg') }}); --hero-bg-mobile:url({{ asset('uploads/page/b227a027-teething-banner.jpg') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Guiding Your Baby Through Their First Teeth' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'Gentle care and guidance for your child\'s teething journey, starting around 6 months.' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('pediatric-dentistry') }}">Pediatric &amp; Specialized Care</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Teething Problems' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO -->
  <section class="features features--left section-tight-top">
    <div class="intro-split-row">
      <div class="intro-photo-col">
        <img src="{{ asset('uploads/page/teething.jpg') }}" alt="Teething Problems at Studio Dentale">
      </div>
      <div class="intro-text-col">
        <p class="intro-eyebrow">Pediatric &amp; Specialized Care</p>
        <h2 class="intro-heading-36">Teething Problems at Studio Dentale</h2>
        <p class="intro-copy">How amazing it is that children grow up in the blink of an eye! Teething is like a journey where your baby embraces the new changes they're about to experience — the start of eruption of teeth, beginning at around 6 months of age.</p>
        <p class="intro-copy">It's an important phase in your child's development, as it means your baby will soon be able to eat solid foods.</p>
      </div>
    </div>
  </section>
  
  <!-- PRICING -->
  <section class="features features--pricing features--white">
    <p class="journey-eyebrow text-center">Transparent Pricing</p>
    <h2>Teething Problems Consultation</h2>
    <div class="pricing-list">
      <div class="pricing-row"><span class="name">Paediatric Teething Consultation</span><span class="dots"></span><span class="price">Contact us for details</span></div>
    </div>
  </section>

  <!-- MEDIVISION WEBPACK VIDEO SECTION -->
  <section class="webpack-video-section">
    <div class="webpack-video-container">
      <iframe src="https://webpak.medivision.co.uk/container?id=218" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="Dental Implants Video Guide"></iframe>
    </div>
  </section>
  <!-- WHY CHOOSE -->
  <section class="features features--white">
    <h2>Signs of Teething to Watch For</h2>
    <p class="section-lead-720-top">Knowing what's normal — and what's not — helps you support your baby through this stage.</p>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Sore, Irritable Gums</h3>
        <p>Your baby may be fussier than usual, with sore gums where a tooth is about to erupt.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M13 2L4 14h6l-1 8 9-12h-6l1-8z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Mild Temperature</h3>
        <p>A slightly raised temperature and increased drooling are common normal signs.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Chewing Behaviour</h3>
        <p>Babies often try to chew on things to relieve the pressure on their gums.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>When to See a Dentist</h3>
        <p>High temperature, rash, or an upset stomach are abnormal signs — consult your dentist or paediatrician.</p>
      </div>
    </div>
  </section>

  <!-- WHO CAN BENEFIT -->
  <section class="features features--white">
    <div class="benefit-panel">
      <div class="benefit-panel-text">
        <h2>Who Can Benefit from Teething Problems?</h2>
        <p class="lead">Teething affects every baby a little differently, but these signs are common to look out for:</p>
        <ul class="benefit-checklist">
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Irritability and fussiness</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Sore gums where a tooth is about to erupt</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Mild temperature</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Drooling more than usual</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Baby trying to chew on things</li>
        </ul>
      </div>
      <div class="benefit-panel-photo"><img src="{{ asset('assets/images/benefit-teething.webp') }}" alt="Dentist performing Teething Problems procedure"></div>
    </div>
  </section>

  <!-- WHAT TO EXPECT -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Clinical Journey</p>
    <h2>What to Expect During Treatment</h2>
    <div class="journey-grid">
      <div class="journey-step">
        <div class="num">01</div>
        <h3>Sore Gums</h3>
        <p>Gently rub the sore gums with a small, wet, cold piece of cotton for relief.</p>
      </div>
      <div class="journey-step">
        <div class="num">02</div>
        <h3>Safe Teethers</h3>
        <p>Give your baby a safe teether to chew on to reduce irritation.</p>
      </div>
      <div class="journey-step">
        <div class="num">03</div>
        <h3>Keep Gums Clean</h3>
        <p>Clean gums with wet cotton or a soft cloth after every feeding.</p>
      </div>
      <div class="journey-step">
        <div class="num">04</div>
        <h3>Adjust Feeding</h3>
        <p>Discontinue bottle feeding as advised, to protect emerging teeth.</p>
      </div>
    </div>
  </section>

  <!-- SMILE TRANSFORMATIONS -->
  @include('frontend.partials.smile-transformations-section')

  <!-- CASE STUDY -->
  <section class="features features--white">
    <div class="case-study">
      <div class="case-study-photo"><img src="{{ asset('assets/images/case-teething.webp') }}" alt="Patient case study"></div>
      <div class="case-study-text">
        <p class="case-study-eyebrow">Case Study</p>
        <blockquote>"It is heartwarming to see a baby giving you an innocent, toothless smile."</blockquote>
        <p>But you won't miss it once your baby starts teething — usually starting between 6 and 9 months of age.</p>
        <p>With the right care during this stage, parents can help their little ones through teething comfortably, setting the stage for healthy teeth ahead.</p>
      </div>
    </div>
  </section>

  <!-- AFTERCARE GUIDE -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Aftercare Guide</p>
    <h2>Caring for Your Baby's Teething Gums</h2>
    <p class="section-lead-720-top">A little extra care during teething goes a long way.</p>
    <div class="features-grid features-grid--tight-20">
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-1.svg') }}" alt="coffee or tee cup icon"></div>
        <p class="text-14">Gently rub the sore gums with a small, wet, cold cotton pad.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-2.svg') }}" alt="toothbrush icon"></div>
        <p class="text-14">Give your baby a safe teether to chew on to ease irritation.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-3.svg') }}" alt="calcium-rich and fresh foods icon"></div>
        <p class="text-14">Clean gums with wet cotton or a soft cloth after every feeding.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-4.svg') }}" alt="brushing and flossing icon"></div>
        <p class="text-14">Discontinue bottle feeding as advised by your dentist.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-5.svg') }}" alt="Smoking and tobacco warning icon"></div>
        <p class="text-14">Take care of emerging teeth early — they can decay easily if left unattended.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-6.svg') }}" alt="dental-checkup calendar icon"></div>
        <p class="text-14">Consult your dentist or paediatrician if abnormal signs appear.</p>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Common questions about teething.</p>
    <div class="faq-list">
      @forelse($post->faqs as $faq)
      <div class="faq-item @if($loop->first) is-open @endif">
        <button class="faq-question" type="button">{{ $faq->question }}<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>{{ $faq->answer }}</p></div>
      </div>
      @empty
      <div class="faq-item is-open">
        <button class="faq-question" type="button">When does teething start?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Teething typically starts at around 6 to 9 months of age.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">What are the signs of teething?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Normal signs include irritability, fussiness, sore gums, mild temperature, and increased drooling. Abnormal signs such as high temperature, rash, or an upset stomach should be checked by your dentist or paediatrician.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">How can I help my baby during teething?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Gently rub the sore gums with wet, cold cotton, give a safe teether to chew on, clean gums after every feeding, and discontinue bottle feeding.</p></div>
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

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'tth', 'dark' => true, 'selectedService' => 'pediatric'])
    </div>
  </section>

@endsection
