@extends('layouts.app')

@section('content')

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('assets/images/smile-hero.webp') }}); --hero-bg-mobile:url({{ asset('assets/images/smile-hero.webp') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--sm">{{ $post->post_heading ?? 'Every Smile Tells a Story' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? "Browse real patient transformations and see what's possible with expert dental care." }}</p>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Smile Gallery' }}</span>
      </nav>
    </div>
  </section>

  <!-- BEFORE & AFTER GRID -->
  <section class="blog-section">
    @php
      $allSmileTransformations = \App\Models\SmileTransformation::with('post')
        ->where('status', 1)
        ->orderBy('priority')->orderBy('id', 'desc')->get();
      
      $galleryCategories = $allSmileTransformations->map(function ($item) {
          return (object)[
              'slug' => $item->category_slug,
              'title' => $item->category_title,
          ];
      })->unique('slug')->values();
    @endphp
    <h2 class="heading-md text-center">Before &amp; After Transformations</h2>
    <p class="section-lead-720">See the difference expert care and modern dentistry can make.</p>
    <div class="filter-pills" data-filter-group>
      <button type="button" class="is-active" data-filter="all">All</button>
      @forelse($galleryCategories as $category)
      <button type="button" data-filter="{{ $category->slug }}">{{ $category->title }}</button>
      @empty
      <button type="button" data-filter="smile-makeover">Smile Makeover</button>
      <button type="button" data-filter="veneers">Veneers</button>
      <button type="button" data-filter="teeth-whitening">Teeth Whitening</button>
      <button type="button" data-filter="orthodontics">Orthodontics</button>
      <button type="button" data-filter="dental-implants">Dental Implants</button>
      <button type="button" data-filter="general-dentistry">Restorative Dentistry</button>
      <button type="button" data-filter="gum-treatment">Gum Treatment</button>
      @endforelse
    </div>
    <div class="ba-grid" data-filter-grid>
      @forelse($allSmileTransformations as $item)
      <div class="ba-card" data-category="{{ $item->category_slug }}">
        <div class="half">
          <img src="{{ asset($item->before_image ?: $item->image) }}" alt="Before smile transformation" class="img-cover">
          <span class="ba-badge">Before</span>
        </div>
        <div class="half">
          <img src="{{ asset($item->after_image ?: $item->image) }}" alt="After smile transformation" class="img-cover">
          <span class="ba-badge">After</span>
        </div>
      </div>
      @empty
      <div class="col-12 text-center py-5 text-muted">
        <p class="mb-0">No smile transformations added yet. Upload photos from the Admin Panel to display them here.</p>
      </div>
      @endforelse
    </div>
  </section>

  <!-- PATIENT SMILE STORIES -->
  @include('frontend.partials.testimonials-slider')

  <!-- FAQ -->
  <section class="faq-section">
    <h2>Frequently Asked Questions</h2>
    <p>Common questions about our smile transformation treatments.</p>
    <div class="faq-list">
      <div class="faq-item is-open">
        <button class="faq-question" type="button">How long do smile makeover results last?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>With good oral hygiene and regular check-ups, most cosmetic results — veneers, whitening, and restorations — last many years. Your dentist will give you a maintenance timeline specific to your treatment.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Are the before and after photos real patients?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Yes — every transformation shown is a real Studio Dentale patient, shared with their consent.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Can I get a treatment plan similar to one I see here?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Every smile is different, so your dentist will design a plan around your teeth, bite, and goals during a consultation.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button">Does insurance cover cosmetic treatments?<svg viewBox="0 0 20 20" fill="none"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8"/></svg></button>
        <div class="faq-answer"><p>Coverage varies by provider and treatment type. Our team can help you understand your options during your visit.</p></div>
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
      @include('frontend.partials.enquiry-form', ['idPrefix' => 'sg', 'dark' => true])
    </div>
  </section>

@endsection
