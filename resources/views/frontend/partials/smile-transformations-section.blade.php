@php
    // Retrieve page-specific live transformations, or fallback to the latest 4 live transformations from DB
    if (!isset($transformations) || $transformations->isEmpty()) {
        $pageTransformations = (isset($post) && method_exists($post, 'smileTransformations'))
            ? $post->smileTransformations()->where('status', 1)->take(4)->get()
            : collect();
        
        $transformations = $pageTransformations->isNotEmpty()
            ? $pageTransformations
            : \App\Models\SmileTransformation::live()->orderBy('priority', 'asc')->orderBy('id', 'desc')->take(4)->get();
    }
@endphp

<section class="gallery-strip-section gallery-strip-section--white" id="gallery">
  <h2 class="heading-md">{{ $sectionTitle ?? 'Smile Transformations' }}</h2>
  <p class="section-lead-720-top">{{ $sectionSubtitle ?? 'Explore real treatment journeys and see how personalized care and advanced dentistry can transform both smiles and confidence.' }}</p>

  <div class="ba-grid mt-32">
    @forelse($transformations as $item)
      <div class="ba-card">
        @if($item->before_image && $item->after_image)
          <div class="half">
            <img src="{{ asset($item->before_image) }}" alt="Before smile transformation" class="img-cover" loading="lazy">
            <span class="ba-badge">Before</span>
          </div>
          <div class="half">
            <img src="{{ asset($item->after_image) }}" alt="After smile transformation" class="img-cover" loading="lazy">
            <span class="ba-badge">After</span>
          </div>
        @elseif($item->before_image)
          <div class="half">
            <img src="{{ asset($item->before_image) }}" alt="Before smile transformation" class="img-cover" loading="lazy">
            <span class="ba-badge">Before</span>
          </div>
          <div class="half">
            <img src="{{ asset($item->before_image) }}" alt="After smile transformation" class="img-cover" loading="lazy">
            <span class="ba-badge">After</span>
          </div>
        @elseif($item->after_image)
          <div class="half">
            <img src="{{ asset($item->after_image) }}" alt="Before smile transformation" class="img-cover" loading="lazy">
            <span class="ba-badge">Before</span>
          </div>
          <div class="half">
            <img src="{{ asset($item->after_image) }}" alt="After smile transformation" class="img-cover" loading="lazy">
            <span class="ba-badge">After</span>
          </div>
        @else
          <div class="half">
            <img src="{{ asset($item->image) }}" alt="Before smile transformation" class="img-cover" loading="lazy">
            <span class="ba-badge">Before</span>
          </div>
          <div class="half">
            <img src="{{ asset($item->image) }}" alt="After smile transformation" class="img-cover" loading="lazy">
            <span class="ba-badge">After</span>
          </div>
        @endif
      </div>
    @empty
      <div class="col-12 text-center py-5 text-muted">
        <p class="mb-0">No smile transformations added yet. Upload photos from the Admin Panel to display them here.</p>
      </div>
    @endforelse
  </div>

  <div class="text-center mt-32">
    <a href="{{ site_url('smile-gallery') }}" class="btn btn-primary">
      View Smile Gallery
      <svg width="16" height="10" viewBox="0 0 16 10" fill="none"><path d="M1 5h14M10 1l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
    </a>
  </div>
</section>
