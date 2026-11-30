@php
  $golUrl = $siteSettings['gol_url'] ?? 'https://gol.kpk.go.id';
  $kpkUrl = $siteSettings['kpk_gratifikasi_url'] ?? 'https://gratifikasi.kpk.go.id';
  $simulasiUrl = $siteSettings['kpk_simulasi_url'] ?? 'https://gratifikasi.kpk.go.id/?page_id=3212';
@endphp

<!-- Floating Quick Action Button -->
<div id="floatingQuickAction" class="position-fixed end-0 me-3" style="bottom: 16px;">
  <div class="btn-group dropup shadow-lg rounded-pill">
    <button type="button" class="btn upg-fab-btn rounded-pill px-4 py-2 dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
      <i class="icon-base ti tabler-bolt me-1"></i> Akses Cepat UPG
    </button>
    <ul class="dropdown-menu dropdown-menu-end mb-2 shadow">
      <li>
        <a class="dropdown-item text-danger fw-semibold" href="{{ $golUrl }}" target="_blank" rel="noopener noreferrer">
          <i class="icon-base ti tabler-alert-circle me-2"></i>Lapor Gratifikasi (GOL KPK)
        </a>
      </li>
      <li>
        <a class="dropdown-item" href="{{ route('contact.index') }}">
          <i class="icon-base ti tabler-mail me-2 text-success"></i>Konsultasi UPG KKP
        </a>
      </li>
      <li>
        <a class="dropdown-item" href="{{ route('publikasi.infografis') }}">
          <i class="icon-base ti tabler-photo me-2 text-primary"></i>Infografis Gratifikasi
        </a>
      </li>
      <li>
        <a class="dropdown-item" href="{{ route('downloads.index') }}">
          <i class="icon-base ti tabler-download me-2 text-warning"></i>Unduh Formulir &amp; Aturan
        </a>
      </li>
    </ul>
  </div>
</div>

<!-- Organic Ocean Wave Transition into Footer -->
<div class="upg-footer-wave" aria-hidden="true">
  <svg viewBox="0 0 1440 54" preserveAspectRatio="none">
    <path d="M0,22 C300,54 680,2 1080,28 C1260,40 1370,30 1440,20 L1440,54 L0,54 Z" fill="var(--upg-footer-wave-tint)" opacity="0.22" />
    <path d="M0,32 C380,8 780,52 1180,22 C1310,12 1390,22 1440,28 L1440,54 L0,54 Z" fill="var(--upg-footer-wave-solid)" />
  </svg>
</div>

