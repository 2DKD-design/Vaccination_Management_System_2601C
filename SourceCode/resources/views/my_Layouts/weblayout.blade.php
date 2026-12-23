<!doctype html>
<html lang="en" data-auth="{{ auth()->check() ? 'logged-in' : 'logged-out' }}">

<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <title>Hamdam Child Health Alliance | Find a vaccination point in Karachi</title>
 <meta name="description" content="A Karachi coordination platform that connects parents with partner hospitals, helps families understand the vaccination schedule, and links neighbourhood Parent Circles.">
 <meta property="og:title" content="Hamdam Child Health Alliance">
 <meta property="og:description" content="Helping every child in Karachi get vaccinated on time. Connect with partner hospitals and neighbourhood support.">
 <meta property="og:type" content="website">
 <meta property="og:image" content="assets/svg/og-placeholder.svg">
 <meta name="theme-color" content="#1F4E5F">
 <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%231F4E5F'/%3E%3Cpath d='M32 12 50 19v15c0 12-8 20-18 24-10-4-18-12-18-24V19Z' fill='none' stroke='%23F7F3EC' stroke-width='3' stroke-linejoin='round'/%3E%3Ccircle cx='32' cy='30' r='4' fill='%23B5793A'/%3E%3Cpath d='M22 41c2.6-3.7 6.4-5.6 10-5.6s7.4 1.9 10 5.6' fill='none' stroke='%23F7F3EC' stroke-width='3' stroke-linecap='round'/%3E%3C/svg%3E">
 <link rel="preconnect" href="https://fonts.googleapis.com">
 <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
 <link href="https://fonts.googleapis.com/css2?family=Lora:wght@500;600;700&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
 <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
 <link href="{{ asset('website/assets/css/styles.css')}}" rel="stylesheet">
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous" defer></script>
 <script src="{{ asset('website/assets/js/main.js') }}" defer></script>
 <script src="{{ asset('website/assets/js/forms.js') }}" defer></script>
</head>

