@php
    $limitCount = isset($limit) ? $limit : 6;
    $allTestimonials = $testimonials ?? \App\Models\Testimonial::live()->orderBy('priority', 'asc')->orderBy('id', 'desc')->get();
    
    $textQuery = $allTestimonials->where('type', 'text');
    $videoQuery = $allTestimonials->where('type', 'video');
    
    $isUnlimited = ($limitCount === 'all' || $limitCount === null || $limitCount === false);

    // If unlimited (e.g. on what-patients-say page), show ALL video & text testimonials
    // If limited (e.g. in slider/homepage), show 5 videos and 6 text reviews
    $videoTestimonials = $isUnlimited ? $videoQuery : $videoQuery->take(5);
    $textTestimonials = $isUnlimited ? $textQuery : $textQuery->take(6);
@endphp

@if($videoTestimonials->count() > 0)
  <!-- VIDEO TESTIMONIALS (SLIDER SHOWS 5; DEDICATED PAGE SHOWS ALL 9 WRAPPED IN ROWS) -->
  <section class="video-row-section">
    <h2>Smiles Built on Trust</h2>
    <p>Watch real patient experiences and treatment journeys at Studio Dentale.</p>
    <div class="video-row {{ $isUnlimited ? 'video-row--wrap' : '' }}" data-gallery-strip>
      @foreach($videoTestimonials as $item)
      <div class="video-card video-card--compact">
        <div class="thumb thumb--compact">
          <iframe src="https://www.youtube.com/embed/{{ $item->youtube_id }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="{{ $item->patient_name }}"></iframe>
        </div>
        <h3 class="video-card-title">{{ $item->patient_name }}</h3>
        <span class="tag video-card-tag">{{ $item->treatment_name ?? 'Smile Transformation' }}</span>
      </div>
      @endforeach
    </div>
  </section>
@endif

@if($textTestimonials->count() > 0)
  <!-- TEXT REVIEWS (WRAP MULTIPLE ROWS: 3 PER ROW ON DESKTOP) -->
  <section class="features features--white" id="testimonials">
    <div class="section-heading-row text-center">
      <h2>Trusted by Hundreds of Happy Patients</h2>
      <p class="section-lead-narrow">Patient experiences built on trust, comfort, and exceptional care.</p>
    </div>
    <div class="review-grid review-grid--multirow">
      @foreach($textTestimonials as $item)
      @php
          $contentLength = strlen($item->content);
          $charLimit = 160;
          $isLong = $contentLength > $charLimit;
          $shortContent = $isLong ? substr($item->content, 0, $charLimit) : $item->content;
          $restContent = $isLong ? substr($item->content, $charLimit) : '';
      @endphp
      <div class="review-card">
        <div class="stars-row">
          <span class="stars">
            @for($s = 1; $s <= $item->rating; $s++)
            <svg viewBox="0 0 20 20"><path d="M10 1l2.6 5.9 6.4.6-4.8 4.4 1.4 6.3L10 15l-5.6 3.2 1.4-6.3L1 7.5l6.4-.6L10 1z"/></svg>
            @endfor
          </span>
          @if($item->treatment_name)
          <span class="tag">{{ Str::limit($item->treatment_name, 25) }}</span>
          @endif
        </div>
        <h3>"{{ Str::limit($item->content, 50) }}"</h3>
        <p class="quote">
          <span class="quote-text-main">{{ $shortContent }}</span>@if($isLong)<span class="quote-text-more hidden">{{ $restContent }}</span><button type="button" class="read-more-btn" onclick="toggleTestimonialReadMore(this)">... Read More</button>@endif
        </p>
        <div class="reviewer">
          <div class="avatar">{{ strtoupper(substr($item->patient_name, 0, 2)) }}</div>
          <div>
            <h4>{{ $item->patient_name }}</h4>
            <p>{{ $item->patient_location ?? ($item->treatment_name ?? 'Dental Patient') }}</p>
          </div>
        </div>
      </div>
      @endforeach
    </div>

    @if(!$isUnlimited)
    <!-- VIEW MORE BUTTON LINKING TO TESTIMONIALS PAGE -->
    <div class="text-center" style="margin-top: 40px;">
      <a href="{{ site_url('what-patients-say') }}" class="btn btn-primary">
        View All Testimonials
        <svg width="16" height="10" viewBox="0 0 16 10" fill="none"><path d="M1 5h14M10 1l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
      </a>
    </div>
    @endif
  </section>
@endif

<style>
/* ---------- Video Row Multi-Row Wrap (Used on dedicated testimonials page) ---------- */
.video-row--wrap {
  display: flex !important;
  flex-wrap: wrap !important;
  justify-content: center !important;
  gap: 24px !important;
  overflow-x: visible !important;
  max-width: var(--container-width, 1280px) !important;
  margin: 0 auto !important;
}

/* ---------- Review Grid Multi-Row Wrap (3 per row on desktop) ---------- */
.review-grid--multirow {
  display: flex !important;
  flex-wrap: wrap !important;
  justify-content: center !important;
  gap: 24px !important;
  max-width: var(--container-width, 1280px) !important;
  margin: 0 auto !important;
}
.review-grid--multirow .review-card {
  flex: 0 0 calc(33.333% - 16px) !important;
  max-width: calc(33.333% - 16px) !important;
  min-width: 300px !important;
  box-sizing: border-box !important;
}

@media (max-width: 1024px) {
  .review-grid--multirow .review-card {
    flex: 0 0 calc(50% - 12px) !important;
    max-width: calc(50% - 12px) !important;
  }
}
@media (max-width: 640px) {
  .review-grid--multirow .review-card {
    flex: 0 0 100% !important;
    max-width: 100% !important;
  }
}

/* ---------- Compact Responsive Video Cards ---------- */
.video-card--compact {
  width: 210px !important;
  max-width: 210px !important;
  flex-shrink: 0;
  border-radius: 14px;
}
.thumb--compact {
  position: relative;
  width: 100%;
  aspect-ratio: 9/14 !important;
  max-height: 320px !important;
  background: #000;
  overflow: hidden;
  border-radius: 10px;
}
.thumb--compact iframe {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  border: 0;
}
.video-card-title {
  padding: 10px 14px 2px !important;
  font-size: 14.5px !important;
  font-weight: 700;
  color: var(--color-black-500, #132e47);
}
.video-card-tag {
  margin: 0 14px 10px !important;
  display: inline-block;
  font-size: 11px !important;
}

/* ---------- Read More Button & Smooth Expansion ---------- */
.quote .hidden {
  display: none !important;
}
.read-more-btn {
  background: transparent;
  border: none;
  color: #0297C8;
  font-weight: 600;
  font-size: 13.5px;
  cursor: pointer;
  padding: 0 0 0 4px;
  margin: 0;
  display: inline-block;
  transition: color 0.2s ease;
}
.read-more-btn:hover {
  color: #055495;
  text-decoration: underline;
}
</style>

<script>
function toggleTestimonialReadMore(btn) {
  var moreText = btn.previousElementSibling;
  if (moreText.classList.contains('hidden')) {
    moreText.classList.remove('hidden');
    btn.textContent = ' Read Less';
  } else {
    moreText.classList.add('hidden');
    btn.textContent = '... Read More';
  }
}
</script>
