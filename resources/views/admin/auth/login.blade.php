@php
  $pageConfigs = ['myLayout' => 'blank'];
  $customizerHidden = 'customizer-hide';
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Login Pengelola UPG KKP')
@section('meta_robots', 'noindex, nofollow')

@section('content')
<div class="upg-auth-shell position-relative d-flex align-items-center justify-content-center min-vh-100 py-5 px-3">
  <div class="upg-auth-card position-relative z-2 w-100" style="max-width: 960px;">
    <div class="row g-0 align-items-stretch">
      <!-- Left: Ocean Brand Panel -->
      <div class="col-lg-5 upg-auth-brand-panel d-flex flex-column justify-content-between p-5 p-xl-6 text-white">
        <div>
          <a href="{{ route('home') }}" class="upg-auth-logo-pill d-inline-flex align-items-center gap-3 text-decoration-none mb-5">
            @include('_partials.macros', ['height' => '38'])
            <span class="d-flex flex-column lh-1">
              <span class="fw-extrabold fs-5" style="letter-spacing: -0.02em;">
                <span style="color: #0272bd;">U</span><span style="color: #092438;">P</span><span style="color: #c2272c;">G</span>
                <span style="color: #092438; font-size: 0.9rem; font-weight: 700;">KKP</span>
              </span>
              <span style="font-size: 0.7rem; color: #4a6478; font-weight: 500; margin-top: 3px;">Unit Pengendalian Gratifikasi</span>
            </span>
          </a>

          <div class="text-uppercase fw-bold small mb-2" style="letter-spacing: 0.1em; color: #7ad7ee; font-size: 0.72rem;">
            Portal Pengelola Resmi
          </div>
          <h2 class="text-white fw-extrabold mb-3" style="font-size: 1.65rem; line-height: 1.25; letter-spacing: -0.02em;">
            Kelola Publikasi &amp; Konsultasi Integritas KKP
          </h2>
          <p class="mb-0" style="color: rgba(232, 245, 252, 0.84); font-size: 0.9rem; line-height: 1.65;">
            Akses terpusat bagi administrator dan editor UPG untuk memperbarui artikel, dokumen regulasi, FAQ, infografis, serta menanggapi konsultasi pegawai.
          </p>
        </div>

        <div class="upg-auth-security-box d-flex align-items-center gap-3 mt-5 p-3 rounded-4">
          <img src="{{ asset('assets/img/illustrations/upg-konsultan-mascot.webp') }}" alt="Konsultan UPG KKP"
            style="width: 60px; height: auto; flex-shrink: 0;" loading="lazy" decoding="async" />
          <div style="font-size: 0.8rem; line-height: 1.5; color: rgba(232, 245, 252, 0.9);">
            <strong class="d-block text-white mb-1">Keamanan Akun</strong>
            Gunakan akun resmi pengelola UPG KKP. Seluruh aktivitas perubahan konten tercatat.
          </div>
        </div>
      </div>

      <!-- Right: Login Form Panel -->
      <div class="col-lg-7 upg-auth-form-panel p-5 p-md-6 p-xl-7 d-flex flex-column justify-content-center">
        <div class="mb-4">
          <span class="upg-secure-pill mb-3">
            <i class="icon-base ti tabler-lock icon-xs"></i> Akses Administrator UPG
          </span>
          <h3 class="upg-heading-ink fw-extrabold mb-1" style="letter-spacing: -0.02em;">Masuk ke Dashboard</h3>
          <p class="text-body-secondary small mb-0">Masukkan username atau email resmi pengelola UPG KKP.</p>
        </div>

        @if($errors->any())
          <div class="alert alert-danger d-flex align-items-center gap-2 py-2 px-3 rounded-3 mb-4" role="alert">
            <i class="icon-base ti tabler-alert-circle icon-sm flex-shrink-0"></i>
            <span class="small">{{ $errors->first() }}</span>
          </div>
        @endif

        <form class="mb-4" action="{{ route('admin.login.submit') }}" method="POST">
          @csrf
          <div class="mb-4">
            <label for="login" class="form-label fw-semibold">Username atau Email</label>
            <input type="text" class="form-control upg-form-control py-2" id="login" name="login" value="{{ old('login') }}"
              placeholder="adminupg atau upg@kkp.go.id" autocomplete="username" autofocus required />
          </div>

          <div class="mb-4 form-password-toggle">
            <label class="form-label fw-semibold" for="password">Password</label>
            <div class="input-group input-group-merge">
              <input type="password" id="password" class="form-control upg-form-control py-2" name="password"
                placeholder="············" autocomplete="current-password" required />
              <span class="input-group-text cursor-pointer"><i class="icon-base ti tabler-eye-off"></i></span>
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-5">
            <div class="form-check mb-0">
              <input class="form-check-input" type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }} />
              <label class="form-check-label small" for="remember">Ingat Saya</label>
            </div>
            <span class="small text-body-secondary">Inspektorat Jenderal KKP</span>
          </div>

          <button class="btn btn-primary btn-lg rounded-pill w-100 fw-semibold shadow-sm" type="submit">
            Masuk ke Dashboard
          </button>
        </form>

        <div class="text-center pt-3 border-top">
          <a href="{{ route('home') }}" class="small fw-semibold text-primary text-decoration-none d-inline-flex align-items-center gap-1">
            <i class="icon-base ti tabler-arrow-left icon-xs"></i> Kembali ke Portal Publik UPG KKP
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Bottom Ocean Wave Accent -->
  <div class="upg-hero-wave" aria-hidden="true">
    <svg viewBox="0 0 1440 58" preserveAspectRatio="none">
      <path d="M0,18 C320,56 720,4 1100,32 C1260,44 1370,32 1440,20 L1440,58 L0,58 Z" fill="#0b7a94" opacity="0.18" />
      <path d="M0,34 C360,10 780,54 1180,26 C1310,16 1390,24 1440,30 L1440,58 L0,58 Z" fill="var(--upg-footer-wave-solid)" />
    </svg>
  </div>
</div>
@endsection
