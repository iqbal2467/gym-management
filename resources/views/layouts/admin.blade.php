<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
  <script>
    // Force light theme and set the correct AdminLTE v4 local storage key
    document.documentElement.setAttribute('data-bs-theme', 'light');
    localStorage.setItem('lte-theme', 'light');
  </script>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'GYM FIT Admin')</title>

  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <!-- Select2 CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">

  <!-- Vite (AdminLTE CSS & JS) -->
  @vite(['resources/css/admin.css', 'resources/js/admin.js'])

  <style>
    :root { --font-main: 'Outfit', sans-serif; }
    body, .app-header, .app-sidebar, .sidebar-brand, .nav-link { font-family: var(--font-main) !important; }

    /* ── Role Switcher (Select2 custom) ── */
    .role-switcher-wrap { min-width: 180px; }
    .role-switcher-wrap .select2-container--default .select2-selection--single {
      background-color: rgba(0,0,0,0.05) !important;
      border: 1px solid rgba(0,0,0,0.1) !important;
      border-radius: 8px !important;
      height: 36px !important;
      display: flex; align-items: center;
    }
    .role-switcher-wrap .select2-container--default .select2-selection--single .select2-selection__rendered {
      color: var(--bs-body-color) !important; line-height: 34px !important; padding-left: 12px !important;
      font-size: 0.875rem; font-weight: 500; font-family: var(--font-main);
    }
    .role-switcher-wrap .select2-container--default .select2-selection--single .select2-selection__arrow {
      height: 34px !important;
    }
    .role-switcher-wrap .select2-container--default .select2-selection--single .select2-selection__arrow b {
      border-color: rgba(0,0,0,0.5) transparent transparent !important;
    }
    .select2-dropdown { border-radius: 10px !important; font-family: var(--font-main); font-size: 0.875rem; }
    .select2-container--default .select2-results__option--highlighted { background: #e8312b !important; }

    /* ── Toast Notification ── */
    #toast-container {
      position: fixed; top: 70px; right: 20px; z-index: 9999;
    }
    .toast-msg {
      background: #333; color: #fff;
      padding: 12px 18px; border-radius: 10px;
      margin-bottom: 8px;
      font-size: 0.875rem; font-family: var(--font-main);
      display: flex; align-items: center; gap: 8px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.3);
      animation: slideIn 0.3s ease;
    }
    .toast-msg.success { border-left: 4px solid #198754; }
    .toast-msg.error   { border-left: 4px solid #dc3545; }
    @keyframes slideIn {
      from { opacity:0; transform: translateX(20px); }
      to   { opacity:1; transform: translateX(0); }
    }

    /* ── Sidebar Nav Tweaks ── */
    .nav-header {
      font-family: var(--font-main);
      font-size: 0.7rem;
      font-weight: 600;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: rgba(255,255,255,0.35) !important;
      padding: 16px 16px 6px !important;
    }
    .sidebar-menu .nav-link {
      border-radius: 8px !important;
      margin: 2px 8px !important;
      transition: all 0.2s !important;
    }
    .sidebar-menu .nav-link.active,
    .sidebar-menu .nav-link:hover {
      background: rgba(232,49,43,0.15) !important;
    }
    .nav-icon { font-size: 1rem !important; }

    /* ── Alert flash ── */
    .alert-flash {
      position: fixed; top: 70px; left: 50%; transform: translateX(-50%);
      z-index: 9998; min-width: 320px; border-radius: 10px;
      font-family: var(--font-main); animation: slideDown 0.3s ease;
    }
    @keyframes slideDown {
      from { opacity:0; top: 50px; }
      to   { opacity:1; top: 70px; }
    }
  </style>

  @stack('styles')
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div id="toast-container"></div>

<div class="app-wrapper">

  {{-- ── HEADER ─────────────────────────────────────── --}}
  <nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
      {{-- Sidebar toggle --}}
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
            <i class="bi bi-list fs-5"></i>
          </a>
        </li>
      </ul>

      {{-- Right section --}}
      <ul class="navbar-nav ms-auto align-items-center gap-2">

        {{-- ── Role Switcher ── --}}
        @if(isset($userRoles) && $userRoles->count() > 1)
        <li class="nav-item role-switcher-wrap">
          <select id="roleSwitcher" title="Ganti Role Aktif">
            @foreach($userRoles as $role)
            <option
              value="{{ $role->id }}"
              {{ (isset($activeRole) && $activeRole->id == $role->id) ? 'selected' : '' }}
              data-color="{{ $role->color }}"
            >{{ $role->display_name }}</option>
            @endforeach
          </select>
        </li>
        @elseif(isset($activeRole) && $activeRole)
        <li class="nav-item">
          <span class="badge rounded-pill px-3 py-2" style="background:{{ $activeRole->color }}; font-family:var(--font-main); font-size:0.78rem;">
            {{ $activeRole->display_name }}
          </span>
        </li>
        @endif


        {{-- User Dropdown --}}
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
            @if(auth()->user()->avatar)
              <img src="{{ auth()->user()->avatar }}" class="rounded-circle" width="30" height="30" alt="avatar">
            @else
              <div class="rounded-circle bg-danger d-flex align-items-center justify-content-center text-white"
                   style="width:30px;height:30px;font-size:0.8rem;font-weight:700;">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
              </div>
            @endif
            <span class="d-none d-md-inline" style="font-size:0.875rem;font-weight:500;">{{ auth()->user()->name }}</span>
          </a>
          <ul class="dropdown-menu dropdown-menu-end shadow-sm">
            <li><h6 class="dropdown-header" style="font-family:var(--font-main)">{{ auth()->user()->email }}</h6></li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item text-danger" style="font-family:var(--font-main)">
                  <i class="bi bi-box-arrow-right me-2"></i>Keluar
                </button>
              </form>
            </li>
          </ul>
        </li>
      </ul>
    </div>
  </nav>

  {{-- ── SIDEBAR ──────────────────────────────────────── --}}
  <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
      <a href="{{ route('admin.dashboard') }}" class="brand-link d-flex align-items-center gap-2">
        <img src="{{ asset('images/logo.svg') }}" alt="GYM FIT Logo" class="brand-image rounded" style="width:32px; height:32px;">
        <span class="brand-text fw-bold" style="font-family:var(--font-main);font-size:1.1rem;letter-spacing:0.5px;">
          GYM <span style="color:#e8312b;">FIT</span>
        </span>
      </a>
    </div>

    <div class="sidebar-wrapper">
      <nav class="mt-2">
        <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">

          @if(isset($accessibleMenus))
          @foreach($accessibleMenus as $menu)

            @if($menu->children->isNotEmpty())
            {{-- ── Menu dengan Submenu ── --}}
            <li class="nav-item {{ request()->routeIs(collect($menu->children)->pluck('route')->filter()->map(fn($r) => $r . '*')->toArray()) ? 'menu-open' : '' }}">
              <a href="#" class="nav-link {{ request()->routeIs(collect($menu->children)->pluck('route')->filter()->map(fn($r) => $r . '*')->toArray()) ? 'active' : '' }}">
                <i class="nav-icon bi {{ $menu->icon ?? 'bi-circle' }}"></i>
                <p>{{ $menu->display_name }}<i class="nav-arrow bi bi-chevron-right"></i></p>
              </a>
              <ul class="nav nav-treeview">
                @foreach($menu->children as $child)
                <li class="nav-item">
                  @if($child->route && \Illuminate\Support\Facades\Route::has($child->route))
                  <a href="{{ route($child->route) }}" class="nav-link {{ request()->routeIs($child->route . '*') ? 'active' : '' }}">
                    <i class="nav-icon bi {{ $child->icon ?? 'bi-dot' }}"></i>
                    <p>{{ $child->display_name }}</p>
                  </a>
                  @else
                  <a href="#" class="nav-link">
                    <i class="nav-icon bi {{ $child->icon ?? 'bi-dot' }}"></i>
                    <p>{{ $child->display_name }}</p>
                  </a>
                  @endif
                </li>
                @endforeach
              </ul>
            </li>

            @else
            {{-- ── Menu Biasa ── --}}
            <li class="nav-item">
              @if($menu->route && \Illuminate\Support\Facades\Route::has($menu->route))
              <a href="{{ route($menu->route) }}" class="nav-link {{ request()->routeIs($menu->route . '*') ? 'active' : '' }}">
                <i class="nav-icon bi {{ $menu->icon ?? 'bi-circle' }}"></i>
                <p>{{ $menu->display_name }}</p>
              </a>
              @else
              <a href="#" class="nav-link">
                <i class="nav-icon bi {{ $menu->icon ?? 'bi-circle' }}"></i>
                <p>{{ $menu->display_name }}</p>
              </a>
              @endif
            </li>
            @endif

          @endforeach
          @endif

        </ul>
      </nav>
    </div>
  </aside>

  {{-- ── MAIN CONTENT ─────────────────────────────────── --}}
  <main class="app-main">
    {{-- Flash messages --}}
    @if(session('success'))
    <div class="alert alert-success alert-flash alert-dismissible fade show shadow" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-flash alert-dismissible fade show shadow" role="alert">
      <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="app-content-header">
      <div class="container-fluid">
        <div class="row">
          <div class="col-sm-6">
            <h3 class="mb-0" style="font-family:var(--font-main);font-weight:700;">@yield('page-title', 'Dashboard')</h3>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-end" style="font-family:var(--font-main);font-size:0.85rem;">
              <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
              @yield('breadcrumb')
              <li class="breadcrumb-item active">@yield('page-title', 'Dashboard')</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <div class="app-content">
      <div class="container-fluid">
        @yield('content')
      </div>
    </div>
  </main>

  <footer class="app-footer" style="font-family:var(--font-main);font-size:0.82rem;">
    <div class="float-end d-none d-sm-inline">GYM FIT Management System v1.0</div>
    <strong>&copy; {{ date('Y') }} GYM FIT.</strong> Semua Hak Dilindungi.
  </footer>
</div>

<!-- jQuery (diperlukan Select2) -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(function () {
  // ── Role Switcher via Select2 ──────────────────────────────────────
  $('#roleSwitcher').select2({
    minimumResultsForSearch: Infinity,
    width: '100%',
    templateResult: formatRole,
    templateSelection: formatRole,
  }).on('change', function () {
    const roleId = $(this).val();
    $.ajax({
      url: '{{ route("admin.role.switch") }}',
      method: 'POST',
      data: { role_id: roleId, _token: '{{ csrf_token() }}' },
      success: function (res) {
        if (res.success) {
          showToast('success', 'Role berhasil diganti. Memuat ulang...');
          setTimeout(() => location.reload(), 800);
        }
      },
      error: function () {
        showToast('error', 'Gagal mengganti role. Silakan coba lagi.');
      }
    });
  });

  function formatRole(state) {
    if (!state.id) return state.text;
    const color = $(state.element).data('color') || '#6c757d';
    return $(`<span><span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:${color};margin-right:6px;"></span>${state.text}</span>`);
  }


  // ── Toast Helper ────────────────────────────────────────────────────
  window.showToast = function(type, msg) {
    const icon = type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';
    const toast = $(`<div class="toast-msg ${type}"><i class="bi ${icon}"></i> ${msg}</div>`);
    $('#toast-container').append(toast);
    setTimeout(() => toast.fadeOut(300, () => toast.remove()), 3000);
  };

  // ── Auto-dismiss flash alerts ───────────────────────────────────────
  setTimeout(() => $('.alert-flash').fadeOut(500), 4000);
});
</script>

@stack('scripts')
</body>
</html>
