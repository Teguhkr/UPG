@php
  $pageConfigs = ['myLayout' => 'front'];
  $golUrl = $siteSettings['gol_url'] ?? 'https://gol.kpk.go.id';
  $contactEmail = $siteSettings['contact_email'] ?? 'upg@kkp.go.id';
  $contactPhone = $siteSettings['contact_phone'] ?? '(021) 3519070';
  $telHref = preg_replace('/[^0-9+]/', '', $contactPhone);
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Hubungi & Konsultasi UPG KKP')
@section('meta_description', 'Layanan konsultasi dan pertanyaan resmi seputar pengendalian gratifikasi di lingkungan Kementerian Kelautan dan Perikanan (UPG KKP).')

@section('content')
<!-- Coastal Page Hero Header -->
<section class="upg-page-hero position-relative">
  <div class="container position-relative" style="z-index: 2;">
    <nav aria-label="breadcrumb" class="mb-3" data-motion="hero-item">
      <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
        <li class="breadcrumb-item">Profil</li>
        <li class="breadcrumb-item active" aria-current="page">Hubungi UPG KKP</li>
      </ol>
    </nav>
    <div class="row align-items-end g-4">
      <div class="col-lg-8">
        <span class="upg-eyebrow" data-motion="hero-item">Layanan Konsultasi &amp; Integritas</span>
        <h1 class="upg-heading-ink fw-extrabold mb-2" style="font-size: clamp(1.75rem, 3vw, 2.35rem); letter-spacing: -0.02em;" data-motion="hero-item">
          Hubungi &amp; Konsultasi <span class="text-primary">UPG KKP</span>
        </h1>
        <p class="text-body-secondary mb-0" style="max-width: 640px;" data-motion="hero-item">
          Ragu apakah suatu pemberian termasuk gratifikasi? Sampaikan pertanyaan atau konsultasi Anda secara resmi dan rahasia kepada tim Unit Pengendalian Gratifikasi KKP.
        </p>
      </div>
    </div>
  </div>

  <div class="upg-hero-wave" aria-hidden="true">
    <svg viewBox="0 0 1440 58" preserveAspectRatio="none">
      <path d="M0,18 C320,56 720,4 1100,32 C1260,44 1370,32 1440,20 L1440,58 L0,58 Z" fill="#0b7a94" opacity="0.12" />
      <path d="M0,34 C360,10 780,54 1180,26 C1310,16 1390,24 1440,30 L1440,58 L0,58 Z" fill="var(--upg-wave-fill)" />
    </svg>
  </div>
</section>

