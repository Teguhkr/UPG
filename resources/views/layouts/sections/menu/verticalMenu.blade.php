@php
use Illuminate\Support\Facades\Route;
$configData = Helper::appClasses();
$isSuperAdmin = auth()->user()?->isSuperAdmin() ?? false;
@endphp

<aside id="layout-menu" class="layout-menu menu-vertical menu" @foreach ($configData['menuAttributes'] as $attribute=>
  $value)
  {{ $attribute }}="{{ $value }}" @endforeach>

  <!-- ! Hide app brand if navbar-full -->
  @if (!isset($navbarFull))
  <div class="app-brand demo">
    <a href="{{ route('admin.dashboard') }}" class="app-brand-link align-items-center">
      <span class="app-brand-logo demo">@include('_partials.macros', ['height' => '34'])</span>
      <span class="app-brand-text demo menu-text fw-bold ms-3 d-flex flex-column lh-1">
        <span class="fw-extrabold fs-6">
          <span class="upg-brand-u">U</span><span class="upg-brand-p">P</span><span class="upg-brand-g">G</span>
          <span class="upg-brand-kkp fw-bold">KKP</span>
        </span>
        <span class="upg-brand-sub mt-1">Panel Pengelola</span>
      </span>
    </a>

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
      <i class="icon-base ti menu-toggle-icon d-none d-xl-block"></i>
      <i class="icon-base ti tabler-x d-block d-xl-none"></i>
    </a>
  </div>
  @endif

  <div class="menu-inner-shadow"></div>

  <ul class="menu-inner py-1">
    @foreach ($menuData[0]->menu as $menu)
    @if (!$isSuperAdmin && in_array($menu->slug ?? null, ['admin.users', 'admin.settings'], true))
      @continue
    @endif
    {{-- adding active and open class if child is active --}}

    {{-- menu headers --}}
    @if (isset($menu->menuHeader))
    <li class="menu-header small">
      <span class="menu-header-text">{{ __($menu->menuHeader) }}</span>
    </li>
    @else
    {{-- active menu method --}}
    @php
    $activeClass = null;
    $currentRouteName = Route::currentRouteName() ?? '';
    $menuSlugs = is_array($menu->slug ?? null) ? $menu->slug : (isset($menu->slug) ? [$menu->slug] : []);

    foreach ($menuSlugs as $slug) {
        if ($currentRouteName === $slug || str_starts_with($currentRouteName, $slug . '.')) {
            $activeClass = isset($menu->submenu) ? 'active open' : 'active';
            break;
        }
    }
    @endphp

    {{-- main menu --}}
    <li class="menu-item {{ $activeClass }}">
      <a href="{{ isset($menu->url) ? url($menu->url) : 'javascript:void(0);' }}"
        class="{{ isset($menu->submenu) ? 'menu-link menu-toggle' : 'menu-link' }}" @if (isset($menu->target) and
        !empty($menu->target)) target="_blank" @endif>
        @isset($menu->icon)
        <i class="{{ $menu->icon }}"></i>
        @endisset
        <div>{{ isset($menu->name) ? __($menu->name) : '' }}</div>
        @if (($menu->slug ?? null) === 'admin.inquiries' && ($newInquiriesCount ?? 0) > 0)
          <div class="badge bg-danger rounded-pill ms-auto" title="{{ $newInquiriesCount }} konsultasi baru menunggu tindak lanjut">{{ $newInquiriesCount }}</div>
        @elseif (isset($menu->badge))
          <div class="badge bg-{{ $menu->badge[0] }} rounded-pill ms-auto">{{ $menu->badge[1] }}</div>
        @endif
      </a>

      {{-- submenu --}}
      @isset($menu->submenu)
      @include('layouts.sections.menu.submenu', ['menu' => $menu->submenu])
      @endisset
    </li>
    @endif
    @endforeach
  </ul>

</aside>
