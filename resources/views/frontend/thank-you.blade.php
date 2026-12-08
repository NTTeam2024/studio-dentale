@extends('layouts.app')

@section('content')

  {{--
    Registered as a plain route in routes/web.php (GET /thank-you), not
    resolved through the Post/Template catch-all like other pages — a
    static confirmation page doesn't need a CMS record. The Quick Enquiry
    form (main.js initEnquiryForm) redirects here after a successful submit.
  --}}

  <section class="thank-you-section">
    <div class="thank-you-icon">
      <svg viewBox="0 0 24 24" fill="none"><path d="M5 13l4 4 10-10" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </div>
    <h1>Thank You!</h1>
    <p>Your enquiry has been received. A member of our team at Studio Dentale will get back to you shortly to help plan your visit.</p>
    <div class="hero-btn-row" style="justify-content:center">
      <a href="{{ site_url('/') }}" class="btn btn-primary">Back to Home</a>
      <a href="{{ site_url('/#treatments') }}" class="btn btn-secondary">Explore Our Treatments</a>
    </div>
  </section>

@endsection
