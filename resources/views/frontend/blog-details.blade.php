@extends('layouts.app')

@section('content')

  <article>
    <div class="article-hero">
      <nav class="breadcrumb breadcrumb--article" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('blog') }}">Blog</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ \Illuminate\Support\Str::limit($post->post_title, 60) }}</span>
      </nav>

      <div class="article-meta-row">
        <div>
          <h1 class="article-title">{{ $post->post_title }}</h1>
          <p class="article-date">
            <span class="meta">{{ $post->categoryRelation->category_title ?? 'Dental Care' }}</span>
            &nbsp;·&nbsp;
            {{ optional($post->display_date)->format('j M, Y') }}
          </p>
        </div>
      </div>

      <img class="article-cover" src="{{ !empty($post->feature_image) ? asset($post->feature_image) : asset('assets/images/treatment-preview.webp') }}" alt="{{ $post->post_title }}">

      <div class="share-row">
        <span>Share this article</span>
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener" aria-label="Share on Facebook"><svg viewBox="0 0 24 24"><path d="M22 12a10 10 0 1 0-11.6 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.4h-1.3c-1.2 0-1.6.8-1.6 1.6V12h2.8l-.4 2.9h-2.4v7A10 10 0 0 0 22 12z"/></svg></a>
        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><svg viewBox="0 0 24 24"><path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9h4v12H3V9zm7 0h3.8v1.6h.1c.5-1 1.9-2 3.9-2 4.1 0 4.9 2.7 4.9 6.2V21h-4v-5.6c0-1.3 0-3-1.9-3s-2.1 1.4-2.1 2.9V21h-4V9z"/></svg></a>
        <a href="https://wa.me/?text={{ urlencode(url()->current()) }}" target="_blank" rel="noopener" aria-label="Share on WhatsApp"><svg viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2zm5.7 14.3c-.2.6-1.3 1.2-1.9 1.3-.5.1-1.1.1-1.8-.1-.4-.1-.9-.3-1.6-.6-2.8-1.2-4.6-4-4.7-4.2-.1-.2-1.1-1.5-1.1-2.8s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5.2.6.7 1.9.8 2 .1.2.1.4 0 .6-.1.2-.2.3-.4.5-.2.2-.4.4-.5.6-.2.2-.3.4-.1.7.2.3.9 1.4 1.9 2.3 1.3 1.2 2.4 1.5 2.7 1.7.3.2.5.1.6-.1.2-.2.7-.8.9-1.1.2-.3.4-.2.6-.1.2.1 1.5.7 1.8.8.3.1.5.2.5.3.1.2.1.7-.1 1.3z"/></svg></a>
      </div>
    </div>

    <div class="article-body">
      @if(!empty($post?->details?->post_content))
        {!! clean_wp_content($post->details->post_content) !!}
      @elseif(!empty($post->overview))
        <p>{{ $post->overview }}</p>
      @endif
    </div>
  </article>

  @if (isset($related) && $related->count() > 0)
  <section class="related-posts">
    <h2>Related Articles</h2>
    <div class="blog-grid blog-grid--3col">
      @foreach ($related as $rel)
        <article class="blog-card">
          <a class="thumb" href="{{ site_url($rel->post_url) }}"><img src="{{ !empty($rel->feature_image) ? asset($rel->feature_image) : asset('assets/images/treatment-preview.webp') }}" alt="{{ $rel->post_title }}"></a>
          <div class="blog-card-body">
            <span class="meta">{{ $rel->categoryRelation->category_title ?? 'Dental Care' }}</span>
            <h3><a href="{{ site_url($rel->post_url) }}">{{ $rel->post_title }}</a></h3>
            <a class="read-more" href="{{ site_url($rel->post_url) }}">Read Article <svg viewBox="0 0 20 20" fill="none"><path d="M7 13L13 7M8 7h5v5" stroke="currentColor" stroke-width="1.5"/></svg></a>
          </div>
        </article>
      @endforeach
    </div>
  </section>
  @endif

@endsection
