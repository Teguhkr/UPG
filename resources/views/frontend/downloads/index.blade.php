@php
  $pageConfigs = ['myLayout' => 'front'];
  $totalCategoryDocs = $categories->sum('downloads_count');
@endphp

@extends('layouts/layoutMaster')

@section('title', $activeCategory ? $activeCategory->name : 'Pusat Unduhan')
@section('meta_description', 'Unduh formulir pelaporan gratifikasi, peraturan perundang-undangan, buku saku, materi sosialisasi, dan panduan GOL KPK resmi dari UPG KKP.')

@section('content')
<!-- Coastal Page Hero -->
<section class="upg-page-hero position-relative">
  <div class="container position-relative" style="z-index: 2;">
    <nav aria-label="breadcrumb" class="mb-3" data-motion="hero-item">
      <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
        <li class="breadcrumb-item active" aria-current="page">Unduh Dokumen</li>
      </ol>
    </nav>

    <div class="row align-items-end justify-content-between g-4">
      <div class="col-lg-7">
        <span class="upg-eyebrow" data-motion="hero-item">Arsip &amp; Regulasi Resmi</span>
        <h1 class="upg-heading-ink fw-extrabold mb-2" style="font-size: clamp(1.7rem, 2.9vw, 2.3rem); letter-spacing: -0.02em;" data-motion="hero-item">
          @if($activeCategory)
            {{ $activeCategory->name }}
          @else
            Pusat Dokumen &amp; Unduhan <span class="text-primary">UPG KKP</span>
          @endif
        </h1>
        <p class="text-body-secondary mb-0" data-motion="hero-item">Formulir pelaporan gratifikasi, peraturan perundang-undangan, buku saku, materi sosialisasi, dan panduan GOL.</p>
      </div>
      <div class="col-lg-5" data-motion="hero-item">
        <form method="GET" action="{{ url()->current() }}">
          <div class="upg-search-pill">
            <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Cari peraturan, formulir, atau buku saku..." />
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
        <div class="d-flex flex-wrap gap-4 small text-body-secondary mt-2 ps-3">
          <span><strong class="text-primary">{{ number_format($downloads->total()) }}</strong> Dokumen {{ $search ? 'ditemukan' : 'tersedia' }}</span>
          <span><strong class="text-primary">{{ $categories->count() }}</strong> Kategori Arsip</span>
        </div>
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
    <div class="row g-6 align-items-start">
      <!-- Seafoam Category Sidebar -->
      <div class="col-lg-3">
        <div class="upg-sidebar-seafoam upg-sticky-sidebar" data-motion="hero-card">
          <span class="upg-eyebrow px-2 mb-3">Kategori Dokumen</span>
          <div class="d-flex flex-column gap-2">
            <a href="{{ route('downloads.index') }}" class="upg-cat-item {{ !$activeCategory ? 'is-active' : '' }}">
              <span>Semua Kategori</span>
              <span class="upg-cat-count">{{ $totalCategoryDocs }}</span>
            </a>
            @foreach($categories as $cat)
              <a href="{{ route('downloads.category', $cat->slug) }}"
                class="upg-cat-item {{ $activeCategory && $activeCategory->id === $cat->id ? 'is-active' : '' }}">
                <span class="me-2">{{ $cat->name }}</span>
                <span class="upg-cat-count">{{ $cat->downloads_count }}</span>
              </a>
            @endforeach
          </div>
        </div>
      </div>

      <!-- Document Table Card -->
      <div class="col-lg-9">
        <div class="card upg-gol-card border-0 overflow-hidden" data-motion="hero-card">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 upg-download-table">
              <thead>
                <tr>
                  <th class="ps-5">Dokumen</th>
                  <th>Kategori</th>
                  <th>Ukuran</th>
                  <th class="text-center">Diunduh</th>
                  <th class="text-end pe-5">Aksi</th>
                </tr>
              </thead>
              <tbody>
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
                  <tr>
                    <td class="ps-5 py-4">
                      <div class="d-flex align-items-start gap-3">
                        <span class="upg-ext-badge upg-ext-badge--{{ $extVariant }} mt-1">{{ $extUpper }}</span>
                        <div>
                          <div class="fw-bold upg-heading-ink">{{ $dl->title }}</div>
                          @if($dl->description)
                            <small class="text-body-secondary d-block mt-1">{{ \Illuminate\Support\Str::limit($dl->description, 110) }}</small>
                          @endif
                        </div>
                      </div>
                    </td>
                    <td><small class="text-body-secondary">{{ $dl->category->name ?? '-' }}</small></td>
                    <td><small class="text-nowrap fw-medium">{{ $dl->file_size ?: '-' }}</small></td>
                    <td class="text-center"><span class="upg-download-count">{{ number_format($dl->download_count) }}</span></td>
                    <td class="text-end pe-5">
                      <a href="{{ route('downloads.file', $dl->slug) }}"
                        @if($dl->external_url && !$dl->file_path) target="_blank" rel="noopener noreferrer" @endif
                        class="btn btn-sm btn-primary rounded-pill px-3 text-nowrap">
                        <i class="icon-base ti {{ $dl->external_url && !$dl->file_path ? 'tabler-external-link' : 'tabler-download' }} me-1"></i>
                        {{ $dl->external_url && !$dl->file_path ? 'Buka' : 'Unduh' }}
                      </a>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="5" class="text-center py-8 text-body-secondary">
                      <i class="icon-base ti tabler-file-off icon-xl d-block mx-auto mb-2 opacity-50"></i>
                      Tidak ada dokumen ditemukan.
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
          @if($downloads->hasPages())
            <div class="card-footer bg-transparent border-top d-flex justify-content-center py-4">
              {{ $downloads->links() }}
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
