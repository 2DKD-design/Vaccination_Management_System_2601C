<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Parent dashboard') | Hamdam Child Health Alliance</title>
  <meta name="theme-color" content="#1F4E5F">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lora:wght@500;600;700&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="{{ asset('website/assets/css/styles.css') }}" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous" defer></script>
  <script src="{{ asset('website/assets/js/main.js') }}" defer></script>
</head>

@php
  $user = auth()->user();
  $unreadNotificationsCount = $user->unreadNotifications()->count();
  $initials = \Illuminate\Support\Str::of($user->name)->explode(' ')->filter()->take(2)
      ->map(fn ($p) => \Illuminate\Support\Str::substr($p, 0, 1))->implode('');
  // Becomes a real link automatically once a route named parent.profile exists.
  $profileUrl = \Illuminate\Support\Facades\Route::has('parent.profile') ? route('parent.profile') : '#';
@endphp

<body>
  <a class="skip-link" href="#main">Skip to main content</a>

  <div class="site-topbar">
    <div class="container topbar-inner">
      <div class="topbar-items">
        <a href="tel:+923000000000"><i class="bi bi-telephone" aria-hidden="true"></i> Helpline: +92 300 0000000</a>
        <a class="d-none d-sm-inline-flex" href="mailto:hello@example.org"><i class="bi bi-envelope" aria-hidden="true"></i> hello@example.org</a>
      </div>
      <div class="topbar-items">
        <span class="d-none d-md-inline">Karachi, Pakistan</span>
        <button class="lang-toggle" type="button" title="Urdu translation (coming soon)">
          EN <span aria-hidden="true">|</span> <span lang="ur">اردو</span>
        </button>
      </div>
    </div>
  </div>

  <header class="site-header">
    <nav class="navbar navbar-expand-lg" aria-label="Main navigation">
      <div class="container">
        <a class="navbar-brand" href="{{ route('parent.dashboard') }}" aria-label="Hamdam Child Health Alliance dashboard">
          <svg class="brand-mark" viewBox="0 0 64 64" aria-hidden="true">
            <path d="M32 5 52 13v18c0 14-9 23-20 28C21 54 12 45 12 31V13Z" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linejoin="round" />
            <path d="M21 37c0-7 4.9-12 11-12s11 5 11 12" fill="none" stroke="#6B8F71" stroke-width="3" stroke-linecap="round" />
            <circle cx="32" cy="30" r="4.2" fill="#B5793A" />
            <path d="M19 44c3.2-4.6 7.9-7 13-7s9.8 2.4 13 7" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" />
          </svg>
          <span>
            <span class="brand-name">Hamdam</span>
            <span class="brand-sub">Child Health Alliance</span>
          </span>
        </a>

        <div class="header-actions order-lg-3">
            <a
                class="btn btn-sm btn-outline-primary"
                href="{{ route('parent.dashboard') }}#notifications"
                aria-label="View appointment reminders"
            >
                <i class="bi bi-bell" aria-hidden="true"></i> Notifications
                @if ($unreadNotificationsCount > 0)
                    <span class="badge text-bg-danger ms-1">{{ $unreadNotificationsCount }}</span>
                @endif
            </a>

          <div class="auth-group">
            <a class="btn btn-sm btn-primary" href="{{ route('parent.dashboard') }}">
              <i class="bi bi-speedometer2" aria-hidden="true"></i> Dashboard
            </a>
            <div class="dropdown user-menu">
              <button class="dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="avatar" aria-hidden="true">{{ $initials }}</span>
                <span class="d-none d-xl-inline">{{ $user->name }}</span>
                <span class="visually-hidden">Open account menu</span>
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li>
                  <h2 class="dropdown-header h6 mb-0">{{ $user->name }}
                    <span class="d-block small fw-normal">Parent account</span>
                  </h2>
                </li>
                <li><a class="dropdown-item" href="{{ route('parent.dashboard') }}"><i class="bi bi-speedometer2" aria-hidden="true"></i> Dashboard</a></li>
                <li><a class="dropdown-item" href="{{ $profileUrl }}"><i class="bi bi-person" aria-hidden="true"></i> My Profile</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                  <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Logout</button>
                  </form>
                </li>
              </ul>
            </div>
          </div>

          <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu"
            aria-controls="mobileMenu" aria-label="Open menu">
            <i class="bi bi-list" aria-hidden="true"></i>
          </button>
        </div>

        <div class="collapse navbar-collapse order-lg-2" id="desktopNav">
          <ul class="navbar-nav mx-lg-auto gap-lg-1">
            <li class="nav-item"><a class="nav-link" href="{{ route('home') }}" data-nav-link>Home</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('find-hospital') }}" data-nav-link>Find a Hospital</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('parent.schedule') }}" data-nav-link>Schedule</a></li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('parent.appointment-requests.index') }}">My Requests</a>
            </li>
            <li class="nav-item"><a class="nav-link" href="{{ route('hospitals') }}" data-nav-link>For Hospitals</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('donate') }}" data-nav-link>Support Us</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('about') }}" data-nav-link>About</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <div class="offcanvas offcanvas-end" tabindex="-1" id="mobileMenu" aria-labelledby="mobileMenuLabel">
    <div class="offcanvas-header">
      <h2 class="offcanvas-title h5" id="mobileMenuLabel">Menu</h2>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close menu"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column">
      <nav aria-label="Mobile navigation">
        <ul class="nav flex-column mb-3">
          <li><a class="nav-link" href="{{ route('home') }}">Home</a></li>
          <li><a class="nav-link" href="{{ route('find-hospital') }}">Find a Hospital</a></li>
          <li><a class="nav-link" href="{{ route('parent.schedule') }}">Vaccination Schedule</a></li>
          <li><a class="nav-link" href="{{ route('parent.appointment-requests.index') }}">My Requests</a></li>
          <li><a class="nav-link" href="{{ route('hospitals') }}">For Hospitals</a></li>
          <li><a class="nav-link" href="{{ route('donate') }}">Support Us</a></li>
          <li><a class="nav-link" href="{{ route('about') }}">About</a></li>
        </ul>
      </nav>
      <div class="mt-auto">
        <div class="auth-group mb-2">
        <a class="btn btn-outline-primary" href="{{ route('parent.dashboard') }}#notifications">
            <i class="bi bi-bell" aria-hidden="true"></i> Notifications
            @if ($unreadNotificationsCount > 0)
                <span class="badge text-bg-danger">{{ $unreadNotificationsCount }}</span>
            @endif
        </a>          <a class="btn btn-primary" href="{{ route('parent.dashboard') }}"><i class="bi bi-speedometer2" aria-hidden="true"></i> Dashboard</a>
          <a class="btn btn-outline-primary" href="{{ $profileUrl }}"><i class="bi bi-person" aria-hidden="true"></i> My Profile</a>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-primary w-100">Logout</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <main id="main">
    @yield('parentContent')
  </main>

  <footer class="site-footer">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4">
          <a class="navbar-brand mb-3" href="{{ route('parent.dashboard') }}" aria-label="Hamdam Child Health Alliance dashboard">
            <svg class="brand-mark" viewBox="0 0 64 64" aria-hidden="true">
              <path d="M32 5 52 13v18c0 14-9 23-20 28C21 54 12 45 12 31V13Z" fill="none" stroke="#E8E3D8" stroke-width="3.5" stroke-linejoin="round" />
              <path d="M21 37c0-7 4.9-12 11-12s11 5 11 12" fill="none" stroke="#9FC0A4" stroke-width="3" stroke-linecap="round" />
              <circle cx="32" cy="30" r="4.2" fill="#D49A57" />
              <path d="M19 44c3.2-4.6 7.9-7 13-7s9.8 2.4 13 7" fill="none" stroke="#E8E3D8" stroke-width="3" stroke-linecap="round" />
            </svg>
            <span>
              <span class="brand-name">Hamdam</span>
              <span class="brand-sub">Child Health Alliance</span>
            </span>
          </a>
          <p>Connecting families in Karachi with vaccination services, partner hospitals, and neighbourhood support.</p>
        </div>
        <div class="col-6 col-lg-2">
          <h2 class="footer-heading">Explore</h2>
          <ul class="footer-links">
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('find-hospital') }}">Find a Hospital</a></li>
            <li><a href="{{ route('parent.schedule') }}">Schedule</a></li>
            <li><a href="{{ route('about') }}">About</a></li>
          </ul>
        </div>
        <div class="col-6 col-lg-2">
          <h2 class="footer-heading">Work with us</h2>
          <ul class="footer-links">
            <li><a href="{{ route('hospitals') }}">For Hospitals</a></li>
            <li><a href="{{ route('donate') }}">Support Us</a></li>
          </ul>
        </div>
        <div class="col-lg-4">
          <h2 class="footer-heading">Contact</h2>
          <ul class="footer-links">
            <li><i class="bi bi-telephone" aria-hidden="true"></i> <a href="tel:+923000000000">+92 300 0000000</a></li>
            <li><i class="bi bi-envelope" aria-hidden="true"></i> <a href="mailto:hello@example.org">hello@example.org</a></li>
          </ul>
          <div class="footer-auth-links mb-3">
            <span class="text-white-50">Account:</span>
            <a href="{{ route('parent.dashboard') }}">Dashboard</a>
            <a href="{{ $profileUrl }}">My Profile</a>
          </div>
          <div class="footer-social" aria-label="Social media">
            <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" aria-label="Facebook (opens in a new tab)"><i class="bi bi-facebook" aria-hidden="true"></i></a>
            <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram (opens in a new tab)"><i class="bi bi-instagram" aria-hidden="true"></i></a>
            <a href="https://www.linkedin.com/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn (opens in a new tab)"><i class="bi bi-linkedin" aria-hidden="true"></i></a>
          </div>
        </div>
      </div>
      <div class="footer-meta d-flex flex-column flex-md-row justify-content-between gap-2">
        <p class="mb-0">&copy; <span data-current-year>{{ date('Y') }}</span> Hamdam Child Health Alliance. All rights reserved.</p>
        <p class="mb-0">Supporting healthier futures for children across Karachi.</p>
      </div>
    </div>
  </footer>
</body>

</html>
