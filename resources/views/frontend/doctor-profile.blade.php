@extends('layouts.app')

@section('content')

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ !empty($post->feature_image) ? asset($post->feature_image) : asset('assets/images/dr-nikita-hero.webp') }}); --hero-bg-mobile:url({{ !empty($post->feature_image) ? asset($post->feature_image) : asset('assets/images/dr-nikita-hero-mobile.webp') }})">
    <div class="page-hero-inner">
      <p class="page-hero-eyebrow">{{ $post->post_heading ?? 'Founder & Lead Specialist' }}</p>
      <h1 class="page-hero-title">{{ $post->post_title ?? 'Dr. Nikita Agarwal' }}</h1>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('about-us') }}">About Us</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('our-team') }}">Meet our team</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Dr. Nikita Agarwal' }}</span>
      </nav>
    </div>
  </section>

  <!-- INTRO FRAMED BANNER -->
  <section class="features section-tight-top">
    <div class="framed-banner framed-banner--wide" style="background-image:url({{ asset('assets/images/crafting.webp') }})">
      <div class="framed-banner-inner framed-banner-inner--wide">
        <h2 class="framed-banner-heading--lg">Crafting world-class smiles with absolute precision.</h2>
        <p>Dr. Nikita Agarwal leads Studio Dentale with a philosophy rooted in minimally invasive, highly predictable digital dentistry. From comprehensive smile makeovers to complex full-mouth rehabilitation, her approach utilizes cutting-edge CBCT imaging, digital workflows, and our state-of-the-art in-house lab to ensure that every patient receives bespoke, natural-looking results with unparalleled comfort.</p>
      </div>
    </div>
  </section>


  <!-- BIO DEEP DIVE -->
  <section class="bio-section">
    <div class="bio-text-col">
      <div class="reveal-up">
        <h2>Prosthodontist &amp; Oral Implantologist</h2>
        <p>Dr. Nikita Agarwal is a Prosthodontist and Oral Implantologist, Founder and Chief Dentist at Studio Dentale, with expertise in restorative, implant and aesthetic dentistry. An MDS Gold Medalist, she combines evidence-based dentistry with advanced digital technology to provide precise, personalised and patient-centred care.</p>
        <p>Her clinical focus includes dental implants, full-mouth rehabilitation, Digital Smile Design, guided implant surgery, CAD/CAM dentistry, veneers, crowns and bridges, digital dentures, and advanced implant and soft-tissue management. She takes a comprehensive approach to treatment, focusing on restoring function, aesthetics, comfort and long-term oral health.</p>
      </div>
      <hr>
      <div class="reveal-up">
        <h2>Education, Qualifications &amp; Expertise</h2>
        <p>Dr. Nikita completed her MDS in Prosthodontics &amp; Oral Implantology from Manipal Academy of Higher Education, India, graduating as a Gold Medalist in 2019. She also holds a BDS from MAHE and was awarded a Gold Medal in 2015. She is a Diplomate of the International Congress of Oral Implantologists (DICOI) and holds a Dental Business Master (DBM) qualification from Dental Concepts UK Education.</p>
        <p>Her areas of expertise include implant rehabilitation, full-mouth rehabilitation, digital implant planning, guided surgery, aesthetic dentistry, Digital Smile Design, CAD/CAM workflows, functional rehabilitation, bone regeneration and soft-tissue management. She is also a Life Member of the Nepalese Prosthodontics Society and Nepalese Society of Implant Dentistry, and a member of the International Team for Implantology (ITI).</p>
      </div>
    </div>
  </section>

  <!-- AWARDS & RECOGNITION -->
  <section class="features">
    <h2>Awards &amp; Recognition</h2>
    <p class="section-lead-720-top" style="max-width: 800px; margin: 8px auto 32px;">Dr. Nikita has received recognition for her academic excellence and professional achievements, including:</p>
    <div class="features-grid features-grid--tight features-grid--cols-3">
      <div class="feature-card-light feature-card-light--award text-center">
        <div class="icon-badge award-badge"><img src="{{ asset('assets/images/award-1.webp') }}" alt="Gold Medalist"></div>
        <p class="award-year">2019</p>
        <h3 class="mt-8">Gold Medalist</h3>
        <p class="mt-8">Master of Dental Surgery, MAHE</p>
      </div>
      <div class="feature-card-light feature-card-light--award text-center">
        <div class="icon-badge award-badge"><img src="{{ asset('assets/images/award-2.webp') }}" alt="Gold Medalist"></div>
        <p class="award-year">2015</p>
        <h3 class="mt-8">Gold Medalist</h3>
        <p class="mt-8">Bachelor of Dental Surgery, MAHE</p>
      </div>
      <div class="feature-card-light feature-card-light--award text-center">
        <div class="icon-badge award-badge"><img src="{{ asset('assets/images/award-3.webp') }}" alt="Best Outgoing Student"></div>
        <p class="award-year">2019</p>
        <h3 class="mt-8">Best Outgoing Student</h3>
        <p class="mt-8">Master of Dental Surgery</p>
      </div>
      <div class="feature-card-light feature-card-light--award text-center">
        <div class="icon-badge award-badge"><img src="{{ asset('assets/images/award-1.webp') }}" alt="Gold Medal"></div>
        <p class="award-year">Manipal University</p>
        <h3 class="mt-8">Gold Medal</h3>
        <p class="mt-8">Public Health Dentistry</p>
      </div>
      <div class="feature-card-light feature-card-light--award text-center">
        <div class="icon-badge award-badge"><img src="{{ asset('assets/images/award-2.webp') }}" alt="Duke of Edinburgh"></div>
        <p class="award-year">International Award</p>
        <h3 class="mt-8">Duke of Edinburgh</h3>
        <p class="mt-8">Gold Standard Award</p>
      </div>
    </div>
  </section>

  <!-- IN THE MEDIA -->
  <section class="gallery-strip-section gallery-strip-section--left">
    <h2 class="heading-md">In The Media</h2>
    <p class="mt-12">Featured insights, articles, and interviews by Dr. Nikita Agarwal.</p>
    <div class="press-links-row">
      <div class="press-card">
        <div class="press-card-media">
          <img src="{{ asset('assets/images/article1.webp') }}" alt="The Hidden Impact of a Missing Tooth">
          <span class="tag">The Buzz Nepal</span>
        </div>
        <div class="press-card-body">
          <h3>The Hidden Impact of a Missing Tooth</h3>
          <p>Dr. Nikita Agarwal explains why replacing a missing tooth is essential for oral function, bone health, and long-term balance.</p>
          <a href="https://thebuzznepal.com/buzz-expert-nikita-explains-why-replacing-a-missing-tooth-is-about-more-than-appearance/" target="_blank" rel="noopener" class="read-link">Read Article <svg viewBox="0 0 20 20" fill="none"><path d="M7 13L13 7M8 7h5v5" stroke="currentColor" stroke-width="1.5"/></svg></a>
        </div>
      </div>
      <div class="press-card">
        <div class="press-card-media">
          <img src="{{ asset('assets/images/article2.webp') }}" alt="The Future of Digital Smile Makeovers">
          <span class="tag">The Buzz Nepal</span>
        </div>
        <div class="press-card-body">
          <h3>The Future of Digital Smile Makeovers</h3>
          <p>Dr. Nikita Agarwal explains how digital dentistry is making smile makeovers more personalised, precise, and comfortable.</p>
          <a href="https://thebuzznepal.com/buzz-expert-shares-how-digital-dentistry-is-transforming-smile-makeovers-for-women/" target="_blank" rel="noopener" class="read-link">Read Article <svg viewBox="0 0 20 20" fill="none"><path d="M7 13L13 7M8 7h5v5" stroke="currentColor" stroke-width="1.5"/></svg></a>
        </div>
      </div>
      <div class="press-card">
        <div class="press-card-media">
          <img src="{{ asset('assets/images/article3.webp') }}" alt="Smart Dental Care for Teens & Young Adults">
          <span class="tag">The Buzz Nepal</span>
        </div>
        <div class="press-card-body">
          <h3>Smart Dental Care for Teens &amp; Young Adults</h3>
          <p>Dr. Nikita Agarwal shares practical dental care tips to help teenagers and young adults maintain healthy smiles and prevent common oral health concerns.</p>
          <a href="https://thebuzznepal.com/smart-dental-care-for-teenagers-and-young-adults-by-dental-expert/" target="_blank" rel="noopener" class="read-link">Read Article <svg viewBox="0 0 20 20" fill="none"><path d="M7 13L13 7M8 7h5v5" stroke="currentColor" stroke-width="1.5"/></svg></a>
        </div>
      </div>
    </div>
  </section>

  <!-- FOLLOW -->
  <section class="features">
    <div class="social-follow">
      <h2>Follow Dr. Nikita Agarwal</h2>
      <p>Follow Dr. Nikita Agarwal for dental insights, smile transformations, and behind-the-scenes moments from Studio Dentale.</p>
      <div class="social-follow-links">
        <a href="https://www.instagram.com/dr_nikita.agarwal/" target="_blank" rel="noopener">Instagram <img src="{{ asset('assets/images/ig-color.webp') }}" alt="Instagram"></a>
        <a href="https://www.tiktok.com/@dr_nikita.agrawal" target="_blank" rel="noopener">Tiktok <img src="{{ asset('assets/images/tiktok-color.webp') }}" alt="TikTok"></a>
        <a href="https://www.linkedin.com/in/dr-nikita-agarwal/" target="_blank" rel="noopener">Linkedin <img src="{{ asset('assets/images/linkedin-color.webp') }}" alt="linkedin"></a>
      </div>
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

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'dp', 'dark' => true])
    </div>
  </section>

@endsection
