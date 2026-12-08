@extends('layouts.app')

@section('content')

  {{--
    Category landing page — GET /category/{slug}. Not one of the 11 bespoke
    static-site designs, but required by the category.show route in SPEC.md.
    Reuses the same .page-hero / .blog-grid / .blog-pagination classes as the
    blog listing so it reads as a native page rather than an ad-hoc layout.
  --}}

  <!-- PAGE HERO -->
  <section class="page-hero page-hero--short" style="background-image:url('{{ !empty($category->feature_image) ? asset($category->feature_image) : asset('assets/images/treatment-hero.webp') }}');">
    <div class="page-hero-inner">
      <h1 class="page-hero-title page-hero-title--xs">{{ $category->category_title }}</h1>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $category->category_title }}</span>
      </nav>
    </div>
  </section>

  <section class="blog-section">
    @if(!empty($category->category_content))
      <div class="article-body article-body--tight">
        {!! clean_wp_content($category->category_content) !!}
      </div>
    @endif

    <div class="blog-grid">
      @forelse ($posts as $item)
        @php
          $itemUrl = url($item->post_url);
        @endphp
        <article class="blog-card">
          <a class="thumb" href="{{ $itemUrl }}">
            <img src="{{ !empty($item->feature_image) ? asset($item->feature_image) : asset('assets/images/treatment-preview.webp') }}" alt="{{ $item->post_title }}">
          </a>
          <div class="blog-card-body">
            <h3><a href="{{ $itemUrl }}">{{ $item->post_title }}</a></h3>
            <p>{{ \Illuminate\Support\Str::limit(strip_tags($item->overview ?? $item->post_subheading ?? ''), 140) }}</p>
            <a class="read-more" href="{{ $itemUrl }}">Read More <svg viewBox="0 0 20 20" fill="none"><path d="M7 13L13 7M8 7h5v5" stroke="currentColor" stroke-width="1.5"/></svg></a>
          </div>
        </article>
      @empty
        <p class="blog-grid-empty">No pages in this category yet.</p>
      @endforelse
    </div>

    @if ($posts->hasPages())
      <div class="blog-pagination">
        @if ($posts->onFirstPage())
          <span class="is-prevnext" aria-disabled="true">Prev</span>
        @else
          <a href="{{ $posts->previousPageUrl() }}" class="is-prevnext">Prev</a>
        @endif

        @php
          $current = $posts->currentPage();
          $last = $posts->lastPage();
          $start = max(1, $current - 1);
          $end = min($last, $current + 1);

          if ($current <= 3) {
            $end = min($last, 4);
          }
          if ($current >= $last - 2) {
            $start = max(1, $last - 3);
          }
        @endphp

        @if ($start > 1)
          <a href="{{ $posts->url(1) }}">{{ str_pad('1', 2, '0', STR_PAD_LEFT) }}</a>
          @if ($start > 2)
            <span class="is-ellipsis">&hellip;</span>
          @endif
        @endif

        @for ($page = $start; $page <= $end; $page++)
          @if ($page === $current)
            <span class="is-current">{{ str_pad((string) $page, 2, '0', STR_PAD_LEFT) }}</span>
          @else
            <a href="{{ $posts->url($page) }}">{{ str_pad((string) $page, 2, '0', STR_PAD_LEFT) }}</a>
          @endif
        @endfor

        @if ($end < $last)
          @if ($end < $last - 1)
            <span class="is-ellipsis">&hellip;</span>
          @endif
          <a href="{{ $posts->url($last) }}">{{ str_pad((string) $last, 2, '0', STR_PAD_LEFT) }}</a>
        @endif

        @if ($posts->hasMorePages())
          <a href="{{ $posts->nextPageUrl() }}" class="is-prevnext">Next</a>
        @else
          <span class="is-prevnext" aria-disabled="true">Next</span>
        @endif
      </div>
    @endif
  </section>

@endsection
