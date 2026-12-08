@extends('layouts.app')

@section('content')

  {{--
    Dedicated template for the Oral Prophylaxis treatment-detail page, ported from
    studiodentaleorg-content.docx. Follows teeth-whitening.blade.php's exact
    section structure/CSS classes — each treatment page has its own template
    file rather than sharing one generic layout. FAQ section is DB-driven
    via the FAQ module (Post::faqs()) instead of hardcoded per page.
  --}}

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('uploads/page/88435e2b-Oral-prophylaxis-banner.jpg') }}); --hero-bg-mobile:url({{ asset('uploads/page/88435e2b-Oral-prophylaxis-banner.jpg') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Oral Prophylaxis (Scaling & Polishing)' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'Remove stubborn calculus and stains that brushing alone can\'t reach, for a sparkling, healthy smile.' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('preventive-treatments') }}">Preventive Treatments</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Oral Prophylaxis (Scaling & Polishing)' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO -->
  <section class="features features--left section-tight-top">
    <div class="intro-split-row">
      <div class="intro-photo-col">
        <img src="{{ asset('uploads/page/oral-prophylaxis.jpg') }}" alt="Oral Prophylaxis at Studio Dentale">
      </div>
      <div class="intro-text-col">
        <p class="intro-eyebrow">Preventive Treatments</p>
        <h2 class="intro-heading-36">Oral Prophylaxis at Studio Dentale, Nepal</h2>
        <p class="intro-copy">Trying to get rid of yellow deposits and stains by brushing but not able to? Those are likely calculus and tartar, and Oral Prophylaxis is the dental treatment that removes them — consisting of professional teeth cleaning and polishing.</p>
        <p class="intro-copy">Food deposited on teeth needs to be brushed away in time. If it isn't, it calcifies into calculus, which needs to be removed by professional dental cleaning to give you a sparkling, healthy smile.</p>
      </div>
    </div>
  </section>
    <!-- PRICING -->
  <section class="features features--pricing features--white">
    <p class="journey-eyebrow text-center">Transparent Pricing</p>
    <h2>Scaling &amp; Polishing Fees</h2>
    <div class="pricing-list">
      <div class="pricing-row"><span class="name">Scaling and Polishing: Grade I</span><span class="dots"></span><span class="price">NPR 4,000/-</span></div>
      <div class="pricing-row"><span class="name">Scaling and Polishing: Grade II</span><span class="dots"></span><span class="price">NPR 4,500/-</span></div>
      <div class="pricing-row"><span class="name">Scaling and Polishing: Grade III</span><span class="dots"></span><span class="price">NPR 5,500/-</span></div>
      <div class="pricing-row"><span class="name">Scaling and Polishing: Grade IV</span><span class="dots"></span><span class="price">NPR 6,500/-</span></div>
      <div class="pricing-row"><span class="name">Subgingival Scaling: Grade I</span><span class="dots"></span><span class="price">NPR 4,500/-</span></div>
      <div class="pricing-row"><span class="name">Subgingival Scaling: Grade II</span><span class="dots"></span><span class="price">NPR 5,500/-</span></div>
      <div class="pricing-row"><span class="name">Subgingival Scaling: Grade III</span><span class="dots"></span><span class="price">NPR 6,500/-</span></div>
      <div class="pricing-row"><span class="name">Subgingival Scaling: Grade IV</span><span class="dots"></span><span class="price">NPR 7,500/-</span></div>
    </div>
  </section>

  <!-- MEDIVISION WEBPACK VIDEO SECTION -->
  <section class="webpack-video-section">
    <div class="webpack-video-container">
      <iframe src="https://webpak.medivision.co.uk/container?id=135" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="Dental Implants Video Guide"></iframe>
    </div>
  </section>

  <!-- WHY CHOOSE -->
  <section class="features features--white">
    <h2>What Does Oral Prophylaxis Involve?</h2>
    <p class="section-lead-720-top">A 6-monthly routine clean is helpful in many ways — here's what's included.</p>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Routine Check-Up</h3>
        <p>A full assessment alongside X-rays if required.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Professional Cleaning (Scaling)</h3>
        <p>Removes calculus and tartar deposits that brushing can't reach.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg></div>
        <h3>Polishing</h3>
        <p>Leaves your teeth smooth and noticeably brighter.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Oral Cancer Screening</h3>
        <p>A quick scan as part of every visit for early detection.</p>
      </div>
    </div>
  </section>

  <!-- WHO CAN BENEFIT -->
  <section class="features features--white">
    <div class="benefit-panel">
      <div class="benefit-panel-text">
        <h2>Who Can Benefit from Oral Prophylaxis?</h2>
        <p class="lead">Benefits of Oral Prophylaxis include:</p>
        <ul class="benefit-checklist">
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Prevention of gum disease</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Tooth decay prevention</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Prevents bad breath</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Gives a healthy, brighter smile</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Early detection of underlying issues</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Removal of extrinsic stains</li>
        </ul>
      </div>
      <div class="benefit-panel-photo"><img src="{{ asset('assets/images/oral-benefit.webp') }}" alt="Dentist performing oral prophylaxis procedure"></div>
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
        <p>We check for tartar, plaque, and calculus deposits, along with the health of your gums.</p>
      </div>
      <div class="journey-step">
        <div class="num">02</div>
        <h3>Scaling</h3>
        <p>Calculus and tartar are carefully removed from every tooth surface.</p>
      </div>
      <div class="journey-step">
        <div class="num">03</div>
        <h3>Polishing</h3>
        <p>Teeth are polished to remove surface stains and leave a smooth finish.</p>
      </div>
      <div class="journey-step">
        <div class="num">04</div>
        <h3>Guidance</h3>
        <p>You'll receive advice on your brushing technique and a maintenance schedule.</p>
      </div>
    </div>
  </section>

  <!-- SMILE TRANSFORMATIONS -->
  @include('frontend.partials.smile-transformations-section')

  <!-- CASE STUDY -->
  <section class="features features--white">
    <div class="case-study">
      <div class="case-study-photo"><img src="{{ asset('assets/images/case-oral.webp') }}" alt="Patient case study"></div>
      <div class="case-study-text">
        <p class="case-study-eyebrow">Case Study</p>
        <blockquote>"Lack of dental cavities doesn't always mean a healthy mouth."</blockquote>
        <p>Gums form the support system of our teeth, and it's extremely important for this support system to be healthy to keep teeth healthy.</p>
        <p>When this patient came to Studio Dentale he didn't have any cavities, but had tartar and stains. These were removed with oral prophylaxis, and his dental health improved significantly.</p>
      </div>
    </div>
  </section>

  <!-- AFTERCARE GUIDE -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Aftercare Guide</p>
    <h2>Care Instructions After Oral Prophylaxis</h2>
    <p class="section-lead-720-top">Your dentist may advise the following to keep your results looking their best.</p>
    <div class="features-grid features-grid--tight-20">
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-1.svg') }}" alt="coffee or tee cup icon"></div>
        <p class="text-14">Use a medicinal mouthwash to help keep your teeth and gums healthy.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-2.svg') }}" alt="toothbrush icon"></div>
        <p class="text-14">Brush twice daily with a desensitizing toothpaste for a few weeks.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-3.svg') }}" alt="calcium-rich and fresh foods icon"></div>
        <p class="text-14">Use a gum astringent if advised, to help heal gingival inflammation.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-4.svg') }}" alt="brushing and flossing icon"></div>
        <p class="text-14">Floss twice daily.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-5.svg') }}" alt="Smoking and tobacco warning icon"></div>
        <p class="text-14">Book a routine dental check-up every 6 months.</p>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Common questions about oral prophylaxis (professional cleaning).</p>
    <div class="faq-list">
      @forelse($post->faqs as $faq)
      <div class="faq-item @if($loop->first) is-open @endif">
        <button class="faq-question" type="button">{{ $faq->question }}<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>{{ $faq->answer }}</p></div>
      </div>
      @empty
      <div class="faq-item is-open">
        <button class="faq-question" type="button">What happens at an Oral Prophylaxis appointment?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Oral Prophylaxis consists of professional teeth cleaning and polishing. The dentist checks for calculus and tartar deposits, examines your gums, and advises you on proper brushing technique.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Is Oral Prophylaxis important?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Yes — it's a preventive dental treatment that's important for your overall dental and gum health.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Will Oral Prophylaxis hurt?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>It's a non-invasive treatment. You won't need anaesthesia, and it shouldn't hurt to transform calculus-loaded teeth into a bright, healthy smile.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">What diseases can be prevented by Oral Prophylaxis?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Your appointment checks for tartar, plaque, calculus deposits, gum health, brushing technique, and signs of oral cancer — helping prevent gum disease, bad breath, tooth decay, and more.</p></div>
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

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'op', 'dark' => true, 'selectedService' => 'preventive'])
    </div>
  </section>

@endsection
