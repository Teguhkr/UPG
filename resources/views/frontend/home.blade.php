@php
  $pageConfigs = ['myLayout' => 'front'];
  $golUrl = $siteSettings['gol_url'] ?? 'https://gol.kpk.go.id';
  use Illuminate\Support\Facades\Route;
  $currentRouteName = Route::currentRouteName() ?? '';
  $pillarIcons = ['tabler-scale', 'tabler-file-check', 'tabler-gavel', 'tabler-alert-triangle'];
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Beranda')

@section('page-style')
  @vite(['resources/assets/vendor/scss/pages/front-page-landing.scss'])
@endsection

@section('content')
<div>
  <!-- Hero Section -->
  <section id="landingHero" class="section-py landing-hero position-relative">
    <div class="container position-relative" style="z-index: 2;">
      <div class="row align-items-center gy-6 py-4">
        <div class="col-lg-7 text-center text-lg-start">
          @php
            $heroTitle = $siteSettings['hero_title'] ?? 'Wujudkan Integritas Kementerian Kelautan dan Perikanan Bebas Gratifikasi';
            $heroTitleHighlight = 'Kelautan dan Perikanan';
          @endphp
          <span class="upg-eyebrow hero-tagline" data-motion="hero-item">
            {{ $siteSettings['site_tagline'] ?? 'Unit Pengendalian Gratifikasi · KKP RI' }}
          </span>
          <h1 class="hero-title display-6 fw-extrabold mb-4" data-motion="hero-item">
            @if(str_contains($heroTitle, $heroTitleHighlight))
              @php
                $heroTitleParts = explode($heroTitleHighlight, $heroTitle, 2);
              @endphp
              {{ $heroTitleParts[0] }}<span class="hero-title-highlight">{{ $heroTitleHighlight }}</span>{{ $heroTitleParts[1] ?? '' }}
            @else
              {{ $heroTitle }}
            @endif
          </h1>
          <p class="hero-sub-title h6 fw-normal text-body mb-6" style="line-height: 1.68;" data-motion="hero-item">
            {{ $siteSettings['hero_subtitle'] ?? 'Portal resmi Unit Pengendalian Gratifikasi (UPG) KKP sebagai pusat informasi, edukasi, konsultasi, dan pelaporan gratifikasi terintegrasi dengan GOL KPK RI.' }}
          </p>
          <div class="d-flex flex-wrap justify-content-center justify-content-lg-start align-items-center gap-3" data-motion="hero-item">
            <a href="{{ route('contact.index') }}"
              class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm">
              <i class="icon-base ti tabler-send me-2"></i>Konsultasi Gratifikasi
            </a>
            <a href="{{ route('publikasi.mengenal') }}" class="btn upg-btn-teal-outline btn-lg rounded-pill px-5">
              <i class="icon-base ti tabler-book me-2"></i>Mengenal Gratifikasi
            </a>
            <a href="{{ route('downloads.index') }}" class="btn upg-btn-ghost btn-lg rounded-pill px-4">
              <i class="icon-base ti tabler-download me-2"></i>Pusat Unduhan
            </a>
          </div>
        </div>
        <div class="col-lg-5 text-center">
          <div class="card upg-gol-card" data-motion="hero-card">
            <div class="card-body p-6 text-center">
              <span class="upg-eyebrow mb-3">Layanan Pelaporan Resmi</span>
              <a href="{{ $golUrl }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none d-block">
                <span class="upg-gol-logo-badge d-inline-block mb-3">
                  <img src="{{ asset('storage/upg-media/tombol/gol-logo.png') }}" alt="GOL KPK"
                    class="img-fluid d-block" style="max-height: 92px;" />
                </span>
                <h4 class="upg-gol-card-title fw-bold mb-2">Lapor Gratifikasi Online</h4>
                <p class="text-body-secondary small mb-4">Klik di sini untuk melaporkan penerimaan atau penolakan gratifikasi melalui aplikasi resmi GOL KPK RI.</p>
                <span class="btn upg-btn-gol btn-lg w-100">
                  Buka Aplikasi GOL KPK <i class="icon-base ti tabler-external-link ms-1"></i>
                </span>
              </a>
              <div class="upg-gol-stats mt-5">
                <div class="row g-2 text-center">
                  <div class="col-4">
                    <div class="fw-bold h5 mb-0 upg-gol-stats-value" data-motion-count="{{ (int) $stats['articles'] }}">{{ number_format($stats['articles']) }}</div>
                    <small class="text-body-secondary">Artikel</small>
                  </div>
                  <div class="col-4 upg-gol-stats-divider">
                    <div class="fw-bold h5 mb-0 upg-gol-stats-value" data-motion-count="{{ (int) $stats['downloads'] }}">{{ number_format($stats['downloads']) }}</div>
                    <small class="text-body-secondary">Dokumen</small>
                  </div>
                  <div class="col-4">
                    <div class="fw-bold h5 mb-0 upg-gol-stats-value" data-motion-count="{{ (int) $stats['total_download_hits'] }}">{{ number_format($stats['total_download_hits']) }}</div>
                    <small class="text-body-secondary">Unduhan</small>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Organic 3-Layer Ocean Wave Divider -->
    <div class="upg-hero-wave" aria-hidden="true">
      <svg viewBox="0 0 1440 74" preserveAspectRatio="none">
        <path d="M0,16 C240,68 620,4 1020,42 C1220,60 1360,38 1440,20 L1440,74 L0,74 Z" fill="#0b7a94" opacity="0.14" />
        <path d="M0,34 C360,6 760,66 1160,26 C1300,12 1390,26 1440,36 L1440,74 L0,74 Z" fill="#0272bd" opacity="0.10" />
        <path d="M0,48 C340,22 760,68 1180,34 C1310,24 1390,32 1440,40 L1440,74 L0,74 Z" fill="var(--upg-wave-fill)" />
      </svg>
    </div>
  </section>

  <!-- Mengenal Gratifikasi Quick Pillars -->
  <section class="section-py bg-body">
    <div class="container">
      <div class="text-center mb-8" data-motion="reveal">
        <span class="upg-eyebrow">Edukasi Integritas</span>
        <h3 class="upg-heading-ink fw-bold mb-2">Mengenal Pengendalian Gratifikasi</h3>
        <p class="text-body-secondary mb-0 mx-auto" style="max-width: 620px;">Pahami dasar hukum, mekanisme pelaporan, serta daftar gratifikasi yang wajib dan tidak wajib dilaporkan.</p>
      </div>
      <div class="row g-5" data-motion-stagger>
        @foreach($mengenalArticles as $item)
          @php
            $iconClass = $pillarIcons[$loop->index % count($pillarIcons)];
            $isAlertPillar = $loop->index === 3;
          @endphp
          <div class="col-md-6 col-lg-3" data-motion-item>
            <div class="card upg-pillar-card h-100 shadow-none">
              <div class="card-body p-5 d-flex flex-column">
                <div class="upg-pillar-icon {{ $isAlertPillar ? 'upg-pillar-icon--alert' : '' }} mb-4">
                  <i class="icon-base ti {{ $iconClass }} icon-md"></i>
                </div>
                <h5 class="card-title upg-heading-ink fw-bold mb-2">{{ $item->title }}</h5>
                <p class="card-text text-body-secondary small grow">{{ \Illuminate\Support\Str::limit($item->excerpt, 110) }}</p>
                <a href="{{ route('articles.show', $item->slug) }}" class="fw-semibold text-primary text-decoration-none mt-3 align-self-start d-inline-flex align-items-center gap-1">
                  Baca selengkapnya <i class="icon-base ti tabler-arrow-right icon-xs"></i>
                </a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Informasi & Berita Terbaru -->
  <section class="section-py upg-section-seafoam">
    <div class="container">
      <div class="d-flex flex-wrap justify-content-between align-items-end mb-6 gap-3" data-motion="reveal">
        <div>
          <span class="upg-eyebrow">Publikasi Terkini</span>
          <h3 class="upg-heading-ink fw-bold mb-1">Informasi &amp; Berita Seputar PPG</h3>
          <p class="text-body-secondary mb-0">Berita kegiatan, surat edaran, dan sosialisasi pengendalian gratifikasi di KKP.</p>
        </div>
        <a href="{{ route('publikasi.informasi') }}" class="btn btn-primary rounded-pill px-4">
          Semua Informasi <i class="icon-base ti tabler-arrow-right ms-1"></i>
        </a>
      </div>

      <div class="row g-6" data-motion-stagger>
        @foreach($latestArticles as $article)
          <div class="col-md-6 col-lg-4" data-motion-item>
            <div class="card upg-news-card h-100 shadow-sm">
              @if($article->image_url)
                <img src="{{ $article->thumbnail_url }}" class="card-img-top object-fit-cover" alt="{{ $article->title }}" loading="lazy" decoding="async" style="height: 200px;" />
              @else
                <div class="bg-label-primary d-flex align-items-center justify-content-center" style="height: 200px;">
                  <i class="icon-base ti tabler-news icon-xl"></i>
                </div>
              @endif
              <div class="card-body d-flex flex-column">
                <div class="d-flex align-items-center gap-2 mb-2 text-body-secondary small">
                  <i class="icon-base ti tabler-calendar icon-xs"></i>
                  <span>{{ optional($article->published_at)->translatedFormat('d M Y') }}</span>
                  @if($article->is_featured)
                    <span class="upg-featured-tag ms-auto d-inline-flex align-items-center gap-1">
                      <i class="icon-base ti tabler-point-filled icon-xs" aria-hidden="true"></i>Utama
                    </span>
                  @endif
                </div>
                <h5 class="card-title mb-2">
                  <a href="{{ route('articles.show', $article->slug) }}" class="upg-heading-ink text-decoration-none">
                    {{ $article->title }}
                  </a>
                </h5>
                <p class="card-text text-body-secondary small grow">{{ \Illuminate\Support\Str::limit($article->excerpt, 130) }}</p>
                <a href="{{ route('articles.show', $article->slug) }}" class="fw-semibold text-primary mt-2 text-decoration-none d-inline-flex align-items-center gap-1">
                  Selengkapnya <i class="icon-base ti tabler-arrow-right icon-xs"></i>
                </a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Infografis & Video Highlight -->
  <section id="landingFAQ" class="section-py bg-body">
    <div class="container">
      <div class="d-flex flex-wrap justify-content-between align-items-end mb-6 gap-3" data-motion="reveal">
        <div>
          <span class="upg-eyebrow">Galeri Edukasi</span>
          <h3 class="upg-heading-ink fw-bold mb-1">Infografis &amp; Video Pengendalian Gratifikasi</h3>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('publikasi.infografis') }}" class="btn upg-btn-teal-outline rounded-pill px-4">Semua Infografis</a>
          <a href="{{ route('publikasi.videos') }}" class="btn btn-primary rounded-pill px-4">Semua Video</a>
        </div>
      </div>

      <div class="row g-5 mb-6" data-motion-stagger>
        @foreach($infografis as $info)
          <div class="col-6 col-md-4 col-lg-2" data-motion-item>
            <button type="button"
              class="card upg-news-card upg-info-thumb h-100 w-100 shadow-sm text-decoration-none overflow-hidden border-0 p-0 text-start"
              data-bs-toggle="modal" data-bs-target="#homeInfografisModal"
              data-title="{{ $info->title }}" data-img="{{ $info->file_url }}"
              aria-label="Pratinjau infografis: {{ $info->title }}">
              <div class="position-relative w-100 overflow-hidden">
                <img src="{{ $info->thumbnail_url }}" alt="{{ $info->title }}" class="card-img-top object-fit-cover" loading="lazy" decoding="async" style="height: 180px;" />
                <span class="upg-info-zoom-pill" aria-hidden="true">
                  <i class="icon-base ti tabler-zoom-in icon-xs"></i>
                </span>
              </div>
              <div class="card-body p-2 text-center w-100">
                <small class="text-heading fw-medium d-block text-truncate">{{ $info->title }}</small>
              </div>
            </button>
          </div>
        @endforeach
      </div>

      <div class="row g-6" data-motion-stagger>
        @foreach($videos as $video)
          <div class="col-md-4" data-motion-item>
            <div class="card upg-news-card h-100 shadow-sm">
              <div class="card-body">
                @if($video->file_url)
                  <video class="w-100 rounded mb-3" controls preload="{{ $video->poster_url ? 'none' : 'metadata' }}" poster="{{ $video->poster_url }}" style="max-height: 200px; background:#000;">
                    <source src="{{ $video->file_url }}" type="video/mp4" />
                  </video>
                @elseif($video->embed_url)
                  <div class="ratio ratio-16x9 mb-3">
                    <iframe src="{{ $video->embed_url }}" allowfullscreen class="rounded"></iframe>
                  </div>
                @endif
                <h6 class="upg-heading-ink fw-bold mb-1">{{ $video->title }}</h6>
                <p class="small text-body-secondary mb-0">{{ $video->description }}</p>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>
