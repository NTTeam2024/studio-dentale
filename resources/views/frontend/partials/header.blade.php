@php

    $menuBySlug = ($menuItems ?? collect())->keyBy('post_url');

    $aboutItem = $menuBySlug->get('about-us');
    $teamItem = $menuBySlug->get('our-team');
    $doctorItem = $menuBySlug->get('dr-nikita-agarwal');
    $testimonialsItem = $menuBySlug->get('what-patients-say');
    $smileGalleryItem = $menuBySlug->get('smile-gallery');
    $galleryItem = $menuBySlug->get('gallery');
    $blogItem = $menuBySlug->get('blog');

    $knownMenuSlugs = ['about-us', 'our-team', 'dr-nikita-agarwal', 'what-patients-say', 'smile-gallery', 'gallery', 'blog', 'technology-standards', 'emergency-care'];
    $extraMenuItems = ($menuItems ?? collect())->reject(fn($item) => in_array($item->post_url, $knownMenuSlugs, true));

    $navUrl = fn($slug) => site_url($slug);
@endphp
<header class="site-header">
  <div class="topbar">
    <div class="topbar-contacts">
      <div class="topbar-socials">
        <a href="https://www.facebook.com/studiodentalenp/" aria-label="Facebook" target="_blank" rel="noopener"><img src="{{ asset('assets/images/facebook.webp') }}" alt="Facebook"></a>
        <a href="https://www.tiktok.com/@studio_dentale" aria-label="TikTok" target="_blank" rel="noopener"><img src="{{ asset('assets/images/tiktok.webp') }}" alt="TikTok"></a>
        <a href="https://www.instagram.com/studiodentale_/" aria-label="Instagram" target="_blank" rel="noopener"><img src="{{ asset('assets/images/instagram.webp') }}" alt="Instagram"></a>
        <a href="https://www.linkedin.com/company/studio-dentale-naxal/" aria-label="LinkedIn" target="_blank" rel="noopener"><img src="{{ asset('assets/images/linkedin.webp') }}" alt="LinkedIn"></a>
        <a href="https://www.youtube.com/channel/UCkPpjBNTAFgNcjDe4QNuFfA" aria-label="YouTube" target="_blank" rel="noopener"><img src="{{ asset('assets/images/youtube.webp') }}" alt="YouTube"></a>
      </div>
    </div>
    <div class="topbar-info">
      <div class="topbar-item topbar-item--mail">
        <a href="mailto:info@studiodentale.org" class="topbar-item-link" target="_blank" rel="noopener" aria-label="Email info@studiodentale.org">
          <img src="{{ asset('assets/images/mail.webp') }}" alt="Email">
          <span>info@studiodentale.org</span>
        </a>
      </div>
      <div class="topbar-item topbar-item--phone">
        <a href="tel:+977-4532180" class="topbar-icon-link" aria-label="Call +977-4532180">
          <img src="{{ asset('assets/images/tel.webp') }}" alt="Phone">
        </a>
        <span><a href="tel:+977-4532180">+977-4532180</a> / <a href="tel:+977-4532181">81</a> &amp; Emergency care: <a href="tel:+9779801119275">+977-9801119275</a> / <a href="tel:+9779801119277">77</a></span>
      </div>
      <div class="topbar-item topbar-item--hours">
        <img src="{{ asset('assets/images/clock.webp') }}" alt="Hours">
        <span>10:00 AM until 7:00 PM, Sat: By Appointment</span>
      </div>
    </div>
  </div>

  <nav class="navbar">
    <a href="{{ site_url('/') }}" class="navbar-logo" aria-label="Studio Dentale home">
      <img src="{{ asset('assets/images/logo.webp') }}" alt="Studio Dentale logo" fetchpriority="high">
    </a>

    <div class="navbar-menu">
      <div class="nav-dropdown">
        <a href="{{ $navUrl($aboutItem->post_url ?? 'about-us') }}" class="nav-link">{{ $aboutItem->post_title ?? 'About Us' }}
          <svg class="caret" viewBox="0 0 24 24" fill="none"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2"/></svg>
        </a>
        <div class="dropdown-panel">
          <a href="{{ $navUrl($aboutItem->post_url ?? 'about-us') }}">{{ $aboutItem->post_title ?? 'Why Studio Dentale' }}</a>
          <a href="{{ $navUrl($teamItem->post_url ?? 'our-team') }}">{{ $teamItem->post_title ?? 'Meet Our Team' }}</a>
          <a href="{{ $navUrl($doctorItem->post_url ?? 'dr-nikita-agarwal') }}">{{ $doctorItem->post_title ?? 'Meet Dr. Nikita' }}</a>
          <a href="{{ site_url('gallery') }}">Practice Gallery</a>
          <a href="{{ site_url('technology-standards') }}">Technology &amp; Standards</a>
        </div>
      </div>
      <a href="{{ $navUrl($testimonialsItem->post_url ?? 'what-patients-say') }}" class="nav-link">{{ $testimonialsItem->post_title ?? 'What Patients Say' }}</a>
      <div class="nav-dropdown">
        <a href="{{ site_url('/') }}#treatments" class="nav-link">Our Treatments
          <svg class="caret" viewBox="0 0 24 24" fill="none"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2"/></svg>
        </a>
        <div class="dropdown-panel mega-menu">
          <div class="mega-menu-col">
            <a href="{{ site_url('preventive-treatments') }}" class="mega-menu-heading">
              <img src="{{ asset('assets/images/preventive.webp') }}" alt="preventive care icon" class="mega-menu-icon">
              Preventive Treatments
            </a>
            <a href="{{ site_url('routine-dental-check-ups') }}">Routine Dental Check-ups</a>
            <a href="{{ site_url('oral-prophylaxis') }}">Oral Prophylaxis (Scaling &amp; Polishing)</a>
            <a href="{{ site_url('preventive-fluoride-treatment') }}">Fluoride Treatment</a>
            <a href="{{ site_url('preventive-dental-sealants') }}">Dental Sealants</a>
          </div>
          <div class="mega-menu-col">
            <a href="{{ site_url('cosmetic-dentistry') }}" class="mega-menu-heading">
              <img src="{{ asset('assets/images/cosmetic.webp') }}" alt="Cosmetic treatments sparkle icon" class="mega-menu-icon">
              Cosmetic Treatments
            </a>
            <a href="{{ site_url('teeth-whitening') }}">Teeth Whitening</a>
            <a href="{{ site_url('laser-assisted-teeth-whitening') }}">Laser Teeth Whitening</a>
            <a href="{{ site_url('porcelain-veneers') }}">Porcelain Veneers</a>
            <a href="{{ site_url('smile-makeover') }}">Smile Makeover</a>
            <a href="{{ site_url('gum-contouring') }}">Gum Contouring</a>
            <a href="{{ site_url('white-fillings') }}">Cosmetic Tooth Fillings</a>
          </div>
          <div class="mega-menu-col">
            <a href="{{ site_url('dental-implants') }}" class="mega-menu-heading">
              <img src="{{ asset('assets/images/restorative.webp') }}" alt="General/restorative treatments icon" class="mega-menu-icon">
              Dental Implants
            </a>
            <a href="{{ site_url('dental-implants') }}">Dental Implants</a>
          </div>
          <div class="mega-menu-col">
            <a href="{{ site_url('orthodontics') }}" class="mega-menu-heading">
              <img src="{{ asset('assets/images/orthodontics.webp') }}" alt="braces on tooth icon" class="mega-menu-icon">
              Orthodontic Treatments
            </a>
            <a href="{{ site_url('clear-aligners') }}">Clear Aligners / Invisible Braces</a>
            <a href="{{ site_url('metallic-braces') }}">Metal Braces</a>
            <a href="{{ site_url('ceramic-braces') }}">Ceramic Braces / Tooth-Colored Braces</a>
          </div>
          <div class="mega-menu-col">
            <a href="{{ site_url('general-dentistry') }}" class="mega-menu-heading">
              <img src="{{ asset('assets/images/restorative.webp') }}" alt="General/restorative treatments icon" class="mega-menu-icon">
              General Treatments
            </a>
            <a href="{{ site_url('dental-crowns') }}">Dental Crowns</a>
            <a href="{{ site_url('bridges') }}">Dental Bridges</a>
            <a href="{{ site_url('tooth-colored-fillings') }}">Tooth-Colored Fillings</a>
            <a href="{{ site_url('root-canal-treatment') }}">Root Canal Treatment</a>
            <a href="{{ site_url('dentures') }}">Dentures</a>
            <a href="{{ site_url('gum-disease') }}">Gum Disease Treatment</a>
            <a href="{{ site_url('extraction') }}">Tooth Extraction &amp; Oral Surgery</a>
          </div>
          <div class="mega-menu-col">
            <a href="{{ site_url('pediatric-dentistry') }}" class="mega-menu-heading">
              <img src="{{ asset('assets/images/pediatric.webp') }}" alt="pediatric dental care icon" class="mega-menu-icon">
              Pediatric Treatments
            </a>
            <a href="{{ site_url('childrens-dental-checkups') }}">Children's Dental Check-ups</a>
            <a href="{{ site_url('teething') }}">Teething Problems</a>
            <a href="{{ site_url('fluoride-treatment') }}">Fluoride Treatment</a>
            <a href="{{ site_url('dental-sealants') }}">Dental Sealants</a>
            <a href="{{ site_url('tooth-decay-treatment') }}">Tooth Decay Treatment</a>
            <a href="{{ site_url('pediatric-fillings') }}">Pediatric Fillings</a>
            <a href="{{ site_url('early-orthodontic-assessment') }}">Early Orthodontic Assessment</a>
          </div>
          <div class="mega-menu-col">
            <a href="{{ site_url('laser-treatments') }}" class="mega-menu-heading">
              <img src="{{ asset('assets/images/restorative.webp') }}" alt="General/restorative treatments icon" class="mega-menu-icon">
              Laser Treatments
            </a>
            <a href="{{ site_url('laser-assisted-teeth-whitening') }}">Laser-Assisted Teeth Whitening</a>
            <a href="{{ site_url('laser-assisted-gum-treatment') }}">Laser-Assisted Gum Treatment</a>
            <a href="{{ site_url('laser-assisted-gum-surgeries') }}">Laser Gum Surgery</a>
            <a href="{{ site_url('laser-assisted-tmj-treatment') }}">Laser-Assisted TMJ Treatment</a>
          </div>
          <div class="mega-menu-cta">
            <h4>Unsure what you need?</h4>
            <p>Book a comprehensive consultation with our experts to find the perfect treatment plan.</p>
            <a href="{{ site_url('contact') }}" class="btn btn-white">Book Consultation</a>
          </div>
        </div>
      </div>
      <a href="{{ site_url('contact') }}" class="btn btn-primary header-book-btn">Book Appointment
        <img src="{{ asset('assets/images/calendar.webp') }}" alt="calendar icon" width="15" height="16">
      </a>
      <div class="nav-dropdown">
        <button class="icon-btn" aria-label="More pages" data-more-toggle>
          <svg class="hamburger-icon" viewBox="0 0 24 24" fill="none"><path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="1.8"/></svg>
          <svg class="close-icon" viewBox="0 0 24 24" fill="none"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="1.8"/></svg>
        </button>
        <div class="dropdown-panel more-menu" data-more-menu>
          <a href="{{ $navUrl($smileGalleryItem->post_url ?? 'smile-gallery') }}">{{ $smileGalleryItem->post_title ?? 'Smile Gallery' }}</a>
          <a href="{{ $navUrl($blogItem->post_url ?? 'blog') }}">{{ $blogItem->post_title ?? 'Blogs' }}</a>
          <a href="{{ site_url('emergency-care') }}">Emergency Care</a>
          @foreach($extraMenuItems as $extraItem)
          <a href="{{ $navUrl($extraItem->post_url) }}">{{ $extraItem->post_title }}</a>
          @endforeach
        </div>
      </div>
    </div>

    <div class="mobile-navbar-actions">
      <a href="{{ site_url('contact') }}" class="btn btn-primary mobile-book-btn">
        Book Appointment
        <img src="{{ asset('assets/images/calendar.webp') }}" alt="calendar icon" width="15" height="16">
      </a>
      <button class="navbar-toggle" data-nav-toggle aria-label="Open menu">
        <svg viewBox="0 0 24 24" fill="none"><path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="1.8"/></svg>
      </button>
    </div>
  </nav>
