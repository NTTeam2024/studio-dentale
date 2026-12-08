@php
    // Reusable Quick Enquiry form, ported from the `<form data-enquiry-form>`
    // markup repeated (with only a per-page id prefix + minor color styling)
    // across index.html, about.html, meet-our-team.html, what-patients-say.html,
    // practice-gallery.html, smile-gallery.html, cosmetic-dentistry.html and
    // teeth-whitening.html in the static site. Extracted into one partial here
    // instead of duplicating ~60 lines of identical markup per template.
    //
    // Params:
    //   $idPrefix         string  unique prefix for field ids on this page (e.g. "home", "about")
    //   $dark             bool    use the .form-dark variant (index.html hero card)
    //   $selectedService  string|null  pre-select a Service of Interest option
    $idPrefix = $idPrefix ?? 'enq';
    $dark = $dark ?? false;
    $selectedService = $selectedService ?? null;
    $recaptchaSiteKey = config('services.recaptcha.site_key') ?: '6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI';
@endphp
<div class="contact-form-card{{ $dark ? ' form-dark' : '' }}">
  <h3 class="{{ $dark ? '' : 'enquiry-heading--light' }}">Quick Enquiry</h3>
  <p class="form-lead {{ $dark ? '' : 'enquiry-lead--light' }}">Share your details and our team will connect with you shortly.</p>

  @if (isset($errors) && $errors->any())
    <p class="form-error-msg">{{ $errors->first() }}</p>
  @endif
  @if (session('lead_success'))
    <p class="form-success-msg">{{ session('lead_success') }}</p>
  @endif

  <form data-enquiry-form novalidate method="POST" action="{{ route('lead.store') }}">
    @csrf
    <input type="hidden" name="source_page" value="{{ site_url(request()->path()) }}">

    <div class="form-row">
      <div class="form-group">
        <label for="{{ $idPrefix }}-full-name">Full name</label>
        <input type="text" id="{{ $idPrefix }}-full-name" name="full_name" placeholder="Enter your full name" value="{{ old('full_name') }}" required>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label for="{{ $idPrefix }}-phone">Phone</label>
        <input type="tel" id="{{ $idPrefix }}-phone" name="phone" placeholder="Your phone number" minlength="10" maxlength="15" value="{{ old('phone') }}" required>
      </div>
      <div class="form-group">
        <label for="{{ $idPrefix }}-email">Email</label>
        <input type="email" id="{{ $idPrefix }}-email" name="email" placeholder="Email address" value="{{ old('email') }}" required>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label for="{{ $idPrefix }}-service">Service of Interest</label>
        <select id="{{ $idPrefix }}-service" name="service" required>
          <option value="" @if(!$selectedService) selected disabled @endif>Select service</option>
          <option value="Preventive Treatments" @selected(in_array(old('service', $selectedService), ['Preventive Treatments', 'preventive', 'preventive-treatments']))>Preventive Treatments</option>
          <option value="Cosmetic Treatments" @selected(in_array(old('service', $selectedService), ['Cosmetic Treatments', 'cosmetic', 'cosmetic-treatments', 'teeth-whitening']))>Cosmetic Treatments</option>
          <option value="Dental Implants" @selected(in_array(old('service', $selectedService), ['Dental Implants', 'implants', 'dental-implants']))>Dental Implants</option>
          <option value="Orthodontic Treatments" @selected(in_array(old('service', $selectedService), ['Orthodontic Treatments', 'orthodontics', 'orthodontic-treatments']))>Orthodontic Treatments</option>
          <option value="General Treatments" @selected(in_array(old('service', $selectedService), ['General Treatments', 'general', 'general-treatments', 'restorative']))>General Treatments</option>
          <option value="Pediatric Treatments" @selected(in_array(old('service', $selectedService), ['Pediatric Treatments', 'pediatric', 'pediatric-treatments']))>Pediatric Treatments</option>
          <option value="Laser Treatments" @selected(in_array(old('service', $selectedService), ['Laser Treatments', 'laser', 'laser-treatments']))>Laser Treatments</option>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label for="{{ $idPrefix }}-mode">Mode of service</label>
        <select id="{{ $idPrefix }}-mode" name="mode" required>
          <option value="" selected disabled>Select the mode of service</option>
          <option value="in-clinic" @selected(old('mode') === 'in-clinic')>In-clinic</option>
          <option value="virtual" @selected(old('mode') === 'virtual')>Virtual consultation</option>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label for="{{ $idPrefix }}-date">Preferred date</label>
        <input type="date" id="{{ $idPrefix }}-date" name="preferred_date" min="{{ date('Y-m-d') }}" value="{{ old('preferred_date') }}" required>
      </div>
      <div class="form-group">
        <label for="{{ $idPrefix }}-time">Preferred Time</label>
        <input type="time" id="{{ $idPrefix }}-time" name="preferred_time" value="{{ old('preferred_time') }}" required>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label for="{{ $idPrefix }}-message">Message</label>
        <textarea id="{{ $idPrefix }}-message" name="message" placeholder="Tell us more about...">{{ old('message') }}</textarea>
      </div>
    </div>

    {{-- Google reCAPTCHA v2 ("I'm not a robot" checkbox). Site key below falls
         back to Google's shared TEST key (always passes, shows a "for testing
         purposes only" watermark) when RECAPTCHA_SITE_KEY isn't set — swap it
         for a real key from https://www.google.com/recaptcha/admin (together
         with RECAPTCHA_SECRET_KEY) before this goes live. --}}
    <div class="g-recaptcha" data-sitekey="{{ $recaptchaSiteKey }}"></div>

    <p data-form-feedback class="hidden"></p>

    <button type="submit" class="btn btn-primary">Submit</button>
  </form>
</div>
