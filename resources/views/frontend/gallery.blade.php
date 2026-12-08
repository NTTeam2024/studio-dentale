@extends('layouts.app')

@section('content')

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('uploads/practice-gallery/1788258535_6a96a8e768470.jpg') }}); --hero-bg-mobile:url({{ asset('uploads/practice-gallery/1788258535_6a96a8e768470.jpg') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Inside Studio Dentale' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'Explore our modern dental clinic, advanced technology, treatment spaces, and the comfortable environment designed to deliver exceptional patient care.' }}</p>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Practice Gallery' }}</span>
      </nav>
    </div>
  </section>

  <!-- CLINIC GRID (DYNAMIC FROM PRACTICE GALLERY MODULE) -->
  <section class="blog-section">
    @php
      $allPracticeGalleries = \App\Models\PracticeGallery::live()->orderBy('priority')->orderBy('id', 'desc')->get();
      $practiceCategories = $allPracticeGalleries->map(function($item) {
          return (object)[
              'slug' => $item->category_slug,
              'title' => $item->category_title,
          ];
      })->unique('slug')->values();
    @endphp
    <h2 class="heading-md text-center">Explore Our Clinic</h2>
    <p class="section-lead-720">Filter through different clinic zones to preview our spaces, machinery, and meticulous sterilization setups.</p>
    <div class="filter-pills" data-filter-group>
      <button type="button" class="is-active" data-filter="all">All</button>
      @forelse($practiceCategories as $category)
      <button type="button" data-filter="{{ $category->slug }}">{{ $category->title }}</button>
      @empty
      <button type="button" data-filter="treatment-rooms">Treatment Rooms</button>
      <button type="button" data-filter="imaging">Imaging &amp; Diagnostics</button>
      <button type="button" data-filter="in-house-lab">In-House Lab</button>
      <button type="button" data-filter="reception-lounge">Reception &amp; Lounge</button>
      @endforelse
    </div>
    <div class="clinic-grid" id="clinic-grid" data-filter-grid>
      @forelse($allPracticeGalleries as $item)
      <div class="clinic-card" data-category="{{ $item->category_slug }}">
        <img src="{{ asset($item->image) }}" alt="{{ $item->title ?? 'Studio Dentale Clinic' }}">
        @if($item->title)
        <span class="caption">{{ $item->title }}</span>
        @endif
      </div>
      @empty
      <div class="col-12 text-center py-5 text-muted">
        <p class="mb-0">No practice gallery photos added yet. Upload photos from the Admin Panel to display them here.</p>
      </div>
      @endforelse
    </div>
  </section>

  <!-- FAQ -->
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Common questions about our clinic and equipment.</p>
    <div class="faq-list">
      <div class="faq-item is-open">
        <button class="faq-question" type="button">What sterilization standards does Studio Dentale follow?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Every instrument is sterilized following medical-grade protocols between patients, and treatment areas are cleaned and disinfected after every visit.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Can I book a clinic tour before my first visit?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Yes — just mention it when booking your consultation and our team will be happy to show you around.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">What technology is used for diagnosis and treatment?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>We use CBCT 3D imaging, digital smile design, an in-house CAD/CAM lab, and laser-assisted dentistry across our treatment rooms.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Is parking available at the clinic?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Yes, both our Kathmandu and Lalitpur locations offer convenient parking for patients.</p></div>
      </div>
    </div>
  </section>

  <!-- CONTACT / VISIT US -->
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
      @include('frontend.partials.enquiry-form', ['idPrefix' => 'gallery', 'dark' => true])
    </div>
  </section>

@endsection