<body>
  <a class="skip-link" href="#main">Skip to main content</a>

  <div class="site-topbar">
    <div class="container topbar-inner">
      <div class="topbar-items">
        <a href="tel:+923000000000"><i class="bi bi-telephone" aria-hidden="true"></i> Helpline: +92 300 0000000</a>
        <a class="d-none d-sm-inline-flex" href="mailto:hello@example.org"><i class="bi bi-envelope"
            aria-hidden="true"></i> hello@example.org</a>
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
        <a class="navbar-brand" href="{{ route('home') }}" aria-label="Hamdam Child Health Alliance home">
          <svg class="brand-mark" viewBox="0 0 64 64" aria-hidden="true">
            <path d="M32 5 52 13v18c0 14-9 23-20 28C21 54 12 45 12 31V13Z" fill="none" stroke="currentColor"
              stroke-width="3.5" stroke-linejoin="round" />
            <path d="M21 37c0-7 4.9-12 11-12s11 5 11 12" fill="none" stroke="#6B8F71" stroke-width="3"
              stroke-linecap="round" />
            <circle cx="32" cy="30" r="4.2" fill="#B5793A" />
            <path d="M19 44c3.2-4.6 7.9-7 13-7s9.8 2.4 13 7" fill="none" stroke="currentColor" stroke-width="3"
              stroke-linecap="round" />
          </svg>
          <span>
            <span class="brand-name">Hamdam</span>
            <span class="brand-sub">Child Health Alliance</span>
          </span>
        </a>

        <div class="header-actions order-lg-3">
        @auth
            @if (auth()->user()->role === \App\Models\User::ROLE_PARENT)
                <a
                    class="btn btn-sm btn-outline-primary"
                    href="{{ route('parent.dashboard') }}#notifications"
                    aria-label="View appointment reminders"
                >
                    <i class="bi bi-bell" aria-hidden="true"></i> Notifications
                </a>
            @endif
        @endauth
          <div class="auth-group" data-auth-visible="logged-out">
            <a class="btn btn-sm btn-outline-primary" href="{{ route('login.parent') }}" data-auth-link="login"
              data-bs-toggle="modal" data-bs-target="#loginChoiceModal" aria-haspopup="dialog">Login</a>
            <a class="btn btn-sm btn-primary" href="{{ route('register.parent') }}" data-auth-link="register" data-bs-toggle="modal"
              data-bs-target="#registerChoiceModal" aria-haspopup="dialog">Register</a>
          </div>
          @auth
                @php
                    $user = auth()->user();
                    $initials = \Illuminate\Support\Str::of($user->name)
                        ->explode(' ')
                        ->filter()
                        ->take(2)
                        ->map(fn ($part) => \Illuminate\Support\Str::substr($part, 0, 1))
                        ->implode('');
                    $profileUrl = \Illuminate\Support\Facades\Route::has('parent.profile')
                        ? route('parent.profile')
                        : '#';
                @endphp

                <div class="auth-group">
                    <a class="btn btn-sm btn-primary" href="{{ route('dashboard') }}">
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
                                    <span class="d-block small fw-normal">{{ ucfirst($user->role) }} account</span>
                                </h2>
                            </li>
                            <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a></li>
                            @if ($user->role === \App\Models\User::ROLE_PARENT)
                                <li><a class="dropdown-item" href="{{ $profileUrl }}">My Profile</a></li>
                            @endif

                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item" type="submit">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            @endauth
          <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu"
            aria-controls="mobileMenu" aria-label="Open menu">
            <i class="bi bi-list" aria-hidden="true"></i>
          </button>
        </div>

        <div class="collapse navbar-collapse order-lg-2" id="desktopNav">
          <ul class="navbar-nav mx-lg-auto gap-lg-1">
            <li class="nav-item"><a class="nav-link" href="{{ route('home') }}" data-nav-link>Home</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('find-hospital') }}" data-nav-link>Find a Hospital</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('schedule') }}" data-nav-link>Schedule</a></li>
            @auth
                @if ($user->role === \App\Models\User::ROLE_PARENT)
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('parent.appointment-requests.index') }}" data-nav-link>
                            My Requests
                        </a>
                    </li>
                @endif
            @endauth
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
          <li><a class="nav-link" href="{{ route('schedule') }}">Vaccination Schedule</a></li>
          <li><a class="nav-link" href="{{ route('parent.appointment-requests.index') }}">My Requests</a></li>
          <li><a class="nav-link" href="{{ route('hospitals') }}">For Hospitals</a></li>
          <li><a class="nav-link" href="{{ route('donate') }}">Support Us</a></li>
          <li><a class="nav-link" href="{{ route('about') }}">About</a></li>
        </ul>
      </nav>
      <div class="mt-auto">
        <div class="auth-group mb-2" data-auth-visible="logged-out">
          <a class="btn btn-outline-primary" href="{{ route('login.parent') }}" data-auth-link="login" data-bs-toggle="modal"
            data-bs-target="#loginChoiceModal" aria-haspopup="dialog">Login</a>
          <a class="btn btn-primary" href="{{ route('register.parent') }}" data-auth-link="register" data-bs-toggle="modal"
            data-bs-target="#registerChoiceModal" aria-haspopup="dialog">Register</a>
        </div>
        @auth
            <div class="auth-group mb-2">
                <a class="btn btn-outline-primary" href="{{ route('parent.dashboard') }}#notifications">
                    <i class="bi bi-bell" aria-hidden="true"></i> Notifications
                </a>
                <a class="btn btn-primary" href="{{ route('dashboard') }}">
                    <i class="bi bi-speedometer2" aria-hidden="true"></i> Dashboard
                </a>
                <a class="btn btn-outline-primary" href="{{ $profileUrl }}">
                    <i class="bi bi-person" aria-hidden="true"></i> My Profile
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary w-100">Logout</button>
                </form>
            </div>
        @endauth
        <a class="btn btn-accent w-100" href="{{ route('find-hospital') }}">
          <i class="bi bi-geo-alt" aria-hidden="true"></i> Find a Vaccination Point
        </a>
        <p class="small text-muted mt-3 mb-0">Helpline: +92 300 0000000</p>
      </div>
    </div>
  </div>

  <div class="modal fade" id="loginChoiceModal" tabindex="-1" aria-labelledby="loginChoiceTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h2 class="modal-title fs-5" id="loginChoiceTitle">Sign-in as:</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p>Choose your account type.</p>
          <div class="d-grid gap-2">
            <a class="btn btn-primary" href="{{ route('login.parent') }}">
              <i class="bi bi-person" aria-hidden="true"></i> Parent / guardian
            </a>
            <a class="btn btn-outline-primary" href="{{ route('login.hospital') }}">
              <i class="bi bi-hospital" aria-hidden="true"></i> Hospital
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="registerChoiceModal" tabindex="-1" aria-labelledby="registerChoiceTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h2 class="modal-title fs-5" id="registerChoiceTitle">Register as:</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p>Choose the type of account you'd like to create.</p>
          <div class="d-grid gap-2">
            <a class="btn btn-primary" href="{{ route('register.parent') }}">
              <i class="bi bi-person-plus" aria-hidden="true"></i> Parent / guardian
            </a>
            <a class="btn btn-outline-primary" href="{{ route('register.hospital') }}#apply">
              <i class="bi bi-hospital" aria-hidden="true"></i> Hospital / clinic
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  @yield('webContent')

  <footer class="site-footer">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4">
          <a class="navbar-brand mb-3" href="{{ route('home') }}" aria-label="Hamdam Child Health Alliance home">
            <img src="{{ asset('website/assets/svg/logo-white.svg') }}" alt="Hamdam Child Health Alliance" width="210" height="47">
          </a>
          <p class="small">A Karachi-based coordination and access platform connecting families with partner hospitals
            and neighbourhood Parent Circles.</p>
          <p class="small mb-1"><i class="bi bi-telephone me-1" aria-hidden="true"></i> <a
              href="tel:+923000000000">+92 300 0000000</a></p>
          <p class="small"><i class="bi bi-envelope me-1" aria-hidden="true"></i> <a
              href="mailto:hello@example.org">hello@example.org</a></p>
        </div>
        <div class="col-6 col-lg-2">
          <h2 class="footer-heading">Parents</h2>
          <ul class="footer-links">
            <li><a href="{{ route('find-hospital') }}">Find a hospital</a></li>
            <li><a href="{{ route('schedule') }}">Vaccination schedule</a></li>
            <li><a href="book-appointment.html">Book an appointment</a></li>
            <li><a href="{{ route('donate') }}">Support us</a></li>
          </ul>
        </div>
        <div class="col-6 col-lg-2">
          <h2 class="footer-heading">Partners</h2>
          <ul class="footer-links">
            <li><a href="{{ route('hospitals') }}">For hospitals</a></li>
            <li><a href="{{ route('register.hospital') }}#apply">Join the network</a></li>
            <li><a href="{{ route('about') }}">About HCHA</a></li>
            <li><a href="{{ route('about') }}#contact">Contact</a></li>
          </ul>
        </div>
        <div class="col-lg-4">
          <h2 class="footer-heading">Account</h2>
          <div class="footer-auth-links mb-3" data-auth-visible="logged-out">
            <a href="{{ route('login.parent') }}" data-auth-link="login" data-bs-toggle="modal" data-bs-target="#loginChoiceModal"
              aria-haspopup="dialog">Login</a>
            <a href="{{ route('register.parent') }}" data-auth-link="register" data-bs-toggle="modal"
              data-bs-target="#registerChoiceModal" aria-haspopup="dialog">Register</a>
          </div>
          <div class="footer-auth-links mb-3" data-auth-visible="logged-in">
            <a href="dashboard.html" data-auth-link="dashboard">Dashboard</a>
            <a href="profile.html">My Profile</a>
            <a href="#logout-url" data-auth-link="logout">Logout</a>
          </div>
          <p class="small mb-2">Manage your account and preferences.</p>
          <div class="footer-social" aria-label="Social links">
            <a href="#social-facebook" aria-label="Facebook"><i class="bi bi-facebook" aria-hidden="true"></i></a>
            <a href="#social-instagram" aria-label="Instagram"><i class="bi bi-instagram"
                aria-hidden="true"></i></a>
            <a href="#social-linkedin" aria-label="LinkedIn"><i class="bi bi-linkedin" aria-hidden="true"></i></a>
          </div>
        </div>
      </div>
      <div class="footer-meta d-flex flex-wrap justify-content-between gap-2">
        <p class="mb-0">© <span data-current-year>2026</span> Hamdam Child Health Alliance . Registration.</p>
        <p class="mb-0">
          <a href="{{ route('about') }}#privacy">Privacy</a> ·
          <a href="{{ route('about') }}#contact">Contact</a> ·

        </p>
      </div>
    </div>
  </footer>

  <nav class="mobile-action-bar" aria-label="Quick actions">
    <a class="btn btn-outline-primary" href="{{ route('find-hospital') }}"><i class="bi bi-geo-alt" aria-hidden="true"></i>
      Find a Hospital</a>
    <a class="btn btn-accent" href="{{ route('donate') }}"><i class="bi bi-heart" aria-hidden="true"></i> Donate</a>
  </nav>
</body>

</html>
