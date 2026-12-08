@extends('layouts.app')

@section('content')

  <!-- HERO -->
  @php
    $heroImg = (!empty($post->feature_image)) ? asset($post->feature_image) : asset('assets/images/hero.webp');
  @endphp
  <section class="hero hero-index" style="--hero-bg-desktop:url({{ $heroImg }}); --hero-bg-mobile:url({{ $heroImg }})">
    <div class="hero-video-wrapper">
      <video class="hero-bg-video" autoplay loop muted playsinline poster="{{ $heroImg }}">
        <source src="{{ asset('assets/videos/hero-bg.mp4') }}" type="video/mp4">
      </video>
    </div>
    <div class="hero-inner">
      <div class="hero-content">
        <h1 class="hero-title">{{ $post?->post_heading ?? 'STUDIO DENTALE' }}</h1>
        <p class="hero-subtitle">{{ $post?->post_subheading ?? 'World-class, Patient-centered Dental Care in Nepal - Kathmandu & Lalitpur' }}</p>
        <a href="{{ site_url('/') }}#contact" class="btn-link on-dark">
          SCHEDULE A CONSULTATION
          <svg width="9" height="16" viewBox="0 0 9 16" fill="none"><path d="M1 1l7 7-7 7" stroke="currentColor" stroke-width="1.6"/></svg>
        </a>
      </div>
      <div class="hero-rating">
        <img src="{{ asset('assets/images/google.webp') }}" alt="Google" width="48" height="49">
        <div>
          <div class="hero-rating-score-row">
            <span class="hero-rating-score">4.9</span>
            <span class="hero-rating-stars">
              <svg viewBox="0 0 20 20"><path d="M10 1l2.6 5.9 6.4.6-4.8 4.4 1.4 6.3L10 15l-5.6 3.2 1.4-6.3L1 7.5l6.4-.6L10 1z"/></svg>
              <svg viewBox="0 0 20 20"><path d="M10 1l2.6 5.9 6.4.6-4.8 4.4 1.4 6.3L10 15l-5.6 3.2 1.4-6.3L1 7.5l6.4-.6L10 1z"/></svg>
              <svg viewBox="0 0 20 20"><path d="M10 1l2.6 5.9 6.4.6-4.8 4.4 1.4 6.3L10 15l-5.6 3.2 1.4-6.3L1 7.5l6.4-.6L10 1z"/></svg>
              <svg viewBox="0 0 20 20"><path d="M10 1l2.6 5.9 6.4.6-4.8 4.4 1.4 6.3L10 15l-5.6 3.2 1.4-6.3L1 7.5l6.4-.6L10 1z"/></svg>
              <svg viewBox="0 0 20 20"><path d="M10 1v14l-5.6 3.2 1.4-6.3L1 7.5l6.4-.6L10 1z"/></svg>
            </span>
          </div>
          <p class="hero-rating-count">2500+ Reviews</p>
        </div>
      </div>
    </div>
  </section>

<div class="subnav" aria-label="Treatment categories">
  <a href="{{ site_url('preventive-treatments') }}" data-treatment-jump="preventive">Preventive Treatments</a>
  <a href="{{ site_url('cosmetic-dentistry') }}" data-treatment-jump="cosmetic">Cosmetic Treatments</a>
  <a href="{{ site_url('dental-implants') }}" data-treatment-jump="implants">Dental Implants</a>
  <a href="{{ site_url('orthodontics') }}" data-treatment-jump="orthodontics">Orthodontics Treatments</a>
  <a href="{{ site_url('general-dentistry') }}" data-treatment-jump="general">General Treatments</a>
  <a href="{{ site_url('pediatric-dentistry') }}" data-treatment-jump="pediatric">Pediatric Treatments</a>
  <a href="{{ site_url('laser-treatments') }}" data-treatment-jump="laser">Laser Treatments</a>
