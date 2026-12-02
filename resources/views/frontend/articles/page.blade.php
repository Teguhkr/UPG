@php
  $pageConfigs = ['myLayout' => 'front'];
@endphp

@extends('layouts/layoutMaster')

@section('title', $pageTitle)
@section('meta_description', \Illuminate\Support\Str::limit(trim(strip_tags($article->excerpt ?: $article->content)), 160))
@if($article->image_url)
  @section('og_image', $article->image_url)
@endif

@section('content')
<!-- Coastal Page Hero -->
<section class="upg-page-hero position-relative">
  <div class="container position-relative" style="z-index: 2;">
    <nav aria-label="breadcrumb" class="mb-3" data-motion="hero-item">
      <ol class="breadcrumb mb-0">
        @foreach($breadcrumbs as $bc)
          @if($bc['url'])
            <li class="breadcrumb-item"><a href="{{ $bc['url'] }}">{{ $bc['label'] }}</a></li>
          @else
            <li class="breadcrumb-item active" aria-current="page">{{ $bc['label'] }}</li>
          @endif
        @endforeach
      </ol>
    </nav>

    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3">
      <div>
        <span class="upg-eyebrow" data-motion="hero-item">Profil &amp; Informasi Resmi UPG KKP</span>
        <h1 class="upg-heading-ink fw-extrabold mb-0" style="font-size: clamp(1.7rem, 2.9vw, 2.3rem); letter-spacing: -0.02em;" data-motion="hero-item">
          {{ $article->title }}
        </h1>
      </div>
      <button type="button" class="upg-copy-btn" data-copy-url="{{ url()->current() }}" data-motion="hero-item">
        <i class="icon-base ti tabler-share icon-xs" aria-hidden="true"></i>
        <span data-copy-label>Salin Tautan</span>
      </button>
    </div>
  </div>

  <div class="upg-hero-wave" aria-hidden="true">
    <svg viewBox="0 0 1440 54" preserveAspectRatio="none">
      <path d="M0,18 C320,54 720,4 1100,30 C1260,42 1370,30 1440,18 L1440,54 L0,54 Z" fill="#0b7a94" opacity="0.12" />
      <path d="M0,34 C360,10 780,52 1180,24 C1310,15 1390,22 1440,28 L1440,54 L0,54 Z" fill="var(--upg-wave-fill)" />
    </svg>
  </div>
</section>

<section class="section-py bg-body pt-6">
  <div class="container">
    <div class="card upg-gol-card border-0" data-motion="hero-card">
      <div class="card-body p-5 p-md-7">
        @if($article->image_url)
          <div class="mb-5">
            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="img-fluid rounded-4 shadow-sm w-100 object-fit-cover" style="max-height: 460px;" />
          </div>
        @endif
        <div class="upg-prose">
          {!! $article->content !!}
        </div>
      </div>
    </div>

    @if(isset($gallery) && $gallery->isNotEmpty())
      <div class="mt-8">
        <div class="mb-5" data-motion="reveal">
          <span class="upg-eyebrow">Galeri Integritas</span>
          <h4 class="upg-heading-ink fw-bold mb-0">Dokumentasi Kegiatan Penanaman Nilai Integritas</h4>
        </div>
        <div class="row g-4" data-motion-stagger>
          @foreach($gallery as $photo)
            <div class="col-6 col-md-3" data-motion-item>
              <div class="card upg-news-card h-100 shadow-sm overflow-hidden">
                <img src="{{ $photo->thumbnail_url ?? $photo->file_url }}" alt="{{ $photo->title }}" class="img-fluid object-fit-cover w-100" loading="lazy" decoding="async" style="height: 175px;" />
              </div>
            </div>
          @endforeach
        </div>
      </div>
    @endif
  </div>
</section>
@endsection
