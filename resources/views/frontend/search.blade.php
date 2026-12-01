@php
  $pageConfigs = ['myLayout' => 'front'];
  $popularKeywords = ['Parsel Hari Raya', 'Negative List', 'Gratifikasi', 'Formulir', 'KPK'];
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Pencarian')
@section('meta_robots', 'noindex, follow')
@section('meta_description', 'Pencarian terpadu artikel, peraturan, formulir unduhan, dan FAQ pengendalian gratifikasi di Portal UPG KKP.')

@section('content')
<!-- Coastal Page Hero -->
<section class="upg-page-hero position-relative">
  <div class="container position-relative" style="z-index: 2;">
    <nav aria-label="breadcrumb" class="mb-3" data-motion="hero-item">
      <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
        <li class="breadcrumb-item active" aria-current="page">Pencarian</li>
      </ol>
    </nav>

    <div style="max-width: 760px;">
      <span class="upg-eyebrow" data-motion="hero-item">Pencarian Terpadu Portal UPG KKP</span>
      <h1 class="upg-heading-ink fw-extrabold mb-4" style="font-size: clamp(1.7rem, 2.9vw, 2.3rem); letter-spacing: -0.02em;" data-motion="hero-item">
        Temukan Artikel, Dokumen, &amp; <span class="text-primary">FAQ Gratifikasi</span>
      </h1>

      <form action="{{ route('search') }}" method="GET" class="mb-3" data-motion="hero-item">
        <div class="upg-search-pill py-2">
          <input type="text" name="q" value="{{ $query }}" class="form-control" placeholder="Ketik kata kunci artikel, dokumen unduh, atau FAQ..." />
          @if(filled($query))
            <a href="{{ route('search') }}" class="upg-search-clear" title="Reset pencarian" aria-label="Hapus kata kunci pencarian">
              <i class="icon-base ti tabler-x icon-xs"></i>
            </a>
          @endif
          <button class="btn btn-primary rounded-pill px-4" type="submit">
            <i class="icon-base ti tabler-search me-1"></i>Cari
          </button>
        </div>
      </form>

      <div class="d-flex flex-wrap align-items-center gap-2 small" data-motion="hero-item">
        <span class="text-body-secondary">Kata kunci populer:</span>
        @foreach($popularKeywords as $kw)
          <a href="{{ route('search', ['q' => $kw]) }}" class="upg-topic-chip text-decoration-none {{ strcasecmp($query, $kw) === 0 ? 'is-active' : '' }}">
            {{ $kw }}
          </a>
        @endforeach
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
    @if($query === '')
      <div class="upg-mascot-callout p-5 text-center mx-auto" style="max-width: 640px;" data-motion="hero-card">
        <img src="{{ asset('assets/img/illustrations/upg-konsultan-mascot.webp') }}" alt="Konsultan UPG KKP" style="width: 110px; height: auto;" class="mb-3" loading="lazy" decoding="async" />
        <h5 class="upg-heading-ink fw-bold mb-2">Masukkan kata kunci pencarian di atas</h5>
        <p class="text-body-secondary small mb-0">Anda dapat mencari regulasi, berita kegiatan PPG, formulir pelaporan, atau memilih salah satu kata kunci populer di atas.</p>
      </div>
    @else
      <p class="text-body-secondary small mb-5" data-motion="hero-item">
        Menampilkan hasil untuk <strong class="upg-heading-ink">"{{ $query }}"</strong> —
        <strong class="text-primary">{{ $articles->count() + $downloads->count() + $faqs->count() }}</strong> item ditemukan.
      </p>

      <div class="row g-6" data-motion-stagger>
        <!-- Articles Result -->
        <div class="col-lg-6" data-motion-item>
          <div class="card upg-gol-card border-0 h-100">
            <div class="card-body p-5">
              <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom">
                <span class="upg-eyebrow mb-0">Artikel &amp; Informasi</span>
                <span class="upg-download-count">{{ $articles->count() }}</span>
              </div>
              <div class="d-flex flex-column gap-3">
                @forelse($articles as $a)
                  <a href="{{ route('articles.show', $a->slug) }}" class="upg-prev-next-card">
                    <div class="fw-bold upg-heading-ink small mb-1">{{ $a->title }}</div>
                    <small class="text-body-secondary">{{ $a->category->name ?? 'Publikasi' }}</small>
                  </a>
                @empty
                  <div class="text-body-secondary small py-3 text-center">Tidak ada artikel yang cocok.</div>
                @endforelse
              </div>
            </div>
          </div>
        </div>

        <!-- Downloads Result -->
        <div class="col-lg-6" data-motion-item>
          <div class="card upg-gol-card border-0 h-100">
            <div class="card-body p-5">
              <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom">
                <span class="upg-eyebrow mb-0">Dokumen Unduh</span>
                <span class="upg-download-count">{{ $downloads->count() }}</span>
              </div>
              <div class="d-flex flex-column gap-3">
                @forelse($downloads as $dl)
                  @php
                    $extUpper = strtoupper($dl->extension ?: 'FILE');
                    $extVariant = match (true) {
                      $extUpper === 'PDF' => 'pdf',
                      in_array($extUpper, ['DOC', 'DOCX'], true) => 'doc',
                      in_array($extUpper, ['XLS', 'XLSX', 'CSV'], true) => 'xls',
                      default => 'other',
                    };
                  @endphp
                  <a href="{{ route('downloads.file', $dl->slug) }}" class="upg-prev-next-card d-flex justify-content-between align-items-center gap-3">
                    <div>
                      <div class="fw-bold upg-heading-ink small mb-1">{{ $dl->title }}</div>
                      <small class="text-body-secondary">{{ $dl->category->name ?? 'Dokumen' }}</small>
                    </div>
                    <span class="upg-ext-badge upg-ext-badge--{{ $extVariant }}">{{ $extUpper }}</span>
                  </a>
                @empty
                  <div class="text-body-secondary small py-3 text-center">Tidak ada dokumen yang cocok.</div>
                @endforelse
              </div>
            </div>
          </div>
        </div>

        <!-- FAQ & Cases Result -->
        <div class="col-12" data-motion-item>
          <div class="card upg-gol-card border-0">
            <div class="card-body p-5">
              <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom">
                <span class="upg-eyebrow mb-0">FAQ &amp; Contoh Kasus</span>
                <span class="upg-download-count">{{ $faqs->count() }}</span>
              </div>
              <div class="d-flex flex-column gap-3">
                @forelse($faqs as $f)
                  <a href="{{ $f->category_type === 'contoh_kasus' ? route('faq.cases') : route('faq.index') }}" class="upg-prev-next-card d-flex align-items-center gap-3">
                    <span class="upg-ext-badge upg-ext-badge--{{ $f->category_type === 'contoh_kasus' ? 'xls' : 'doc' }}">
                      {{ $f->category_type === 'contoh_kasus' ? 'Kasus' : 'FAQ' }}
                    </span>
                    <span class="fw-semibold upg-heading-ink small">{{ $f->question }}</span>
                  </a>
                @empty
                  <div class="text-body-secondary small py-3 text-center">Tidak ada FAQ yang cocok.</div>
                @endforelse
              </div>
            </div>
          </div>
        </div>
      </div>
    @endif
  </div>
</section>
@endsection
