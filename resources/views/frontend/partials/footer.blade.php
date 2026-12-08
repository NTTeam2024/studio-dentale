@php
    // Footer nav is fixed, curated editorial copy (location details, treatment
    // category labels grouped by theme) rather than a literal list of Post
    // rows, so it stays static chrome — only the destination URLs are routed
    // through url() so they resolve correctly once the pages exist.
@endphp
<footer class="site-footer">
  <div class="footer-top">
    <div class="footer-brand">
      <img src="{{ asset('assets/images/footer-logo.webp') }}" alt="Studio Dentale logo" class="footer-logo">
      <p>Studio Dentale is a modern, technology-driven dental clinic in Nepal, offering advanced, personalised dental care with a focus on precision, comfort and natural results.</p>
      <div class="footer-socials">
        <a href="https://www.facebook.com/studiodentalenp/" aria-label="Facebook" target="_blank" rel="noopener"><img src="{{ asset('assets/images/facebook.webp') }}" alt="facebook icon"></a>
        <a href="https://www.tiktok.com/@studio_dentale" aria-label="TikTok" target="_blank" rel="noopener"><img src="{{ asset('assets/images/tiktok.webp') }}" alt="tiktok icon"></a>
        <a href="https://www.instagram.com/studiodentale_/" aria-label="Instagram" target="_blank" rel="noopener"><img src="{{ asset('assets/images/instagram.webp') }}" alt="instagram icon"></a>
        <a href="https://www.linkedin.com/company/studio-dentale-naxal/" aria-label="LinkedIn" target="_blank" rel="noopener"><img src="{{ asset('assets/images/linkedin.webp') }}" alt="linkedin icon"></a>
        <a href="https://www.youtube.com/channel/UCkPpjBNTAFgNcjDe4QNuFfA" aria-label="YouTube" target="_blank" rel="noopener"><img src="{{ asset('assets/images/youtube.webp') }}" alt="youtube icon"></a>
      </div>
    </div>

    <div class="footer-columns">
      <div class="footer-col">
        <h4>Quick Links</h4>
        <ul>
          <li><a href="{{ site_url('/') }}">Home</a></li>
          <li><a href="{{ site_url('about-us') }}">Why Studio Dentale</a></li>
          <li><a href="{{ site_url('technology-standards') }}">Technology &amp; Standards</a></li>
          <li><a href="{{ site_url('smile-gallery') }}">Smile Gallery</a></li>
          <li><a href="{{ site_url('gallery') }}">Practice Gallery</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Treatments</h4>
        <ul>
          <li><a href="{{ site_url('preventive-treatments') }}">Preventive Treatments</a></li>
          <li><a href="{{ site_url('cosmetic-dentistry') }}">Cosmetic Treatments</a></li>
          <li><a href="{{ site_url('dental-implants') }}">Dental Implants</a></li>
          <li><a href="{{ site_url('orthodontics') }}">Orthodontic Treatments</a></li>
          <li><a href="{{ site_url('general-dentistry') }}">General Treatments</a></li>
          <li><a href="{{ site_url('pediatric-dentistry') }}">Pediatric Treatments</a></li>
          <li><a href="{{ site_url('laser-treatments') }}">Laser Treatments</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Other</h4>
        <ul>
          <li><a href="{{ site_url('what-patients-say') }}">Testimonials</a></li>
          <li><a href="{{ site_url('blog') }}">Blogs</a></li>
          <li><a href="{{ site_url('smile-gallery') }}">Smile Gallery</a></li>
          <li><a href="{{ site_url('emergency-care') }}">Emergency Care</a></li>
          <li><a href="{{ site_url('contact') }}">Book Appointment</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Kathmandu</h4>
        <ul>
          <li><a href="tel:+9774532180">+977- 4532180</a>/ <a href="tel:+9774532181">81</a></li>
          <li><a href="mailto:info@studiodentale.org">info@studiodentale.org</a></li>
          <li>Bhagwati Marg 810,<br>Kathmandu 44600, Nepal</li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Lalitpur</h4>
        <ul>
          <li><a href="tel:+9779801119282 ">+977 980-1119282</a></li>
          <li><a href="mailto:info@studiodentale.org">info@studiodentale.org</a></li>
          <li>Opposite the Army Chief's Residence Main Gate, Ashiyana Complex, Lalitpur, 2nd Floor.</li>
        </ul>
      </div>
    </div>
  </div>

  <div class="footer-divider"></div>

  <div class="footer-bottom">
    <p>Copyright &copy; <span data-current-year>{{ date('Y') }}</span> Studio Dentale All Rights Reserved</p>
    <p>Website is designed and developed by <a href="https://www.ninetriangles.com" target="_blank" rel="noopener">nine triangles</a></p>
  </div>
</footer>

{{-- Reusable video popup — opened by any [data-video-id] trigger (see js/main.js initVideoModal) --}}
<div class="video-modal" data-video-modal aria-hidden="true">
  <div class="video-modal-backdrop" data-video-modal-close></div>
  <div class="video-modal-dialog" role="dialog" aria-modal="true" aria-label="Video player">
    <button type="button" class="video-modal-close" data-video-modal-close aria-label="Close video">
      <svg viewBox="0 0 24 24" fill="none"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="1.8"/></svg>
    </button>
    <div class="video-modal-frame" data-video-modal-frame></div>
  </div>
</div>
