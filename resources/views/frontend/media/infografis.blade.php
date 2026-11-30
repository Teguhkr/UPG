@php
  $pageConfigs = ['myLayout' => 'front'];
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Infografis Gratifikasi')

@section('content')
  <!-- Coastal Page Hero -->
  <section class="upg-page-hero position-relative">
    <div class="container position-relative" style="z-index: 2;">
      <nav aria-label="breadcrumb" class="mb-3" data-motion="hero-item">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
          <li class="breadcrumb-item">Publikasi</li>
          <li class="breadcrumb-item active" aria-current="page">Infografis</li>
        </ol>
      </nav>

      <div class="row align-items-end justify-content-between g-4">
        <div class="col-lg-7">
          <span class="upg-eyebrow" data-motion="hero-item">Galeri Edukasi Visual</span>
          <h1 class="upg-heading-ink fw-extrabold mb-2"
            style="font-size: clamp(1.7rem, 2.9vw, 2.3rem); letter-spacing: -0.02em;" data-motion="hero-item">
            Infografis <span class="text-primary">Pengendalian Gratifikasi</span>
          </h1>
          <p class="text-body-secondary mb-0" data-motion="hero-item">Kumpulan poster dan infografis edukasi pengendalian
            gratifikasi di lingkungan Kementerian Kelautan dan Perikanan.</p>
        </div>
        <div class="col-lg-5 text-lg-end" data-motion="hero-item">
          <div class="d-inline-flex flex-wrap gap-2">
            <a href="{{ route('publikasi.videos') }}" class="btn upg-btn-teal-outline rounded-pill px-4">Semua Video</a>
            <a href="{{ route('downloads.index') }}" class="btn btn-primary rounded-pill px-4">
              Pusat Unduhan <i class="icon-base ti tabler-arrow-right ms-1"></i>
            </a>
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
      <div class="row g-5" data-motion-stagger>
        @forelse($items as $item)
          <div class="col-6 col-md-4 col-lg-3" data-motion-item>
            <div class="card upg-news-card h-100 shadow-sm overflow-hidden">
              <a href="javascript:void(0);" class="d-block" data-bs-toggle="modal" data-bs-target="#infografisModal"
                data-title="{{ $item->title }}" data-img="{{ $item->file_url }}">
                <img src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}" class="card-img-top object-fit-cover"
                  loading="lazy" decoding="async" style="height: 250px;" />
              </a>
              <div class="card-body p-4 d-flex flex-column justify-content-between">
                <h6 class="card-title upg-heading-ink fw-bold mb-3">{{ $item->title }}</h6>
                <div class="d-flex gap-2">
                  <button type="button" class="btn btn-sm upg-btn-teal-outline rounded-pill flex-grow-1"
                    data-bs-toggle="modal" data-bs-target="#infografisModal" data-title="{{ $item->title }}"
                    data-img="{{ $item->file_url }}">
                    <i class="icon-base ti tabler-zoom-in me-1"></i>Pratinjau
                  </button>
                  <a href="{{ $item->file_url }}" download class="btn btn-sm btn-primary rounded-pill px-3"
                    title="Unduh Gambar">
                    <i class="icon-base ti tabler-download"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        @empty
          <div class="col-12">
            <div class="card upg-gol-card border-0">
              <div class="card-body text-center py-8 text-body-secondary">Belum ada infografis.</div>
            </div>
          </div>
        @endforelse
      </div>
    </div>
  </section>

  <!-- Lightbox Modal -->
  <div class="modal fade" id="infografisModal" tabindex="-1" aria-hidden="true" data-lenis-prevent>
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content rounded-4 overflow-hidden">
        <div class="modal-header border-bottom">
          <h5 class="modal-title upg-heading-ink fw-bold" id="infografisModalTitle">Infografis</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body text-center p-4">
          <img id="infografisModalImg" src="" alt="" class="img-fluid rounded-3" />
        </div>
        <div class="modal-footer border-top justify-content-between">
          <small class="text-body-secondary">Klik tombol di kanan untuk menyimpan poster ukuran penuh.</small>
          <a id="infografisModalDownload" href="#" download class="btn btn-primary btn-sm rounded-pill px-4">
            <i class="icon-base ti tabler-download me-1"></i>Unduh Poster
          </a>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('page-script')
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const modal = document.getElementById('infografisModal');
      if (modal) {
        modal.addEventListener('show.bs.modal', function(event) {
          const trigger = event.relatedTarget;
          const imgUrl = trigger.getAttribute('data-img');
          const title = trigger.getAttribute('data-title');
          document.getElementById('infografisModalTitle').textContent = title;
          const imgEl = document.getElementById('infografisModalImg');
          imgEl.src = imgUrl;
          imgEl.alt = title;
          const dlEl = document.getElementById('infografisModalDownload');
          if (dlEl) dlEl.href = imgUrl;
        });
      }
    });
  </script>
@endsection
