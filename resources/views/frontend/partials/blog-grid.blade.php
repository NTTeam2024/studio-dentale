{{--
  Blog grid + pagination — extracted into its own partial so both the
  initial "/blog" page load (PostController::blogIndex) and the fetch()-driven
  category/pagination updates (PostController::blogData, called from
  initBlogListing() in main.js) render byte-identical markup.
--}}
<div class="blog-grid" data-blog-grid>
  @forelse ($posts as $blog)
    <article class="blog-card">
      <a class="thumb" href="{{ site_url($blog->post_url) }}">
        <img src="{{ !empty($blog->feature_image) ? asset($blog->feature_image) : asset('assets/images/treatment-preview.png') }}" alt="{{ $blog->post_title }}">
      </a>
      <div class="blog-card-body">
        <span class="meta">{{ $blog->categoryRelation->category_title ?? 'Dental Care' }} &bull; {{ optional($blog->display_date)->format('d M, Y') }}</span>
        <h3><a href="{{ site_url($blog->post_url) }}">{{ $blog->post_title }}</a></h3>
        <p>{{ \Illuminate\Support\Str::limit(strip_tags($blog->overview ?? $blog->post_subheading ?? ''), 140) }}</p>
        <a class="read-more" href="{{ site_url($blog->post_url) }}">Read Article <svg viewBox="0 0 20 20" fill="none"><path d="M7 13L13 7M8 7h5v5" stroke="currentColor" stroke-width="1.5"/></svg></a>
      </div>
    </article>
  @empty
    <p class="blog-grid-empty">No blog posts yet — check back soon.</p>
  @endforelse
</div>

@if ($posts->hasPages())
  <div class="blog-pagination" data-blog-pagination>
    @if ($posts->onFirstPage())
      <span class="is-prevnext" aria-disabled="true">Prev</span>
    @else
      <a href="{{ $posts->previousPageUrl() }}" data-blog-page="{{ $posts->currentPage() - 1 }}" class="is-prevnext">Prev</a>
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
      <a href="{{ $posts->url(1) }}" data-blog-page="1">{{ str_pad('1', 2, '0', STR_PAD_LEFT) }}</a>
      @if ($start > 2)
        <span class="is-ellipsis">&hellip;</span>
      @endif
    @endif

    @for ($page = $start; $page <= $end; $page++)
      @if ($page === $current)
        <span class="is-current">{{ str_pad((string) $page, 2, '0', STR_PAD_LEFT) }}</span>
      @else
        <a href="{{ $posts->url($page) }}" data-blog-page="{{ $page }}">{{ str_pad((string) $page, 2, '0', STR_PAD_LEFT) }}</a>
      @endif
    @endfor

    @if ($end < $last)
      @if ($end < $last - 1)
        <span class="is-ellipsis">&hellip;</span>
      @endif
      <a href="{{ $posts->url($last) }}" data-blog-page="{{ $last }}">{{ str_pad((string) $last, 2, '0', STR_PAD_LEFT) }}</a>
    @endif

    @if ($posts->hasMorePages())
      <a href="{{ $posts->nextPageUrl() }}" data-blog-page="{{ $posts->currentPage() + 1 }}" class="is-prevnext">Next</a>
    @else
      <span class="is-prevnext" aria-disabled="true">Next</span>
    @endif
  </div>
@endif
