@php
  $pageConfigs = ['myLayout' => 'front'];
  $golUrl = $siteSettings['gol_url'] ?? 'https://gol.kpk.go.id';
  $wordCount = str_word_count(strip_tags($article->content ?? ''));
  $readMinutes = max(1, (int) ceil($wordCount / 200));
@endphp

@extends('layouts/layoutMaster')

@section('title', $article->title)

@section('content')
  <!-- Coastal Page Hero -->
  <section class="upg-page-hero position-relative">
    <div class="container position-relative" style="z-index: 2;">
      <nav aria-label="breadcrumb" class="mb-3" data-motion="hero-item">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
          @if ($article->category)
            <li class="breadcrumb-item">{{ $article->category->name }}</li>
          @endif
          <li class="breadcrumb-item active" aria-current="page">{{ \Illuminate\Support\Str::limit($article->title, 50) }}
          </li>
        </ol>
      </nav>

      @if ($article->category)
        <span class="upg-eyebrow" data-motion="hero-item">{{ $article->category->name }}</span>
      @endif
      <h1 class="upg-heading-ink fw-extrabold mb-3"
        style="font-size: clamp(1.65rem, 2.8vw, 2.25rem); max-width: 860px; letter-spacing: -0.02em; line-height: 1.24;"
        data-motion="hero-item">
        {{ $article->title }}
      </h1>

      <div class="d-flex flex-wrap align-items-center justify-content-between gap-3" data-motion="hero-item">
        <div class="d-flex flex-wrap align-items-center gap-4 text-body-secondary small">
          <span class="d-inline-flex align-items-center gap-1">
            <i class="icon-base ti tabler-calendar icon-xs"></i>
            {{ optional($article->published_at)->translatedFormat('d F Y') }}
          </span>
          <span class="d-inline-flex align-items-center gap-1">
            <i class="icon-base ti tabler-eye icon-xs"></i>
            {{ number_format($article->hits) }} kali dibaca
          </span>
          <span class="d-inline-flex align-items-center gap-1">
            <i class="icon-base ti tabler-clock icon-xs"></i>
            {{ $readMinutes }} menit baca
          </span>
        </div>
        <button type="button" class="upg-copy-btn" data-copy-url="{{ url()->current() }}">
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
      <div class="row g-6 align-items-start">
        <!-- Article Body -->
        <div class="col-lg-8">
          <article class="card upg-gol-card border-0" data-motion="hero-card">
            <div class="card-body p-5 p-md-7">
              @if ($article->image_url)
                <div class="mb-5">
                  <img src="{{ $article->image_url }}" alt="{{ $article->title }}"
                    class="img-fluid rounded-4 shadow-sm w-100 object-fit-cover" style="max-height: 460px;" />
                </div>
              @endif

              <div class="upg-prose">
                {!! $article->content !!}
              </div>

              @if ($previous || $next)
                <nav aria-label="Navigasi artikel" class="row g-3 mt-6 pt-5 border-top">
                  <div class="col-md-6">
                    @if ($previous)
                      <a href="{{ route('articles.show', $previous->slug) }}" class="upg-prev-next-card h-100">
                        <span class="d-inline-flex align-items-center gap-1 small fw-bold text-primary mb-1">
                          <i class="icon-base ti tabler-arrow-left icon-xs"></i>Sebelumnya
                        </span>
                        <div class="fw-semibold upg-heading-ink small">
                          {{ \Illuminate\Support\Str::limit($previous->title, 58) }}</div>
                      </a>
                    @endif
                  </div>
                  <div class="col-md-6">
                    @if ($next)
                      <a href="{{ route('articles.show', $next->slug) }}" class="upg-prev-next-card text-md-end h-100">
                        <span class="d-inline-flex align-items-center gap-1 small fw-bold text-primary mb-1">
                          Berikutnya<i class="icon-base ti tabler-arrow-right icon-xs"></i>
                        </span>
                        <div class="fw-semibold upg-heading-ink small">
                          {{ \Illuminate\Support\Str::limit($next->title, 58) }}</div>
                      </a>
                    @endif
                  </div>
                </nav>
              @endif
            </div>
          </article>
        </div>

        <!-- Sticky Sidebar -->
        <aside class="col-lg-4">
          <div class="upg-sticky-sidebar d-flex flex-column gap-5">
            <!-- Consistent Red GOL KPK Action Card -->
            <div class="card upg-gol-card border-0" data-motion="hero-card">
              <div class="card-body text-center p-5">
                <span class="upg-eyebrow mb-2">Kanal Pelaporan Resmi</span>
                <img src="{{ asset('storage/upg-media/tombol/gol-logo.png') }}" alt="GOL KPK" class="img-fluid mb-3"
                  style="max-height: 76px;" />
                <h5 class="upg-heading-ink fw-bold mb-2">Lapor Gratifikasi Online</h5>
                <p class="small text-body-secondary mb-4">Laporkan penerimaan atau penolakan gratifikasi melalui aplikasi
                  resmi GOL KPK RI.</p>
                <a href="{{ $golUrl }}" target="_blank" rel="noopener noreferrer"
                  class="btn upg-btn-gol rounded-pill w-100">
                  Buka Aplikasi GOL KPK <i class="icon-base ti tabler-external-link ms-1"></i>
                </a>
              </div>
            </div>

            <!-- Mascot Consultation Callout -->
            <div class="upg-mascot-callout p-4 d-flex align-items-center gap-3" data-motion="reveal">
              <img src="{{ asset('assets/img/illustrations/upg-konsultan-mascot.webp') }}" alt="Konsultan UPG KKP"
                style="width: 74px; height: auto;" class="flex-shrink-0" loading="lazy" decoding="async" />
              <div>
                <div class="fw-bold upg-heading-ink small mb-1">Masih ragu soal gratifikasi?</div>
                <p class="text-body-secondary small mb-2 lh-sm">Sampaikan pertanyaan rahasia ke tim UPG KKP.</p>
                <a href="{{ route('contact.index') }}"
                  class="small fw-bold text-primary text-decoration-none d-inline-flex align-items-center gap-1">
                  Konsultasi Sekarang <i class="icon-base ti tabler-arrow-right icon-xs"></i>
                </a>
              </div>
            </div>

            @if ($related->isNotEmpty())
              <div class="card upg-gol-card border-0" data-motion="reveal">
                <div class="card-body p-5">
                  <span class="upg-eyebrow mb-3">Artikel Terkait</span>
                  <div class="d-flex flex-column gap-3">
                    @foreach ($related as $item)
                      <a href="{{ route('articles.show', $item->slug) }}"
                        class="text-decoration-none {{ !$loop->last ? 'pb-3 border-bottom' : '' }}">
                        <div class="fw-semibold upg-heading-ink small mb-1">{{ $item->title }}</div>
                        <small class="text-body-secondary d-inline-flex align-items-center gap-1">
                          <i class="icon-base ti tabler-calendar icon-xs"></i>
                          {{ optional($item->published_at)->translatedFormat('d M Y') }}
                        </small>
                      </a>
                    @endforeach
                  </div>
                </div>
              </div>
            @endif
          </div>
        </aside>
      </div>
    </div>
  </section>
@endsection