</header>

<div class="mobile-menu" data-mobile-menu>
  <div class="mobile-menu-panel">
    <button class="mobile-menu-close" data-mobile-menu-close aria-label="Close menu">
      <svg viewBox="0 0 24 24" fill="none"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="1.8"/></svg>
    </button>

    <div class="mobile-menu-contact">
      <a href="mailto:info@studiodentale.org" class="mobile-menu-contact-item"><img src="{{ asset('assets/images/mail.webp') }}" alt="mail icon">info@studiodentale.org</a>
      <a href="tel:+9774532180" class="mobile-menu-contact-item"><img src="{{ asset('assets/images/tel.webp') }}" alt="call icon">+977-4532180 / 81 &amp; Emergency care: +977-9801119277 / 75</a>
      <div class="mobile-menu-contact-item"><img src="{{ asset('assets/images/clock.webp') }}" alt="clock icon">10:00 AM until 7:00 PM, Sat: By Appointment</div>
    </div>

    <nav class="mobile-menu-links">
      <details class="mobile-menu-group">
        <summary>{{ $aboutItem->post_title ?? 'About Us' }}</summary>
        <div class="mobile-menu-sublinks">
          <a href="{{ $navUrl($aboutItem->post_url ?? 'about-us') }}">{{ $aboutItem->post_title ?? 'Why Studio Dentale' }}</a>
          <a href="{{ $navUrl($teamItem->post_url ?? 'our-team') }}">{{ $teamItem->post_title ?? 'Meet Our Team' }}</a>
          <a href="{{ $navUrl($doctorItem->post_url ?? 'dr-nikita-agarwal') }}">{{ $doctorItem->post_title ?? 'Meet Dr. Nikita' }}</a>
        </div>
      </details>
      <a href="{{ $navUrl($testimonialsItem->post_url ?? 'what-patients-say') }}" class="nav-link">{{ $testimonialsItem->post_title ?? 'What Patients Say' }}</a>
      <details class="mobile-menu-group" open>
        <summary>Our Treatments</summary>
        <div class="mobile-menu-sublinks">
          <details class="mobile-menu-subgroup">
            <summary class="mobile-subheading"><img src="{{ asset('assets/images/preventive.webp') }}" alt="preventive care icon" class="mobile-menu-icon"> Preventive Treatments</summary>
            <div class="mobile-menu-deep-links">
            <a href="{{ site_url('routine-dental-check-ups') }}">Routine Dental Check-ups</a>
            <a href="{{ site_url('oral-prophylaxis') }}">Oral Prophylaxis (Scaling &amp; Polishing)</a>
            <a href="{{ site_url('preventive-fluoride-treatment') }}">Fluoride Treatment</a>
            <a href="{{ site_url('preventive-dental-sealants') }}">Dental Sealants</a>
            </div>
          </details>
          <details class="mobile-menu-subgroup">
            <summary class="mobile-subheading"><img src="{{ asset('assets/images/cosmetic.webp') }}" alt="Cosmetic treatments sparkle icon" class="mobile-menu-icon"> Cosmetic Treatments</summary>
            <div class="mobile-menu-deep-links">
            <a href="{{ site_url('teeth-whitening') }}">Teeth Whitening</a>
            <a href="{{ site_url('laser-assisted-teeth-whitening') }}">Laser Teeth Whitening</a>
            <a href="{{ site_url('porcelain-veneers') }}">Porcelain Veneers</a>
            <a href="{{ site_url('smile-makeover') }}">Smile Makeover</a>
            <a href="{{ site_url('gum-contouring') }}">Gum Contouring</a>
            <a href="{{ site_url('white-fillings') }}">Cosmetic Tooth Fillings</a>
            </div>
          </details>
          <details class="mobile-menu-subgroup">
            <summary class="mobile-subheading"><img src="{{ asset('assets/images/restorative.webp') }}" alt="General/restorative treatments icon" class="mobile-menu-icon"> Dental Implants</summary>
            <div class="mobile-menu-deep-links">
            <a href="{{ site_url('dental-implants') }}">Dental Implants</a>
            </div>
          </details>
          <details class="mobile-menu-subgroup">
            <summary class="mobile-subheading"><img src="{{ asset('assets/images/orthodontics.webp') }}" alt="braces on tooth icon" class="mobile-menu-icon"> Orthodontic Treatments</summary>
            <div class="mobile-menu-deep-links">
            <a href="{{ site_url('clear-aligners') }}">Clear Aligners / Invisible Braces</a>
            <a href="{{ site_url('metallic-braces') }}">Metal Braces</a>
            <a href="{{ site_url('ceramic-braces') }}">Ceramic Braces / Tooth-Colored Braces</a>
            </div>
          </details>
          <details class="mobile-menu-subgroup">
            <summary class="mobile-subheading"><img src="{{ asset('assets/images/restorative.webp') }}" alt="General/restorative treatments icon" class="mobile-menu-icon"> General Treatments</summary>
            <div class="mobile-menu-deep-links">
            <a href="{{ site_url('dental-crowns') }}">Dental Crowns</a>
            <a href="{{ site_url('bridges') }}">Dental Bridges</a>
            <a href="{{ site_url('tooth-colored-fillings') }}">Tooth-Colored Fillings</a>
            <a href="{{ site_url('root-canal-treatment') }}">Root Canal Treatment</a>
            <a href="{{ site_url('dentures') }}">Dentures</a>
            <a href="{{ site_url('gum-disease') }}">Gum Disease Treatment</a>
            <a href="{{ site_url('extraction') }}">Tooth Extraction &amp; Oral Surgery</a>
            </div>
          </details>
          <details class="mobile-menu-subgroup">
            <summary class="mobile-subheading"><img src="{{ asset('assets/images/pediatric.webp') }}" alt="pediatric dental care icon" class="mobile-menu-icon"> Pediatric Treatments</summary>
            <div class="mobile-menu-deep-links">
            <a href="{{ site_url('childrens-dental-checkups') }}">Children's Dental Check-ups</a>
            <a href="{{ site_url('teething') }}">Teething Problems</a>
            <a href="{{ site_url('fluoride-treatment') }}">Fluoride Treatment</a>
            <a href="{{ site_url('dental-sealants') }}">Dental Sealants</a>
            <a href="{{ site_url('tooth-decay-treatment') }}">Tooth Decay Treatment</a>
            <a href="{{ site_url('pediatric-fillings') }}">Pediatric Fillings</a>
            <a href="{{ site_url('early-orthodontic-assessment') }}">Early Orthodontic Assessment</a>
            </div>
          </details>
          <details class="mobile-menu-subgroup">
            <summary class="mobile-subheading"><img src="{{ asset('assets/images/restorative.webp') }}" alt="General/restorative treatments icon" class="mobile-menu-icon"> Laser Treatments</summary>
            <div class="mobile-menu-deep-links">
            <a href="{{ site_url('laser-assisted-teeth-whitening') }}">Laser-Assisted Teeth Whitening</a>
            <a href="{{ site_url('laser-assisted-gum-treatment') }}">Laser-Assisted Gum Treatment</a>
            <a href="{{ site_url('laser-assisted-gum-surgeries') }}">Laser Gum Surgery</a>
            <a href="{{ site_url('laser-assisted-tmj-treatment') }}">Laser-Assisted TMJ Treatment</a>
            </div>
          </details>
        </div>
      </details>
      <a href="{{ $navUrl($smileGalleryItem->post_url ?? 'smile-gallery') }}" class="nav-link">{{ $smileGalleryItem->post_title ?? 'Smile Gallery' }}</a>
      <a href="{{ $navUrl($galleryItem->post_url ?? 'gallery') }}" class="nav-link">{{ $galleryItem->post_title ?? 'Practice Gallery' }}</a>
      <a href="{{ $navUrl($blogItem->post_url ?? 'blog') }}" class="nav-link">{{ $blogItem->post_title ?? 'Blogs' }}</a>
      <!-- <a href="{{ site_url('contact') }}" class="nav-link">Telemedicine</a> -->
      <a href="{{ site_url('technology-standards') }}" class="nav-link">Technology &amp; Standards</a>
      <a href="{{ site_url('emergency-care') }}" class="nav-link">Emergency Care</a>
      @foreach($extraMenuItems as $extraItem)
      <a href="{{ $navUrl($extraItem->post_url) }}" class="nav-link">{{ $extraItem->post_title }}</a>
      @endforeach
    </nav>

    <a href="{{ site_url('contact') }}" class="btn btn-primary">Book Appointment
      <img src="{{ asset('assets/images/calendar.webp') }}" alt="calendar icon" width="15" height="16">
    </a>

    <div class="mobile-menu-socials">
      <a href="https://www.facebook.com/studiodentalenp/" aria-label="Facebook" target="_blank" rel="noopener"><img src="{{ asset('assets/images/facebook.webp') }}" alt="facebook icon"></a>      <a href="https://www.tiktok.com/@studio_dentale" aria-label="TikTok" target="_blank" rel="noopener"><img src="{{ asset('assets/images/tiktok.webp') }}" alt="tiktok icon"></a>
      <a href="https://www.instagram.com/studiodentale_/" aria-label="Instagram" target="_blank" rel="noopener"><img src="{{ asset('assets/images/instagram.webp') }}" alt="instagram icon"></a>
      <a href="https://www.linkedin.com/company/studio-dentale-naxal/" aria-label="LinkedIn" target="_blank" rel="noopener"><img src="{{ asset('assets/images/linkedin.webp') }}" alt="linkedin icon"></a>
      <a href="https://www.youtube.com/channel/UCkPpjBNTAFgNcjDe4QNuFfA" aria-label="YouTube" target="_blank" rel="noopener"><img src="{{ asset('assets/images/youtube.webp') }}" alt="youtube icon"></a>
    </div>
  </div>
</div>

<!-- Sticky Floating Message Widget -->
<!-- <a href="{{ site_url('/') }}#contact" class="floating-chat-widget" aria-label="Message Us">
  <img src="{{ asset('assets/images/message.webp') }}" alt="Message Us">
</a> -->
