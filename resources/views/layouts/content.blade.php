@extends('layouts.app')

@section('content')

@php
    $resolvedTemplate = $post?->template()->first();
    $viewName = null;

    if ($resolvedTemplate && view()->exists('frontend.' . $resolvedTemplate->template_url)) {
        $viewName = 'frontend.' . $resolvedTemplate->template_url;
    } elseif ($post && view()->exists('frontend.' . $post->post_url)) {
        $viewName = 'frontend.' . $post->post_url;
    }
@endphp

@if ($viewName)
    @include($viewName, ['post' => $post])
@else
    <div>
        @if(!empty($post?->details?->post_content))
            <section class="page-hero page-hero--short">
                <div class="page-hero-inner">
                    <h1 class="page-hero-title">{{ $post->post_title }}</h1>
                    <nav class="breadcrumb" aria-label="Breadcrumb">
                        <a href="{{ site_url('/') }}">Home</a>
                        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
                        <span class="current">{{ $post->post_title }}</span>
                    </nav>
                </div>
            </section>
            <div class="article-body article-body--wide">
                {!! clean_wp_content($post->details->post_content) !!}
            </div>
        @else
            <section class="page-hero page-hero--coming-soon">
                <div class="page-hero-inner">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="Studio Dentale" class="coming-soon-logo">
                    <h1 class="page-hero-title">We are Coming Soon</h1>
                    <p class="page-hero-subtitle coming-soon-subtitle">This page is still being prepared.</p>
                    <a href="{{ site_url('/') }}" class="btn btn-primary coming-soon-cta">Go To Home</a>
                </div>
            </section>
        @endif
    </div>
@endif
@endsection
