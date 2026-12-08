@extends('layouts.app')

@section('content')

  {{--
    Dedicated template for the Malocclusion Treatment treatment-detail page, ported from
    studiodentaleorg-content.docx. Follows teeth-whitening.blade.php's exact
    section structure/CSS classes — each treatment page has its own template
    file rather than sharing one generic layout. FAQ section is DB-driven
    via the FAQ module (Post::faqs()) instead of hardcoded per page.
  --}}

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('uploads/page/ecce4c2d-Malocclusion-banner.jpg') }}); --hero-bg-mobile:url({{ asset('uploads/page/ecce4c2d-Malocclusion-banner.jpg') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Early Correction for a Confident, Healthy Bite' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'Reliable orthodontic treatment designed to gradually straighten teeth and correct bite alignment in children.' }}</p>
      <div class="hero-btn-row">
        <a href="#contact" class="btn btn-primary">Book a Consultation</a>
      </div>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('orthodontics') }}">Orthodontics</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Malocclusion Treatment' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO -->
  <section class="features features--left section-tight-top">
    <div class="intro-split-row">
      <div class="intro-photo-col">
        <img src="{{ asset('uploads/page/malocclusion.jpg') }}" alt="Malocclusion Treatment at Studio Dentale">
      </div>
      <div class="intro-text-col">
        <p class="intro-eyebrow">Orthodontics</p>
        <h2 class="intro-heading-36">Malocclusion Treatment at Studio Dentale</h2>
        <p class="intro-copy">A child's smile is special no matter what — but crooked or incorrectly positioned teeth can affect both confidence and everyday habits like brushing.</p>
        <p class="intro-copy">Malocclusion, or improper positioning of teeth, tends to worsen if left unattended during the growing stage, becoming more severe and requiring more time to correct in adulthood.</p>
      </div>
    </div>
  </section>

  <!-- WHY CHOOSE -->
  <section class="features features--white">
    <h2>What Causes Malocclusion?</h2>
    <p class="section-lead-720-top">Understanding the cause helps determine the best path to correction.</p>
    <div class="features-grid features-grid--tight">
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Delayed Milk Teeth Loss</h3>
        <p>Milk teeth that don't fall out on time can affect permanent tooth positioning.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z" stroke="currentColor" stroke-width="1.3"/></svg></div>
        <h3>Early Tooth Loss</h3>
        <p>Early removal of milk teeth can leave insufficient space for permanent teeth.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/></svg></div>
        <h3>Habits</h3>
        <p>Thumb sucking and tongue thrusting can contribute to malocclusion over time.</p>
      </div>
      <div class="feature-card-light">
        <div class="icon-badge"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg></div>
        <h3>Space Constraints</h3>
        <p>When available space is less than what's needed, teeth can erupt out of position.</p>
      </div>
    </div>
  </section>

  <!-- WHO CAN BENEFIT -->
  <section class="features features--white">
    <div class="benefit-panel">
      <div class="benefit-panel-text">
        <h2>Who Can Benefit from Malocclusion Treatment?</h2>
        <p class="lead">Early evaluation and treatment can prevent malocclusion from becoming more severe. Especially important for:</p>
        <ul class="benefit-checklist">
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Children whose milk teeth haven't fallen out on time</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Children who lost milk teeth early due to decay</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Kids with habits like thumb sucking or tongue thrusting past age 4</li>
          <li><span class="icon-circle"><svg viewBox="0 0 20 20" fill="none"><path d="M4 10l4 4 8-8" stroke="currentColor" stroke-width="2"/></svg></span> Families wanting to avoid more complex correction later in life</li>
        </ul>
      </div>
      <div class="benefit-panel-photo"><img src="{{ asset('assets/images/benefit.webp') }}" alt="Dentist performing malocclusion treatment procedure"></div>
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
        <p>We evaluate your child's bite, jaw development, and any contributing habits.</p>
      </div>
      <div class="journey-step">
        <div class="num">02</div>
        <h3>Prevention or Early Treatment</h3>
        <p>Space maintainers or habit-breaking appliances are used where appropriate.</p>
      </div>
      <div class="journey-step">
        <div class="num">03</div>
        <h3>Ongoing Monitoring</h3>
        <p>Regular visits track development through the growing years.</p>
      </div>
      <div class="journey-step">
        <div class="num">04</div>
        <h3>Correction</h3>
        <p>Removable orthodontic appliances or braces correct the bite as needed.</p>
      </div>
    </div>
  </section>

  <!-- SMILE TRANSFORMATIONS -->
  @include('frontend.partials.smile-transformations-section')

  <!-- CASE STUDY -->
  <section class="features features--white">
    <div class="case-study">
      <div class="case-study-photo"><img src="{{ asset('assets/images/case-study.webp') }}" alt="Patient case study"></div>
      <div class="case-study-text">
        <p class="case-study-eyebrow">Case Study</p>
        <blockquote>"Don't ignore milk teeth — their position and health matter more than you'd think."</blockquote>
        <p>Timely dental visits and treatment of milk teeth are the most effective ways to prevent malocclusion from developing further.</p>
        <p>Families who bring children in for early evaluation are consistently able to use simpler, less invasive treatment than those who wait.</p>
      </div>
    </div>
  </section>

  <!-- AFTERCARE GUIDE -->
  <section class="journey-section journey-section--decorated">
    <p class="journey-eyebrow">Aftercare Guide</p>
    <h2>Preventing &amp; Managing Malocclusion</h2>
    <p class="section-lead-720-top">A few consistent habits make a real difference for your child's bite.</p>
    <div class="features-grid features-grid--tight-20">
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-1.svg') }}" alt="coffee or tee cup icon"></div>
        <p class="text-14">Keep up with timely dental visits.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-2.svg') }}" alt="toothbrush icon"></div>
        <p class="text-14">Treat milk teeth promptly rather than waiting.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-3.svg') }}" alt="calcium-rich and fresh foods icon"></div>
        <p class="text-14">Use space maintainers if a milk tooth is lost early.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-4.svg') }}" alt="brushing and flossing icon"></div>
        <p class="text-14">Use habit-breaking appliances promptly if recommended.</p>
      </div>
      <div class="feature-card-light feature-card-light--fixed feature-card-light--row">
        <div class="icon-badge"><img src="{{ asset('assets/images/aftercare-5.svg') }}" alt="Smoking and tobacco warning icon"></div>
        <p class="text-14">Consult a dentist if thumb sucking continues past age 4.</p>
      </div>
    </div>
  </section>

  <!-- PRICING -->
  <section class="features features--pricing features--white">
    <p class="journey-eyebrow text-center">Transparent Pricing</p>
    <h2>Malocclusion Treatment Fees</h2>
    <div class="pricing-list">
      <div class="pricing-row"><span class="name">Metal Braces</span><span class="dots"></span><span class="price">Starts at NPR 1,00,000/-</span></div>
      <div class="pricing-row"><span class="name">Ceramic Braces</span><span class="dots"></span><span class="price">Starts at NPR 1,50,000/-</span></div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Common questions about malocclusion treatment.</p>
    <div class="faq-list">
      @forelse($post->faqs as $faq)
      <div class="faq-item @if($loop->first) is-open @endif">
        <button class="faq-question" type="button">{{ $faq->question }}<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>{{ $faq->answer }}</p></div>
      </div>
      @empty
      <div class="faq-item is-open">
        <button class="faq-question" type="button">What are the causes of malocclusion?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Milk teeth not falling out on time, early removal of milk teeth, decayed milk teeth, insufficient space for erupting teeth, and habits like thumb sucking or tongue thrusting.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">How can malocclusion be prevented?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Through timely dental visits, prompt treatment of milk teeth, use of space maintainers when needed, and timely use of habit-breaking appliances.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">What treatments are available to correct malocclusion?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Habit-breaking appliances, removable orthodontic plates for correction during the growing stage, and removal of over-retained milk teeth.</p></div>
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

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'mo', 'dark' => true, 'selectedService' => 'orthodontics'])
    </div>
  </section>

@endsection