</div>

  <!-- YOUR SMILE, OUR EXPERTISE -->
  <section class="expertise">
    <div class="expertise-card">
      <div class="expertise-content">
        <h2>Your Smile, Our Expertise</h2>
        <p>Studio Dentale is multispecialty dental clinic in Nepal for all your dental problems from basic to comprehensive dentistry, which includes cosmetics, implants, and advanced restorative care.</p>
        <div class="expertise-badge">
          <div class="expertise-avatars">
            <img src="{{ asset('assets/images/avatar1.webp') }}" alt="patient avatar icon1">
            <img src="{{ asset('assets/images/avatar2.webp') }}" alt="patient avatar icon2">
            <img src="{{ asset('assets/images/avatar3.webp') }}" alt="patient avatar icon">
          </div>
          <p><strong>2000+</strong> Individuals who have trusted Studio Dental</p>
        </div>
        <div class="expertise-actions">
          <a href="{{ site_url('about-us') }}" class="btn btn-primary">Know More</a>
          <a href="{{ site_url('what-patients-say') }}" class="btn btn-white">See Patient Stories</a>
        </div>
      </div>
    </div>
  </section>

  <!-- TREATMENTS -->
  <section class="treatments" id="treatments">
    <div class="treatments-grid">
      <div class="treatments-list-col">
        <div class="treatments-heading">
          <h2>Our Treatments</h2>
          <p>From preventive dentistry to advanced cosmetic and restorative treatments, Studio Dentale offers personalized care designed for comfort, precision, and long-lasting results.</p>
        </div>
        <div class="treatment-tabs">
          <button type="button" class="treatment-tab is-active" data-treatment="preventive">Preventive Treatments</button>
          <button type="button" class="treatment-tab" data-treatment="cosmetic">Cosmetic Treatments</button>
          <button type="button" class="treatment-tab" data-treatment="implants">Dental Implants</button>
          <button type="button" class="treatment-tab" data-treatment="orthodontics">Orthodontic Treatments</button>
          <button type="button" class="treatment-tab" data-treatment="general">General Treatments</button>
          <button type="button" class="treatment-tab" data-treatment="pediatric">Pediatric Treatments</button>
          <button type="button" class="treatment-tab" data-treatment="laser">Laser Treatments</button>
        </div>
      </div>

      <div class="treatment-detail-col">
        <div class="treatment-detail" data-treatment-panel="preventive">
          <img class="treatment-detail-img" src="{{ asset('assets/images/preventive-preview.webp') }}" alt="Preventive Treatments">
          <h3 class="treatment-detail-title">Preventive Treatments</h3>
          <p class="treatment-detail-copy">Routine check-ups, professional teeth cleaning, oral prophylaxis, fluoride treatments, and dental sealants to catch problems early and keep your smile healthy with minimal intervention.</p>
          <div class="treatment-detail-actions">
            <a href="{{ site_url('/') }}#contact" class="btn btn-primary">Book Appointment</a>
            <a href="{{ site_url('preventive-treatments') }}" class="btn btn-secondary">View Treatment Details</a>
          </div>
        </div>

        <div class="treatment-detail hidden" data-treatment-panel="cosmetic">
          <img class="treatment-detail-img" src="{{ asset('assets/images/cosmetic-preview.webp') }}" alt="Cosmetic Treatments">
          <h3 class="treatment-detail-title">Cosmetic Treatments</h3>
          <p class="treatment-detail-copy">Enhance your smile with natural-looking cosmetic treatments. From porcelain veneers and laser teeth whitening to smile makeovers, gum contouring, and composite fillings.</p>
          <div class="treatment-detail-actions">
            <a href="{{ site_url('/') }}#contact" class="btn btn-primary">Book Appointment
              <img src="{{ asset('assets/images/calendar.webp') }}" width="15" height="16" alt="calendar icon" class="loc-calendar-icon">
            </a>
            <a href="{{ site_url('cosmetic-dentistry') }}" class="btn btn-secondary">View Treatment Details</a>
          </div>
        </div>

        <div class="treatment-detail hidden" data-treatment-panel="implants">
          <img class="treatment-detail-img" src="{{ asset('assets/images/implants-preview.webp') }}" alt="Dental Implants">
          <h3 class="treatment-detail-title">Dental Implants</h3>
          <p class="treatment-detail-copy">Digitally planned implant surgery for a permanent, natural-feeling replacement for missing teeth, backed by our in-house 3D CAD/CAM digital dental lab.</p>
          <div class="treatment-detail-actions">
            <a href="{{ site_url('/') }}#contact" class="btn btn-primary">Book Appointment</a>
            <a href="{{ site_url('dental-implants') }}" class="btn btn-secondary">View Treatment Details</a>
          </div>
        </div>

        <div class="treatment-detail hidden" data-treatment-panel="orthodontics">
          <img class="treatment-detail-img" src="{{ asset('assets/images/orthodontics-preview.webp') }}" alt="Orthodontic Treatments">
          <h3 class="treatment-detail-title">Orthodontic Treatments</h3>
          <p class="treatment-detail-copy">Clear aligners, ceramic braces, and traditional metal braces to straighten teeth and correct bite alignment with digital precision for all age groups.</p>
          <div class="treatment-detail-actions">
            <a href="{{ site_url('/') }}#contact" class="btn btn-primary">Book Appointment</a>
            <a href="{{ site_url('orthodontics') }}" class="btn btn-secondary">View Treatment Details</a>
          </div>
        </div>

        <div class="treatment-detail hidden" data-treatment-panel="general">
          <img class="treatment-detail-img" src="{{ asset('assets/images/general-preview.webp') }}" alt="General Dentistry">
          <h3 class="treatment-detail-title">General Treatments</h3>
          <p class="treatment-detail-copy">Comprehensive restorative and everyday oral care — from zirconia crowns, ceramic crowns, and bridges to root canal treatment, dentures, and gentle extractions.</p>
          <div class="treatment-detail-actions">
            <a href="{{ site_url('/') }}#contact" class="btn btn-primary">Book Appointment</a>
            <a href="{{ site_url('general-dentistry') }}" class="btn btn-secondary">View Treatment Details</a>
          </div>
        </div>
        
        <div class="treatment-detail hidden" data-treatment-panel="pediatric">
          <img class="treatment-detail-img" src="{{ asset('assets/images/pediatric-preview.webp') }}" alt="Pediatric Treatments">
          <h3 class="treatment-detail-title">Pediatric Treatments</h3>
          <p class="treatment-detail-copy">Friendly, gentle dental care for children — including early check-ups, teething guidance, cavity protection, tooth decay care, and early orthodontic assessments.</p>
          <div class="treatment-detail-actions">
            <a href="{{ site_url('/') }}#contact" class="btn btn-primary">Book Appointment</a>
            <a href="{{ site_url('pediatric-dentistry') }}" class="btn btn-secondary">View Treatment Details</a>
          </div>
        </div>
        <div class="treatment-detail hidden" data-treatment-panel="laser">
          <img class="treatment-detail-img" src="{{ asset('assets/images/laser-preview-new.webp') }}" alt="Laser Dentistry">
          <h3 class="treatment-detail-title">Laser Treatments</h3>
          <p class="treatment-detail-copy">Painless, highly precise, and minimally invasive laser care — from laser teeth whitening and TMJ pain therapy to laser gum contouring and soft-tissue surgery.</p>
          <div class="treatment-detail-actions">
            <a href="{{ site_url('/') }}#contact" class="btn btn-primary">Book Appointment</a>
            <a href="{{ site_url('laser-treatments') }}" class="btn btn-secondary">View Treatment Details</a>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- WHY CHOOSE US -->
  <section class="features" id="about">
    <h2>Expert Dentistry, Designed Around You</h2>
    <div class="features-grid">
      <div class="feature-item">
        <img src="{{ asset('assets/images/expert-1.webp') }}" alt="digital dentistry icon" width="80" height="80">
        <h3>Precision-Led Digital Dentistry</h3>
        <p>Digitally planned. Precisely executed.</p>
      </div>
      <div class="feature-item">
        <img src="{{ asset('assets/images/expert-2.webp') }}" alt="healthy tooth icon" width="80" height="80">
        <h3>Experts in Complex Dental Care</h3>
        <p>Advanced cases. Expertly handled.</p>
      </div>
      <div class="feature-item">
        <img src="{{ asset('assets/images/expert-3.webp') }}" alt="dental health and safety commitment icon" width="80" height="80">
        <h3>Personalised, Minimal Intervention Approach</h3>
        <p>Tailored care. Minimally invasive.</p>
      </div>
      <div class="feature-item">
        <img src="{{ asset('assets/images/expert-4.webp') }}" alt="Globe with tooth icon" width="80" height="80">
        <h3>International Standards, Right Here in Nepal</h3>
        <p>Global standards. Local expertise.</p>
      </div>
      <div class="feature-item">
        <img src="{{ asset('assets/images/expert-5.webp') }}" alt="Tooth with heart icon showing patient-centric approach" width="80" height="80">
        <h3>Comfort-First, Patient-Centric Experience</h3>
        <p>Calm, seamless patient experience.</p>
      </div>
    </div>
  </section>

  <!-- CTA BANNER -->
  <section class="cta-banner">
    <h2>Consult a Dentist in Nepal from Your Home</h2>
    <p>Speak with an experienced dentist from the comfort of your home and understand your treatment options before planning your visit to Nepal.</p>
    <a href="{{ site_url('/') }}#contact" class="btn btn-primary">Book a Virtual Consultation <img src="{{ asset('assets/images/calendar.webp') }}" width="15" height="16" alt="calendar icon" class="loc-calendar-icon">
    </a>
  </section>

  <!-- MEET THE DOCTOR -->
  <section class="doctor doctor-nikita">
    <div class="doctor-content">
      <h2>Meet Dr. Nikita Agarwal</h2>
      <div>
        <p class="doctor-role">Prosthodontist &amp; Oral Implantologist | Digital Dentist</p>
        <p class="doctor-bio">Dr. Nikita Agarwal is a prosthodontist, implantologist, and digital dentistry advocate based in Nepal, and founder of Studio Dentale, a private dental practice integrating advanced digital workflows with an in-house lab. A gold medalist from Manipal University,she holds Fellowship and Mastership from the International Congress of Oral Implantologists.</p>
      </div>
      <a href="{{ site_url('our-team') }}" class="btn-link">
        Meet our team
        <svg width="16" height="10" viewBox="0 0 16 10" fill="none"><path d="M1 5h14M10 1l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
      </a>
    </div>
  </section>

  <!-- DYNAMIC TESTIMONIALS MODULE (TEXT & VIDEO SHORTS) -->
  @include('frontend.partials.testimonials-slider')

  <!-- FAQ -->
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Common questions about our professional teeth whitening treatments.</p>
    <div class="faq-list">
      <div class="faq-item is-open">
        <button class="faq-question" type="button">Do you provide emergency care?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Yes — call either clinic during opening hours and our team will fit you in as soon as possible for urgent dental pain or trauma.</p></div>
      </div>
    </div>
  </section>

  <!-- CONTACT / VISIT US -->
  <section class="contact" id="contact">
    <div class="contact-grid">
      <div class="contact-info">
        <div>
          <h2>Visit Us</h2>
          <p class="lead">Conveniently located in the city center with ample parking.</p>
        </div>

        <div class="contact-detail">
          <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M12 7v5l3.5 2" stroke="currentColor" stroke-width="1.4"/></svg>
          <div>
            <h3>Hours</h3>
            <p>10:00 AM until 7:00 PM</p>
          </div>
        </div>

        @include('frontend.partials.clinic-locations')
      </div>

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'home', 'dark' => true])
    </div>
  </section>

  <!-- TESTIMONIALS / GALLERY -->
  <section class="testimonials" id="testimonials">
    <h2>Creating Smiles, Earning Trust</h2>
    <p>From first-time check-ups to full smile transformations, our patients share their stories</p>
    @php
      $dbHomeTransformations = \App\Models\SmileTransformation::live()->orderBy('priority')->orderBy('id', 'desc')->take(8)->get();
    @endphp
    <div class="testimonials-grid">
      @forelse($dbHomeTransformations as $item)
      <div class="testimonial-card">
        @if($item->before_image && $item->after_image)
          <div class="half">
            <img src="{{ asset($item->before_image) }}" alt="Before transformation" class="img-cover">
            <span class="ba-badge">Before</span>
          </div>
          <div class="half">
            <img src="{{ asset($item->after_image) }}" alt="After transformation" class="img-cover">
            <span class="ba-badge">After</span>
          </div>
        @else
          <div class="half">
            <img src="{{ asset($item->image) }}" alt="Before transformation" class="img-cover">
            <span class="ba-badge">Before</span>
          </div>
          <div class="half">
            <img src="{{ asset($item->image) }}" alt="After transformation" class="img-cover">
            <span class="ba-badge">After</span>
          </div>
        @endif
        <span class="overlay"><a href="{{ site_url('smile-gallery') }}">See more Transformations</a></span>
      </div>
      @empty
      <div class="col-12 text-center py-5 text-muted">
        <p class="mb-0">Images not added.</p>
      </div>
      @endforelse
    </div>
    <div class="text-center" style="margin-top: 36px;">
      <a href="{{ site_url('smile-gallery') }}" class="btn btn-primary">
        View Smile Gallery
        <svg width="16" height="10" viewBox="0 0 16 10" fill="none"><path d="M1 5h14M10 1l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
      </a>
    </div>
  </section>

@endsection