<!-- Footer: Start -->
<footer class="landing-footer footer-text">
  <div class="footer-top position-relative overflow-hidden z-1">
    <div class="container">
      <div class="row gx-0 gy-6 g-lg-8">
        <div class="col-lg-3 col-md-6">
          <h6 class="footer-title mb-4">Profil &amp; Publikasi</h6>
          <ul class="list-unstyled">
            <li class="mb-3"><a href="{{ route('profil.tentang') }}" class="footer-link">Tentang Kami</a></li>
            <li class="mb-3"><a href="{{ route('contact.index') }}" class="footer-link">Hubungi &amp; Konsultasi UPG</a></li>
            <li class="mb-3"><a href="{{ route('publikasi.informasi') }}" class="footer-link">Informasi Seputar PPG</a></li>
            <li class="mb-3"><a href="{{ route('publikasi.infografis') }}" class="footer-link">Infografis Terkait PPG</a></li>
            <li class="mb-3"><a href="{{ route('publikasi.mengenal') }}" class="footer-link">Apa itu Gratifikasi?</a></li>
            <li><a href="{{ route('publikasi.videos') }}" class="footer-link">Video Materi Gratifikasi</a></li>
          </ul>
        </div>

        <div class="col-lg-3 col-md-6">
          <h6 class="footer-title mb-4">FAQ's &amp; Unduh</h6>
          <ul class="list-unstyled">
            <li class="mb-3"><a href="{{ route('faq.index') }}" class="footer-link">Hal Sering Ditanyakan (FAQ)</a></li>
            <li class="mb-3"><a href="{{ route('faq.cases') }}" class="footer-link">Contoh Kasus Gratifikasi</a></li>
            <li class="mb-3"><a href="{{ route('downloads.index') }}" class="footer-link">Pusat Dokumen Unduhan</a></li>
            <li class="mb-3"><a href="{{ route('pages.show', 'kebijakan-privasi') }}" class="footer-link">Kebijakan Privasi</a></li>
            <li><a href="{{ route('pages.show', 'ketentuan-penggunaan') }}" class="footer-link">Ketentuan Penggunaan</a></li>
          </ul>
        </div>

        <div class="col-lg-3 col-md-6">
          <h6 class="footer-title mb-4">Pranala Luar</h6>
          <ul class="list-unstyled">
            <li class="mb-3">
              <a href="{{ $golUrl }}" target="_blank" rel="noopener noreferrer" class="footer-link footer-link-gol">
                GOL KPK (Pelaporan Online) <i class="icon-base ti tabler-external-link icon-xs ms-1"></i>
              </a>
            </li>
            <li class="mb-3">
              <a href="{{ $kpkUrl }}" target="_blank" rel="noopener noreferrer" class="footer-link">
                Materi Gratifikasi KPK <i class="icon-base ti tabler-external-link icon-xs ms-1"></i>
              </a>
            </li>
            <li class="mb-3">
              <a href="{{ $simulasiUrl }}" target="_blank" rel="noopener noreferrer" class="footer-link">
                Prosedur Laporan Gratifikasi <i class="icon-base ti tabler-external-link icon-xs ms-1"></i>
              </a>
            </li>
            <li>
              <a href="{{ route('admin.login') }}" class="footer-link">
                <i class="icon-base ti tabler-lock me-1"></i>Login Pengelola UPG
              </a>
            </li>
          </ul>
        </div>

        <div class="col-lg-3 col-md-6">
          <h6 class="footer-title mb-4">Kontak Kami</h6>
          <div class="mb-3 bg-white rounded-3 px-3 py-2 d-inline-flex align-items-center gap-2 shadow-sm">
            <img src="{{ asset('storage/upg-media/logo/logo-kkp-2021-mid.png') }}" alt="Logo KKP" style="height: 36px; width: auto;" />
            <div class="ps-2 border-start text-start lh-1">
              <div class="fw-extrabold fs-6">
                <span style="color: #0272bd;">U</span><span style="color: #000000;">P</span><span style="color: #c2272c;">G</span>
                <span style="color: #092438; font-size: 0.82rem;" class="fw-bold">KKP</span>
              </div>
              <small style="color: #4a6478; font-size: 0.62rem;" class="fw-medium d-block mt-1">Unit Pengendalian Gratifikasi</small>
            </div>
          </div>
          <p class="footer-text fw-semibold mb-1">{{ $siteSettings['office_name'] ?? 'Unit Pengendalian Gratifikasi KKP' }}</p>
          <p class="footer-text small mb-2">{!! nl2br(e($siteSettings['office_address'] ?? "Gedung Mina Bahari II Lantai 5\nJl. Medan Merdeka Timur No. 16, Jakarta Pusat 10110")) !!}</p>
          <p class="footer-text small mb-0">
            <i class="icon-base ti tabler-mail me-1"></i> {{ $siteSettings['contact_email'] ?? 'upg@kkp.go.id' }}
          </p>
        </div>
      </div>
    </div>
  </div>
  <div class="footer-bottom py-3 py-md-4">
    <div class="container d-flex flex-wrap justify-content-between align-items-center flex-md-row flex-column text-center text-md-start gap-2">
      <div>
        <span class="footer-bottom-text small">{{ $siteSettings['copyright_text'] ?? '© ' . date('Y') . ' Unit Pengendalian Gratifikasi Kementerian Kelautan dan Perikanan RI.' }}</span>
      </div>
      <div class="d-flex gap-3">
        @if(!empty($siteSettings['twitter_url']))
          <a href="{{ $siteSettings['twitter_url'] }}" class="footer-social-link" target="_blank" rel="noopener noreferrer" title="Twitter / X">
            <i class="icon-base ti tabler-brand-x icon-md"></i>
          </a>
        @endif
        @if(!empty($siteSettings['instagram_url']))
          <a href="{{ $siteSettings['instagram_url'] }}" class="footer-social-link" target="_blank" rel="noopener noreferrer" title="Instagram">
            <i class="icon-base ti tabler-brand-instagram icon-md"></i>
          </a>
        @endif
        @if(!empty($siteSettings['youtube_url']))
          <a href="{{ $siteSettings['youtube_url'] }}" class="footer-social-link" target="_blank" rel="noopener noreferrer" title="YouTube">
            <i class="icon-base ti tabler-brand-youtube icon-md"></i>
          </a>
        @endif
      </div>
    </div>
  </div>
</footer>
<!-- Footer: End -->

<script>
  (() => {
    const quickAction = document.getElementById('floatingQuickAction');
    const copyright = document.querySelector('.landing-footer .footer-bottom');

    if (!quickAction || !copyright) return;

    let frameId = null;
    const updateQuickActionPosition = () => {

const buttonHeight = quickAction.getBoundingClientRect().height;
const copyrightRect = copyright.getBoundingClientRect();
const copyrightMidpoint = copyrightRect.top + (copyrightRect.height / 2);

const isCopyrightVisible =
    copyrightRect.bottom > 0 &&
    copyrightRect.top < window.innerHeight;

const EXTRA_GAP = 16;

if (isCopyrightVisible) {
    const viewportLimit = Math.max(
        16,
        window.innerHeight - buttonHeight - 16
    );

    const footerLimit =
        window.innerHeight - copyrightMidpoint + EXTRA_GAP;

    const bottomOffset = Math.min(
        viewportLimit,
        Math.max(16, footerLimit)
    );

    quickAction.style.bottom = `${bottomOffset}px`;
} else {
    quickAction.style.bottom = '16px';
}


      frameId = null;
    };

    const requestPositionUpdate = () => {
      if (frameId !== null) return;
      frameId = window.requestAnimationFrame(updateQuickActionPosition);
    };

    window.addEventListener('scroll', requestPositionUpdate, { passive: true });
    window.addEventListener('resize', requestPositionUpdate);
    updateQuickActionPosition();
  })();
</script>
