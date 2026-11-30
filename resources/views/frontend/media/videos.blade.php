@php
  $pageConfigs = ['myLayout' => 'front'];
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Video Gratifikasi')

@section('content')
  <!-- Coastal Page Hero -->
  <section class="upg-page-hero position-relative">
    <div class="container position-relative" style="z-index: 2;">
      <nav aria-label="breadcrumb" class="mb-3" data-motion="hero-item">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
          <li class="breadcrumb-item">Publikasi</li>
          <li class="breadcrumb-item active" aria-current="page">Video Gratifikasi</li>
        </ol>
      </nav>

      <div class="row align-items-end justify-content-between g-4">
        <div class="col-lg-7">
          <span class="upg-eyebrow" data-motion="hero-item">Galeri Audio-Visual</span>
          <h1 class="upg-heading-ink fw-extrabold mb-2"
            style="font-size: clamp(1.7rem, 2.9vw, 2.3rem); letter-spacing: -0.02em;" data-motion="hero-item">
            Video Edukasi &amp; <span class="text-primary">Sosialisasi Gratifikasi</span>
          </h1>
          <p class="text-body-secondary mb-0" data-motion="hero-item">Materi video layanan masyarakat, e-learning, dan
            pemahaman pengendalian gratifikasi dari KKP dan KPK RI.</p>
        </div>
        <div class="col-lg-5 text-lg-end" data-motion="hero-item">
          <a href="{{ route('publikasi.infografis') }}" class="btn upg-btn-teal-outline rounded-pill px-4">
            <i class="icon-base ti tabler-photo me-1"></i>Lihat Semua Infografis
          </a>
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
      <div class="row g-6" data-motion-stagger>
        @forelse($items as $video)
          <div class="col-md-6" data-motion-item>
            <div class="card upg-news-card h-100 shadow-sm">
              <div class="card-body p-5 d-flex flex-column">
                @if ($video->file_url)
                  <video class="w-100 rounded-3 mb-4" controls preload="{{ $video->poster_url ? 'none' : 'metadata' }}"
                    poster="{{ $video->poster_url }}" style="max-height: 320px; background: #092438;">
                    <source src="{{ $video->file_url }}" type="video/mp4" />
                    Browser Anda tidak mendukung pemutar video HTML5.
                  </video>
                @elseif($video->embed_url)
                  <div class="ratio ratio-16x9 mb-4">
                    <iframe src="{{ $video->embed_url }}" allowfullscreen loading="lazy" class="rounded-3"></iframe>
                  </div>
                @endif
                <div class="d-flex justify-content-between align-items-start gap-3 mt-auto">
                  <div>
                    <h5 class="card-title upg-heading-ink fw-bold mb-2">{{ $video->title }}</h5>
                    <p class="card-text text-body-secondary small mb-0">{{ $video->description }}</p>
                  </div>
                  @if ($video->file_url)
                    <a href="{{ $video->file_url }}" download
                      class="btn btn-sm upg-btn-teal-outline rounded-pill px-3 flex-shrink-0" title="Unduh Video">
                      <i class="icon-base ti tabler-download me-1"></i>Unduh
                    </a>
                  @endif
                </div>
              </div>
            </div>
          </div>
        @empty
          <div class="col-12">
            <div class="card upg-gol-card border-0">
              <div class="card-body text-center py-8 text-body-secondary">Belum ada video tersedia.</div>
            </div>
          </div>
        @endforelse
      </div>
    </div>
  </section>
@endsection