<!-- Main Contact & Consultation Section -->
<section class="section-py bg-body pt-6">
  <div class="container">
    <div class="row g-6 align-items-stretch">
      <!-- Left Column: Interactive Mascot + Official Contact Details -->
      <div class="col-lg-5">
        <div class="card upg-contact-panel h-100 border-0" data-motion="hero-card">
          <div class="card-body p-5 p-xl-6 d-flex flex-column">
            <!-- Interactive Maritime Consultant Mascot Stage -->
            <div class="upg-mascot-stage mb-5" data-mascot-stage>
              <div class="upg-mascot-bubble" data-mascot-bubble role="status" aria-live="polite">
                <span class="upg-mascot-bubble-dot" aria-hidden="true"></span>
                <span data-mascot-text>
                  @if(session('success'))
                    Terima kasih! Konsultasi Anda berhasil terkirim dan akan segera ditelaah oleh tim UPG KKP.
                  @else
                    Halo! Ragu apakah suatu pemberian termasuk gratifikasi? Konsultasikan ke tim UPG KKP di sini.
                  @endif
                </span>
              </div>
              <div class="upg-mascot-figure">
                <img
                  src="{{ asset('assets/img/illustrations/upg-konsultan-mascot.webp') }}"
                  alt="Karakter Konsultan Integritas UPG KKP"
                  class="upg-mascot-img"
                  data-mascot-character
                  width="380"
                  height="366"
                  decoding="async" />
              </div>
              <svg class="upg-mascot-wave" viewBox="0 0 400 36" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0,16 C110,36 260,0 400,20 L400,36 L0,36 Z" fill="#0272bd" opacity="0.08" />
                <path d="M0,24 C140,8 280,34 400,14 L400,36 L0,36 Z" fill="#0b7a94" opacity="0.10" />
              </svg>
            </div>

            <!-- Brand & Office Title -->
            <div class="d-flex align-items-center gap-3 mb-3">
              <img src="{{ asset('storage/upg-media/logo/logo-kkp-2021-mid.png') }}" alt="Logo KKP" style="height: 40px; width: auto;" />
              <div class="lh-sm">
                <div class="fw-extrabold fs-5">
                  <span class="upg-brand-u">U</span><span class="upg-brand-p">P</span><span class="upg-brand-g">G</span>
                  <span class="upg-brand-kkp fw-bold">KKP</span>
                </div>
                <small class="text-body-secondary">{{ $siteSettings['office_name'] ?? 'Unit Pengendalian Gratifikasi KKP' }}</small>
              </div>
            </div>

            <!-- Contact Info Tiles -->
            <div class="d-flex flex-column gap-3 my-3" data-motion-stagger>
              <div class="upg-contact-tile d-flex align-items-start gap-3" data-motion-item>
                <div class="upg-pillar-icon flex-shrink-0">
                  <i class="icon-base ti tabler-map-pin icon-md"></i>
                </div>
                <div>
                  <h6 class="upg-heading-ink fw-bold mb-1">Alamat Kantor</h6>
                  <p class="text-body-secondary small mb-0">{!! nl2br(e($siteSettings['office_address'] ?? "Ruang Unit Pengendalian Gratifikasi\nGedung Mina Bahari II Lantai 5\nJl. Medan Merdeka Timur No. 16, Jakarta Pusat 10110")) !!}</p>
                </div>
              </div>

              <a href="mailto:{{ $contactEmail }}" class="upg-contact-tile upg-contact-tile--link d-flex align-items-start gap-3 text-decoration-none" data-motion-item>
                <div class="upg-pillar-icon flex-shrink-0">
                  <i class="icon-base ti tabler-mail icon-md"></i>
                </div>
                <div>
                  <h6 class="upg-heading-ink fw-bold mb-1">Email Resmi</h6>
                  <span class="text-primary small fw-medium">{{ $contactEmail }}</span>
                </div>
              </a>

              <a href="tel:{{ $telHref }}" class="upg-contact-tile upg-contact-tile--link d-flex align-items-start gap-3 text-decoration-none" data-motion-item>
                <div class="upg-pillar-icon flex-shrink-0">
                  <i class="icon-base ti tabler-phone icon-md"></i>
                </div>
                <div>
                  <h6 class="upg-heading-ink fw-bold mb-1">Telepon</h6>
                  <span class="text-body-secondary small fw-medium">{{ $contactPhone }}</span>
                </div>
              </a>
            </div>

            <!-- Direct GOL KPK Shortcut -->
            <div class="upg-gol-mini mt-auto pt-4">
              <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">
                <div class="small">
                  <span class="d-block fw-bold upg-heading-ink">Ingin melapor gratifikasi?</span>
                  <span class="text-body-secondary">Gunakan kanal resmi GOL KPK RI.</span>
                </div>
                <a href="{{ $golUrl }}" target="_blank" rel="noopener noreferrer" class="btn upg-btn-gol btn-sm rounded-pill px-3">
                  Lapor GOL <i class="icon-base ti tabler-external-link ms-1"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Column: Consultation Form -->
      <div class="col-lg-7" id="display-form">
        <div class="card upg-gol-card h-100 border-0" data-motion="hero-card">
          <div class="card-body p-5 p-xl-6">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pb-4 mb-5 border-bottom">
              <div>
                <h4 class="upg-heading-ink fw-bold mb-1 d-flex align-items-center gap-2">
                  <i class="icon-base ti tabler-message-circle text-primary"></i>
                  Formulir Konsultasi Gratifikasi
                </h4>
                <p class="text-body-secondary small mb-0">Lengkapi kolom di bawah ini, tim UPG KKP akan menanggapi melalui email atau telepon Anda.</p>
              </div>
              <span class="upg-secure-pill">
                <i class="icon-base ti tabler-lock icon-xs"></i> Rahasia &amp; Resmi
              </span>
            </div>

            @if(session('success'))
              <div class="alert alert-success alert-dismissible d-flex align-items-center gap-2" role="alert">
                <i class="icon-base ti tabler-circle-check icon-md"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            @endif

            @if($errors->any())
              <div class="alert alert-danger">
                <ul class="mb-0 ps-3">
                  @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            <form method="POST" action="{{ route('contact.store') }}" data-contact-form>
              @csrf
              <div class="visually-hidden" aria-hidden="true">
                <label for="website">Website</label>
                <input type="text" id="website" name="website" value="" tabindex="-1" autocomplete="off" />
              </div>
              <div class="row g-4">
                <div class="col-md-6">
                  <label class="form-label fw-semibold" for="name">Nama Lengkap <span class="text-danger">*</span></label>
                  <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control upg-form-control" placeholder="Masukkan nama lengkap Anda" data-mascot-tip="Tenang, identitas dan alamat email Anda dijaga kerahasiaannya oleh tim UPG KKP." required />
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold" for="email">Email <span class="text-danger">*</span></label>
                  <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control upg-form-control" placeholder="nama@kkp.go.id" data-mascot-tip="Gunakan email aktif agar balasan arahan konsultasi dari UPG KKP langsung Anda terima." required />
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold" for="unit_kerja">Unit Kerja / Instansi</label>
                  <input type="text" id="unit_kerja" name="unit_kerja" value="{{ old('unit_kerja') }}" class="form-control upg-form-control" placeholder="Contoh: Ditjen Perikanan Tangkap (Opsional)" data-mascot-tip="Info unit kerja atau instansi membantu kami menyesuaikan konteks regulasi yang berlaku." />
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold" for="phone">No. Telepon / WhatsApp</label>
                  <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="form-control upg-form-control" placeholder="08xxxxxxxxxx (Opsional)" data-mascot-tip="Nomor telepon bersifat opsional, berguna jika diperlukan klarifikasi cepat oleh tim UPG." />
                </div>

                <!-- Quick Topic Chips -->
                <div class="col-12">
                  <label class="form-label fw-semibold" for="subject">Subjek / Topik Konsultasi <span class="text-danger">*</span></label>
                  <div class="d-flex flex-wrap gap-2 mb-2" aria-label="Pilih topik cepat">
                    @foreach(['Konsultasi Penerimaan Parsel / Bingkisan', 'Honorarium Narasumber / Moderator', 'Undangan Kegiatan & Fasilitas', 'Prosedur Pelaporan GOL KPK'] as $topic)
                      <button type="button" class="upg-topic-chip" data-topic-chip="{{ $topic }}">
                        <i class="icon-base ti tabler-sparkles icon-xs" aria-hidden="true"></i> {{ $topic }}
                      </button>
                    @endforeach
                  </div>
                  <input type="text" id="subject" name="subject" value="{{ old('subject') }}" class="form-control upg-form-control" placeholder="Pilih topik cepat di atas atau tulis subjek konsultasi Anda" data-mascot-tip="Anda bisa klik salah satu topik cepat di atas atau tulis langsung pokok konsultasi Anda." required />
                </div>

                <div class="col-12">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label fw-semibold mb-0" for="message">Isi Pertanyaan / Konsultasi <span class="text-danger">*</span></label>
                    <small class="text-body-secondary" data-char-count>0 karakter</small>
                  </div>
                  <textarea id="message" name="message" rows="5" class="form-control upg-form-control" placeholder="Ceritakan kronologi singkat, pihak pemberi, bentuk pemberian, dan perkiraan nilainya..." data-mascot-tip="Ceritakan kronologi singkat, pihak pemberi, dan perkiraan nilainya agar arahan UPG lebih tepat." required>{{ old('message') }}</textarea>
                </div>

                <div class="col-12 pt-2 d-flex flex-wrap align-items-center justify-content-between gap-3">
                  <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm" data-mascot-tip="Mengirim konsultasi Anda... Tim UPG KKP akan segera menelaahnya.">
                    <i class="icon-base ti tabler-send me-2"></i>Kirim Konsultasi
                  </button>
                  <small class="text-body-secondary d-inline-flex align-items-center gap-1">
                    <i class="icon-base ti tabler-shield-check text-primary"></i>
                    Konsultasi ini bersifat edukatif &amp; terjaga kerahasiaannya.
                  </small>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
