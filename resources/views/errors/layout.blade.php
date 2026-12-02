<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="robots" content="noindex, nofollow" />
  <title>@yield('code') — @yield('title') | UPG KKP</title>
  <link rel="icon" type="image/png" href="{{ asset('storage/upg-media/logo/favicon.png') }}" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <script>
    (function () {
      try {
        var saved = localStorage.getItem('templateCustomizer-front-menu-template--Theme');
        if (saved === 'dark' || (!saved && window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
          document.documentElement.setAttribute('data-bs-theme', 'dark');
        }
      } catch (e) {}
    })();
  </script>
  <style>
    :root {
      color-scheme: light;
      --err-blue: #0272bd;
      --err-blue-hover: #025fa0;
      --err-teal: #0b7a94;
      --err-teal-text: #086a82;
      --err-red: #c2272c;
      --err-red-hover: #a61e23;
      --err-ink: #092438;
      --err-muted: #4a6478;
      --err-surface: #ffffff;
      --err-seafoam: #f2f9fb;
      --err-border: #d4eaf2;
      --err-wave: #053a5c;
    }

    [data-bs-theme='dark'] {
      color-scheme: dark;
      --err-blue: #38a3e8;
      --err-blue-hover: #5bb6f0;
      --err-teal: #1d9cb8;
      --err-teal-text: #67d4ec;
      --err-red: #dc3a40;
      --err-red-hover: #c2272c;
      --err-ink: #edf6fc;
      --err-muted: #9eb9cb;
      --err-surface: #0d1f30;
      --err-seafoam: #11283b;
      --err-border: #1e3b52;
      --err-wave: #041d30;
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Public Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      color: var(--err-ink);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      background-color: #eaf7fb;
      background-image:
        linear-gradient(125deg, rgba(232, 246, 252, 0.92) 0%, rgba(239, 250, 253, 0.80) 52%, rgba(214, 240, 249, 0.35) 100%),
        url('{{ asset('assets/img/backgrounds/kkp.png') }}');
      background-size: cover;
      background-position: center right;
      background-repeat: no-repeat;
      position: relative;
      overflow-x: hidden;
    }

    [data-bs-theme='dark'] body {
      background-color: #071b2d;
      background-image:
        linear-gradient(125deg, rgba(7, 27, 45, 0.96) 0%, rgba(8, 39, 64, 0.90) 52%, rgba(6, 56, 86, 0.82) 100%),
        url('{{ asset('assets/img/backgrounds/kkp.png') }}');
    }

    .err-container {
      width: 100%;
      max-width: 1140px;
      margin: 0 auto;
      padding: 0 20px;
    }

    .err-nav-wrap {
      padding-top: 20px;
      position: relative;
      z-index: 5;
    }

    .err-nav {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      background: rgba(255, 255, 255, 0.94);
      border: 1px solid rgba(11, 122, 148, 0.16);
      border-radius: 999px;
      padding: 10px 18px;
      box-shadow: 0 8px 24px rgba(5, 58, 92, 0.06);
      backdrop-filter: saturate(140%) blur(12px);
    }

    [data-bs-theme='dark'] .err-nav {
      background: rgba(11, 29, 44, 0.92);
      border-color: rgba(103, 212, 236, 0.18);
      box-shadow: 0 10px 28px rgba(0, 10, 20, 0.35);
    }

    .err-brand {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
      color: inherit;
    }

    .err-brand img { height: 34px; width: auto; display: block; }
    .err-brand-title { font-size: 15px; font-weight: 800; letter-spacing: -0.02em; line-height: 1.1; }
    .err-brand-sub { font-size: 10.5px; color: var(--err-muted); display: block; margin-top: 2px; }
    .u-c { color: var(--err-blue); }
    .p-c { color: var(--err-ink); }
    .g-c { color: var(--err-red); }

    .err-links {
      display: flex;
      align-items: center;
      gap: 20px;
      font-size: 14px;
      font-weight: 500;
    }

    .err-links a {
      color: var(--err-ink);
      text-decoration: none;
      transition: color 0.18s ease;
    }

    .err-links a:hover { color: var(--err-blue); }

    .err-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      border-radius: 999px;
      padding: 10px 22px;
      font-size: 14px;
      font-weight: 600;
      text-decoration: none;
      border: 1.5px solid transparent;
      cursor: pointer;
      transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.18s ease;
    }

    .err-btn:hover { transform: translateY(-1px); }

    .err-btn-gol {
      background: var(--err-red);
      color: #ffffff;
      padding: 8px 16px;
      font-size: 13px;
      box-shadow: 0 6px 16px rgba(194, 39, 44, 0.22);
    }
    .err-btn-gol:hover { background: var(--err-red-hover); }

    .err-btn-primary {
      background: #0272bd;
      color: #ffffff;
      box-shadow: 0 8px 20px rgba(2, 114, 189, 0.22);
    }
    .err-btn-primary:hover { background: #025fa0; }

    .err-btn-outline {
      background: var(--err-surface);
      color: var(--err-teal-text);
      border-color: rgba(11, 122, 148, 0.36);
    }
    .err-btn-outline:hover { background: var(--err-seafoam); border-color: var(--err-teal); }

    .err-main {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 36px 20px 80px;
      position: relative;
      z-index: 2;
    }

    .err-card {
      width: 100%;
      max-width: 960px;
      background: var(--err-surface);
      border: 1px solid var(--err-border);
      border-radius: 26px;
      padding: 44px 48px;
      box-shadow: 0 24px 60px rgba(4, 78, 108, 0.12);
      display: grid;
      grid-template-columns: 0.92fr 1.22fr;
      gap: 44px;
      align-items: center;
    }

    .err-mascot-stage {
      background: linear-gradient(155deg, #e7f6fa 0%, #f4fafc 100%);
      border: 1px solid var(--err-border);
      border-radius: 20px;
      padding: 20px 20px 0;
      text-align: center;
      overflow: hidden;
    }

    [data-bs-theme='dark'] .err-mascot-stage {
      background: linear-gradient(155deg, #0c2234 0%, #122e45 100%);
    }

    .err-bubble {
      background: var(--err-surface);
      border: 1px solid var(--err-border);
      border-radius: 14px;
      padding: 12px 15px;
      font-size: 13px;
      line-height: 1.5;
      color: var(--err-ink);
      text-align: left;
      margin-bottom: 14px;
      box-shadow: 0 6px 16px rgba(4, 78, 108, 0.08);
    }

    .err-mascot-img {
      display: block;
      margin: 0 auto;
      width: min(230px, 80%);
      height: auto;
      filter: drop-shadow(0 10px 18px rgba(5, 58, 92, 0.10));
    }

    .err-eyebrow {
      font-size: 11.5px;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--err-teal-text);
      margin-bottom: 8px;
    }

    .err-code {
      font-size: clamp(46px, 6vw, 66px);
      font-weight: 800;
      line-height: 1;
      letter-spacing: -0.03em;
      color: var(--err-blue);
      margin-bottom: 10px;
    }

    .err-code--alert { color: var(--err-red); }

    .err-title {
      font-size: clamp(22px, 2.5vw, 27px);
      font-weight: 800;
      letter-spacing: -0.02em;
      margin-bottom: 12px;
      color: var(--err-ink);
    }

    .err-desc {
      font-size: 14.5px;
      line-height: 1.65;
      color: var(--err-muted);
      margin-bottom: 22px;
    }

    .err-search {
      display: flex;
      align-items: center;
      background: var(--err-seafoam);
      border: 1.5px solid var(--err-border);
      border-radius: 999px;
      padding: 5px 6px 5px 18px;
      margin-bottom: 20px;
      gap: 8px;
    }

    .err-search:focus-within {
      border-color: var(--err-blue);
      box-shadow: 0 0 0 3px rgba(2, 114, 189, 0.14);
    }

    .err-search input {
      flex: 1;
      border: 0;
      background: transparent;
      color: var(--err-ink);
      font: inherit;
      font-size: 14px;
      outline: none;
      min-width: 0;
    }

    .err-search input::placeholder { color: var(--err-muted); }

    .err-search button {
      border: 0;
      background: #0272bd;
      color: #ffffff;
      border-radius: 999px;
      padding: 8px 18px;
      font: inherit;
      font-size: 13.5px;
      font-weight: 600;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      flex-shrink: 0;
    }
    .err-search button:hover { background: #025fa0; }

    .err-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
    }

    .err-wave {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      line-height: 0;
      pointer-events: none;
      z-index: 1;
    }

    .err-wave svg {
      display: block;
      width: 100%;
      height: clamp(36px, 4.5vw, 56px);
    }

    @media (max-width: 860px) {
      .err-links { display: none; }
      .err-card {
        grid-template-columns: 1fr;
        padding: 28px 24px;
        gap: 28px;
      }
      .err-mascot-img { width: 170px; }
    }
  </style>
</head>
<body>
  <header class="err-nav-wrap">
    <div class="err-container">
      <nav class="err-nav" aria-label="Navigasi Portal UPG KKP">
        <a href="{{ url('/') }}" class="err-brand">
          <img src="{{ asset('storage/upg-media/logo/logo-kkp-2021-mid.png') }}" alt="Logo KKP" />
          <span>
            <span class="err-brand-title"><span class="u-c">U</span><span class="p-c">P</span><span class="g-c">G</span> KKP</span>
            <span class="err-brand-sub">Kementerian Kelautan &amp; Perikanan</span>
          </span>
        </a>

        <div class="err-links">
          <a href="{{ url('/') }}">Beranda</a>
          <a href="{{ url('/profil/tentang-upg') }}">Profil</a>
          <a href="{{ url('/publikasi/informasi') }}">Publikasi</a>
          <a href="{{ url('/unduh') }}">Unduh</a>
          <a href="{{ url('/faq') }}">FAQ's</a>
        </div>

        <a href="https://gol.kpk.go.id" target="_blank" rel="noopener noreferrer" class="err-btn err-btn-gol">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3"/><path d="M9 12l2 2l4 -4"/></svg>
          Lapor GOL
        </a>
      </nav>
    </div>
  </header>

  <main class="err-main">
    <div class="err-card">
      <div class="err-mascot-stage">
        <div class="err-bubble">@yield('mascot_message')</div>
        <img src="{{ asset('assets/img/illustrations/upg-konsultan-mascot.webp') }}" alt="Konsultan UPG KKP" class="err-mascot-img" />
      </div>

      <div>
        <div class="err-eyebrow">@yield('eyebrow')</div>
        <div class="err-code @yield('code_class')">@yield('code')</div>
        <h1 class="err-title">@yield('heading')</h1>
        <p class="err-desc">@yield('description')</p>

        @yield('extra_action')

        <div class="err-actions">
          <a href="{{ url('/') }}" class="err-btn err-btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l-2 0l9 -9l9 9l-2 0"/><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7"/></svg>
            Kembali ke Beranda
          </a>
          @yield('secondary_action')
        </div>
      </div>
    </div>
  </main>

  <div class="err-wave" aria-hidden="true">
    <svg viewBox="0 0 1440 56" preserveAspectRatio="none">
      <path d="M0,18 C320,56 720,4 1100,32 C1260,44 1370,32 1440,20 L1440,56 L0,56 Z" fill="#0b7a94" opacity="0.18" />
      <path d="M0,34 C360,10 780,54 1180,26 C1310,16 1390,24 1440,30 L1440,56 L0,56 Z" fill="var(--err-wave)" />
    </svg>
  </div>
</body>
</html>
