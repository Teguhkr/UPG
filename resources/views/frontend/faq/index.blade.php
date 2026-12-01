@php
  $pageConfigs = ['myLayout' => 'front'];
  $golUrl = $siteSettings['gol_url'] ?? 'https://gol.kpk.go.id';
@endphp

@extends('layouts/layoutMaster')

@section('title', $pageTitle)
@section('meta_description', \Illuminate\Support\Str::limit(trim($pageSubtitle), 160))

@section('content')
<!-- Coastal Page Hero -->
<section class="upg-page-hero position-relative">
  <div class="container position-relative" style="z-index: 2;">
    <nav aria-label="breadcrumb" class="mb-3" data-motion="hero-item">
      <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
        <li class="breadcrumb-item">FAQ's</li>
        <li class="breadcrumb-item active" aria-current="page">{{ $mode === 'contoh_kasus' ? 'Contoh Kasus' : "FAQ's" }}</li>
      </ol>
    </nav>

    <div class="row align-items-end justify-content-between g-4">
      <div class="col-lg-7">
        <span class="upg-eyebrow" data-motion="hero-item">Pusat Bantuan &amp; Edukasi</span>
        <h1 class="upg-heading-ink fw-extrabold mb-2" style="font-size: clamp(1.7rem, 2.9vw, 2.3rem); letter-spacing: -0.02em;" data-motion="hero-item">
          {{ $pageTitle }}
        </h1>
        <p class="text-body-secondary mb-0" data-motion="hero-item">{{ $pageSubtitle }}</p>
      </div>
      <div class="col-lg-5" data-motion="hero-item">
        <form method="GET" action="{{ url()->current() }}">
          <div class="upg-search-pill">
            <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Cari topik: parsel, seminar, batas waktu 30 hari..." />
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
  <div class="container" style="max-width: 980px;">
    <!-- Segmented Pill Switcher -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-6" data-motion="hero-item">
      <div class="upg-segmented" role="tablist" aria-label="Mode bantuan">
        <a href="{{ route('faq.index') }}" class="upg-segmented-btn {{ $mode === 'faq' ? 'is-active' : '' }}">
          <i class="icon-base ti tabler-help-circle icon-sm"></i> FAQ's
        </a>
        <a href="{{ route('faq.cases') }}" class="upg-segmented-btn {{ $mode === 'contoh_kasus' ? 'is-active' : '' }}">
          <i class="icon-base ti tabler-scale icon-sm"></i> Contoh Kasus
        </a>
      </div>
      <small class="text-body-secondary">
        Menampilkan <strong class="text-primary">{{ $items->count() }}</strong> {{ $mode === 'contoh_kasus' ? 'contoh kasus' : 'pertanyaan' }}
      </small>
    </div>

    @if($items->isEmpty())
      <div class="card upg-gol-card border-0">
        <div class="card-body text-center py-8">
          <i class="icon-base ti tabler-help-off icon-xl text-body-secondary mb-3 d-block mx-auto opacity-50"></i>
          <h5 class="upg-heading-ink fw-bold mb-1">Belum ada data yang sesuai</h5>
          <p class="text-body-secondary mb-0">Coba ubah kata kunci pencarian Anda atau sampaikan langsung melalui formulir konsultasi di bawah.</p>
        </div>
      </div>
    @else
      <div class="accordion upg-faq-accordion" id="faqPageAccordion" data-motion-stagger>
        @foreach($items as $idx => $item)
          <div class="accordion-item" data-motion-item>
            <h2 class="accordion-header" id="qHeading{{ $item->id }}">
              <button class="accordion-button {{ $idx > 0 ? 'collapsed' : '' }}" type="button"
                data-bs-toggle="collapse" data-bs-target="#qCollapse{{ $item->id }}"
                aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}" aria-controls="qCollapse{{ $item->id }}">
                <span class="upg-faq-num me-3">{{ $idx + 1 }}</span>
                <span>{{ $item->question }}</span>
              </button>
            </h2>
            <div id="qCollapse{{ $item->id }}" class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}"
              aria-labelledby="qHeading{{ $item->id }}" data-bs-parent="#faqPageAccordion">
              <div class="accordion-body upg-prose">
                {!! $item->answer !!}
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif

    <!-- Mascot Consultation Bridge CTA Banner -->
    <div class="upg-mascot-callout p-5 mt-8 d-flex flex-column flex-md-row align-items-center justify-content-between gap-4" data-motion="reveal">
      <div class="d-flex flex-column flex-sm-row align-items-center text-center text-sm-start gap-4">
        <img src="{{ asset('assets/img/illustrations/upg-konsultan-mascot.webp') }}" alt="Karakter Konsultan UPG KKP" style="width: 96px; height: auto;" class="flex-shrink-0" loading="lazy" decoding="async" />
        <div>
          <span class="upg-eyebrow mb-1">Butuh Arahan Khusus?</span>
          <h4 class="upg-heading-ink fw-bold mb-1">Pertanyaan Anda belum terjawab di sini?</h4>
          <p class="text-body-secondary small mb-0">Sampaikan kasus spesifik Anda secara rahasia dan resmi kepada tim konsultan UPG KKP.</p>
        </div>
      </div>
      <div class="d-flex flex-wrap justify-content-center gap-2 flex-shrink-0">
        <a href="{{ route('contact.index') }}" class="btn btn-primary rounded-pill px-4">
          <i class="icon-base ti tabler-send me-1"></i>Konsultasi UPG
        </a>
        <a href="{{ $golUrl }}" target="_blank" rel="noopener noreferrer" class="btn upg-btn-gol rounded-pill px-4">
          <i class="icon-base ti tabler-shield-check me-1"></i>Lapor GOL
        </a>
      </div>
    </div>
  </div>
</section>
@endsection
