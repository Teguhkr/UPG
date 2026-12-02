@php
  use Illuminate\Support\Facades\Route;
  $configData = Helper::appClasses();
  $isSuperAdmin = auth()->user()?->isSuperAdmin() ?? false;
@endphp
<!-- Horizontal Menu -->
<aside id="layout-menu" class="layout-menu-horizontal menu-horizontal  menu bg-menu-theme flex-grow-0"
  @foreach ($configData['menuAttributes'] as $attribute => $value)
  {{ $attribute }}="{{ $value }}" @endforeach>
  <div class="{{ $containerNav }} d-flex h-100">
    <ul class="menu-inner">
      @foreach ($menuData[1]->menu as $menu)
        @if (!$isSuperAdmin && in_array($menu->slug ?? null, ['admin.users', 'admin.settings'], true))
          @continue
        @endif
        {{-- active menu method --}}
        @php
          $activeClass = null;
          $currentRouteName = Route::currentRouteName() ?? '';
          $menuSlugs = is_array($menu->slug ?? null) ? $menu->slug : (isset($menu->slug) ? [$menu->slug] : []);

          foreach ($menuSlugs as $slug) {
              if ($currentRouteName === $slug || str_starts_with($currentRouteName, $slug . '.')) {
                  $activeClass = 'active';
                  break;
              }
          }
        @endphp

        {{-- main menu --}}
        <li class="menu-item {{ $activeClass }}">
          <a href="{{ isset($menu->url) ? url($menu->url) : 'javascript:void(0);' }}"
            class="{{ isset($menu->submenu) ? 'menu-link menu-toggle' : 'menu-link' }}"
            @if (isset($menu->target) and !empty($menu->target)) target="_blank" @endif>
            @isset($menu->icon)
              <i class="{{ $menu->icon }}"></i>
            @endisset
            <div>{{ isset($menu->name) ? __($menu->name) : '' }}</div>
          </a>

          {{-- submenu --}}
          @isset($menu->submenu)
            @include('layouts.sections.menu.submenu', ['menu' => $menu->submenu])
          @endisset
        </li>
      @endforeach
    </ul>
  </div>
</aside>
<!--/ Horizontal Menu -->