</div>

<!-- Homepage Infografis Lightbox Modal -->
<div class="modal fade" id="homeInfografisModal" tabindex="-1" aria-labelledby="homeInfografisModalTitle" aria-hidden="true" data-lenis-prevent>
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content rounded-4">
      <div class="modal-header border-bottom">
        <h5 class="modal-title upg-heading-ink fw-bold" id="homeInfografisModalTitle">Infografis UPG KKP</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body text-center p-4">
        <img id="homeInfografisModalImg" src="" alt="" class="img-fluid rounded-3" style="max-height: 70vh;" />
      </div>
      <div class="modal-footer border-top justify-content-between flex-wrap gap-2">
        <a href="{{ route('publikasi.infografis') }}" class="btn btn-sm upg-btn-teal-outline rounded-pill px-3">
          Lihat Semua Infografis
        </a>
        <a id="homeInfografisModalDownload" href="#" download class="btn btn-primary btn-sm rounded-pill px-4">
          <i class="icon-base ti tabler-download me-1"></i>Unduh Poster
        </a>
      </div>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const modal = document.getElementById('homeInfografisModal');
  if (!modal) return;
  modal.addEventListener('show.bs.modal', function (event) {
    const trigger = event.relatedTarget;
    if (!trigger) return;
    const imgUrl = trigger.getAttribute('data-img') || '';
    const title = trigger.getAttribute('data-title') || 'Infografis UPG KKP';
    document.getElementById('homeInfografisModalTitle').textContent = title;
    const imgEl = document.getElementById('homeInfografisModalImg');
    imgEl.src = imgUrl;
    imgEl.alt = title;
    const dlEl = document.getElementById('homeInfografisModalDownload');
    if (dlEl) dlEl.href = imgUrl;
  });
});
</script>
@endsection
