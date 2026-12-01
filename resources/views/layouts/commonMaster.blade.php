<!DOCTYPE html>
@php
  use Illuminate\Support\Str;
  use App\Helpers\Helpers;

  $menuFixed =
      $configData['layout'] === 'vertical'
          ? $menuFixed ?? ''
          : ($configData['layout'] === 'front'
              ? ''
              : $configData['headerType']);
  $navbarType =
      $configData['layout'] === 'vertical'
          ? $configData['navbarType']
          : ($configData['layout'] === 'front'
              ? 'layout-navbar-fixed'
              : '');
  $isFront = ($isFront ?? '') == true ? 'Front' : '';
  $contentLayout = isset($container) ? ($container === 'container-xxl' ? 'layout-compact' : 'layout-wide') : '';

  // Get skin name from configData - only applies to admin layouts
  $isAdminLayout = !Str::contains($configData['layout'] ?? '', 'front');
  $skinName = $isAdminLayout ? $configData['skinName'] ?? 'default' : 'default';

  // Get semiDark value from configData - only applies to admin layouts
  $semiDarkEnabled = $isAdminLayout && filter_var($configData['semiDark'] ?? false, FILTER_VALIDATE_BOOLEAN);

  // Generate primary color CSS if color is set
  $primaryColorCSS = '';
  if (isset($configData['color']) && $configData['color']) {
      $primaryColorCSS = Helpers::generatePrimaryColorCSS($configData['color']);
  }

@endphp

<html lang="{{ session()->get('locale') ?? app()->getLocale() }}"
  class="{{ $navbarType ?? '' }} {{ $contentLayout ?? '' }} {{ $menuFixed ?? '' }} {{ $menuCollapsed ?? '' }} {{ $footerFixed ?? '' }} {{ $customizerHidden ?? '' }}"
  dir="{{ $configData['textDirection'] }}" data-skin="{{ $skinName }}" data-assets-path="{{ asset('/assets') . '/' }}"
  data-base-url="{{ url('/') }}" data-framework="laravel" data-template="{{ $configData['layout'] }}-menu-template"
  data-bs-theme="{{ $configData['theme'] }}" @if ($isAdminLayout && $semiDarkEnabled) data-semidark-menu="true" @endif>

<head>
  <meta charset="utf-8" />
  <meta name="viewport"
    content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

  @php
    $pageTitleRaw = trim($__env->yieldContent('title'));
    $templateName = config('variables.templateName') ?: 'UPG KKP';
    $templateSuffix = config('variables.templateSuffix') ?: 'Unit Pengendalian Gratifikasi KKP RI';
    $seoTitle = $pageTitleRaw !== '' ? "{$pageTitleRaw} | {$templateName}" : (config('variables.ogTitle') ?: $templateName);
    $seoDescription = trim($__env->yieldContent('meta_description')) ?: (config('variables.templateDescription') ?: '');
    $seoOgType = trim($__env->yieldContent('og_type')) ?: (config('variables.ogType') ?: 'website');
    $seoOgImageRaw = trim($__env->yieldContent('og_image')) ?: (config('variables.ogImage') ?: 'assets/img/backgrounds/kkp.png');
    $seoOgImage = Str::startsWith($seoOgImageRaw, ['http://', 'https://']) ? $seoOgImageRaw : asset(ltrim($seoOgImageRaw, '/'));
    $seoCanonical = trim($__env->yieldContent('canonical')) ?: url()->current();
    $seoRobots = trim($__env->yieldContent('meta_robots')) ?: ($isAdminLayout ? 'noindex, nofollow' : 'index, follow');
  @endphp

  <title>
    {{ $pageTitleRaw !== '' ? $pageTitleRaw . ' | ' : '' }}{{ $templateName }} - {{ $templateSuffix }}
  </title>
  <meta name="description" content="{{ $seoDescription }}" />
  <meta name="keywords" content="{{ config('variables.templateKeyword') ? config('variables.templateKeyword') : '' }}" />
  <meta name="robots" content="{{ $seoRobots }}" />
  <meta property="og:title" content="{{ $seoTitle }}" />
  <meta property="og:type" content="{{ $seoOgType }}" />
  <meta property="og:url" content="{{ $seoCanonical }}" />
  <meta property="og:image" content="{{ $seoOgImage }}" />
  <meta property="og:description" content="{{ $seoDescription }}" />
  <meta property="og:site_name" content="{{ config('variables.creatorName') ? config('variables.creatorName') : $templateName }}" />
  <meta property="og:locale" content="id_ID" />
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="{{ $seoTitle }}" />
  <meta name="twitter:description" content="{{ $seoDescription }}" />
  <meta name="twitter:image" content="{{ $seoOgImage }}" />
  <!-- laravel CRUD token -->
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <!-- Canonical SEO -->
  <link rel="canonical" href="{{ $seoCanonical }}" />
  <!-- Favicon -->
  <link rel="icon" type="image/png" href="{{ asset('storage/upg-media/logo/favicon.png') }}" />

  <!-- Include Styles -->
  <!-- $isFront is used to append the front layout styles only on the front layout otherwise the variable will be blank -->
  @include('layouts/sections/styles' . $isFront)

  @if (
      $primaryColorCSS &&
          (config('custom.custom.primaryColor') ||
              isset($_COOKIE['admin-primaryColor']) ||
              isset($_COOKIE['front-primaryColor'])))
    <!-- Primary Color Style -->
    <style id="primary-color-style">
      {!! $primaryColorCSS !!}
    </style>
  @endif

  <!-- Include Scripts for customizer, helper, analytics, config -->
  <!-- $isFront is used to append the front layout scriptsIncludes only on the front layout otherwise the variable will be blank -->
  @include('layouts/sections/scriptsIncludes' . $isFront)
</head>

<body>
  <!-- Layout Content -->
  @yield('layoutContent')
  <!--/ Layout Content -->

  {{-- remove while creating package --}}
  {{-- remove while creating package end --}}

  <!-- Include Scripts -->
  <!-- $isFront is used to append the front layout scripts only on the front layout otherwise the variable will be blank -->
  @include('layouts/sections/scripts' . $isFront)
</body>

</html>
