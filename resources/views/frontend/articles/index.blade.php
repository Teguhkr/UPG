@php
  $pageConfigs = ['myLayout' => 'front'];
@endphp

@extends('layouts/layoutMaster')

@section('title', $category->name)
@if($category->description)
  @section('meta_description', \Illuminate\Support\Str::limit(trim(strip_tags($category->description)), 160))
@endif

@section('content')
<!-- Coastal Page Hero -->
<section class="upg-page-hero position-relative">
  <div class="container position-relative" style="z-index: 2;">
    <nav aria-label="breadcrumb" class="mb-3" data-motion="hero-item">
      <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
        <li class="breadcrumb-item">Publikasi</li>
        <li class="breadcrumb-item active" aria-current="page">{{ $category->name }}</li>
      </ol>
    </nav>

    <div class="row align-items-end justify-content-between g-4">
      <div class="col-lg-7">
        <span class="upg-eyebrow" data-motion="hero-item">Publikasi &amp; Edukasi UPG KKP</span>
        <h1 class="upg-heading-ink fw-extrabold mb-2" style="font-size: clamp(1.7rem, 2.9vw, 2.3rem); letter-spacing: -0.02em;" data-motion="hero-item">
          {{ $category->name }}
        </h1>
        @if($category->description)
          <p class="text-body-secondary mb-0" data-motion="hero-item">{{ $category->description }}</p>
        @endif
      </div>
      <div class="col-lg-5" data-motion="hero-item">
        <form method="GET" action="{{ url()->current() }}">
          <div class="upg-search-pill">
            <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Cari judul atau ringkasan artikel..." />
            @if(filled($search))
              <a href="{{ url()->current() }}" class="upg-search-clear" title="Reset pencarian" aria-label="Hapus kata kunci pencarian">
                <i class="icon-base ti tabler-x icon-xs"></i>
              </a>
            @endif
            <button class="btn btn-primary rounded-pill px-4" type="submit">
              <i class="icon-base ti tabler-search me-1"></i>Cari
            </button>
          </div>
        </form>
      </div>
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
    @if($articles->isEmpty())
      <div class="card upg-gol-card border-0">
        <div class="card-body text-center py-8">
          <i class="icon-base ti tabler-news-off icon-xl text-body-secondary mb-3 d-block mx-auto opacity-50"></i>
          <h5 class="upg-heading-ink fw-bold mb-1">Belum ada artikel yang sesuai</h5>
          <p class="text-body-secondary mb-0">Coba ubah kata kunci pencarian Anda.</p>
        </div>
      </div>
    @else
      <div class="row g-6 mb-6" data-motion-stagger>
        @foreach($articles as $article)
          <div class="col-md-6 col-lg-4" data-motion-item>
            <div class="card upg-news-card h-100 shadow-sm">
              @if($article->image_url)
                <img src="{{ $article->thumbnail_url }}" class="card-img-top object-fit-cover" alt="{{ $article->title }}" loading="lazy" decoding="async" style="height: 200px;" />
              @else
                <div class="bg-label-primary d-flex align-items-center justify-content-center" style="height: 200px;">
                  <i class="icon-base ti tabler-article icon-xl"></i>
                </div>
              @endif
              <div class="card-body d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center small text-body-secondary mb-2">
                  <span><i class="icon-base ti tabler-calendar icon-xs me-1"></i>{{ optional($article->published_at)->translatedFormat('d M Y') }}</span>
                  <span><i class="icon-base ti tabler-eye icon-xs me-1"></i>{{ number_format($article->hits) }}</span>
                </div>
                <h5 class="card-title mb-2">
                  <a href="{{ route('articles.show', $article->slug) }}" class="upg-heading-ink fw-bold text-decoration-none">{{ $article->title }}</a>
                </h5>
                <p class="card-text text-body-secondary small flex-grow-1">{{ \Illuminate\Support\Str::limit($article->excerpt, 140) }}</p>
                <a href="{{ route('articles.show', $article->slug) }}" class="fw-semibold text-primary text-decoration-none mt-3 align-self-start d-inline-flex align-items-center gap-1">
                  Baca selengkapnya <i class="icon-base ti tabler-arrow-right icon-xs"></i>
                </a>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      @if($articles->hasPages())
        <div class="d-flex justify-content-center pt-2">
          {{ $articles->links() }}
        </div>
      @endif
    @endif
  </div>
</section>
@endsection
