<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard | Hospital</title>
  <link href="{{ asset('hospital/plugins/bootstrap-5.3.3/dist/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('hospital/plugins/animate/animate.min.css') }}" rel="stylesheet">
  <link href="{{ asset('hospital/plugins/metismenu/css/metisMenu.min.css') }}" rel="stylesheet">
  <link href="{{ asset('hospital/plugins/bootstrap-select/dist/css/bootstrap-select.min.css') }}" rel="stylesheet">
  <link href="{{ asset('hospital/css/bootstrap5-compat.css') }}" rel="stylesheet">
  <link href="{{ asset('hospital/css/style.css') }}" rel="stylesheet">
  <link href="{{ asset('hospital/css/admin.css') }}" rel="stylesheet">
  <link href="{{ asset('hospital/css/sidebar.css') }}" rel="stylesheet">
  <link href="{{ asset('hospital/css/hospital.css') }}" rel="stylesheet">
</head>

<body class="admin-project hospital-project">
  <div id="preloader">
    <div class="loader"><svg class="circular" viewBox="25 25 50 50">
        <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="3"
          stroke-miterlimit="10" />
      </svg></div>
  </div>
  <div id="main-wrapper">
    <div class="nav-header">
      <div class="brand-logo">
        <a href="{{ route('hospital.dashboard') }}" style="color: whitesmoke; font-size: 26px; text-decoration: none;">
          <b class="logo-abbr" style="font-size: 24px;">H.</b>
          <span class="logo-compact" style="font-weight: bold; font-size: 24px;">Hospital</span>
          <span class="brand-title" style="font-weight: bold; font-size: 24px;">Hospital</span>
        </a>
      </div>
    </div>
    <div class="header admin-header">
      <div class="header-content clearfix">
        <button id="admin-menu-toggle" class="nav-control mobile-sidebar-toggle admin-menu-toggle" type="button"
          aria-controls="menu" aria-expanded="false" aria-label="Open navigation menu">
          <span class="hamburger" aria-hidden="true"><span class="toggle-icon admin-hamburger"><span
                class="admin-hamburger-line"></span><span class="admin-hamburger-line"></span><span
                class="admin-hamburger-line"></span></span></span>
        </button>
        <span class="admin-header-title hp-facility"> {{ auth()->user()->hospital?->name ?? 'Hospital' }}</span>
        <details class="admin-profile">
          <summary class="admin-profile-trigger" aria-label="Open hospital menu">
            <img src="{{ asset('hospital/images/user/2.jpg') }}" alt="Hospital staff profile picture" class="admin-profile-pic">
            <span class="admin-profile-name">{{ auth()->user()->hospital?->name ?? 'Hospital' }}</span>
            <i class="fa fa-angle-down admin-profile-caret" aria-hidden="true"></i>
          </summary>
          <div class="admin-profile-dropdown">
            <div class="admin-profile-info"><span class="admin-profile-label">Signed in as</span><span
                class="admin-profile-email">{{ auth()->user()->email }}</span></div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="admin-logout">
                    <i class="fa fa-sign-out" aria-hidden="true"></i>
                    Logout
                </button>
            </form>
          </div>
        </details>
      </div>
    </div>
    <div class="nk-sidebar">
      <div class="nk-nav-scroll">
        <ul class="metismenu" id="menu">
          <li class="nav-item"><a href="{{ route('hospital.dashboard') }}"><i class="icon-speedometer menu-icon"></i><span
                class="nav-text">Dashboard</span></a></li>
          <li class="nav-item"><a href="{{ route('hospital.bookings') }}"><i class="fa fa-calendar-check-o menu-icon"></i><span class="nav-text">Bookings</span></a></li>
          <li class="nav-group"><a class="has-arrow nav-group-toggle" href="#" aria-expanded="false"
              aria-controls="nav-sub-vaccination"><i class="fa fa-medkit menu-icon"></i><span
                class="nav-text">Vaccination</span></a>
            <ul class="nav-sub collapse" id="nav-sub-vaccination" aria-expanded="false">
              <li class="nav-sub-title" aria-hidden="true">Vaccination</li>
              <li><a href="{{ route('hospital.vaccine-stock') }}">Vaccine stock</a></li>
            </ul>
          </li>
          <li class="nav-group"><a class="has-arrow nav-group-toggle" href="#" aria-expanded="false"
              aria-controls="nav-sub-children"><i class="fa fa-child menu-icon"></i><span
                class="nav-text">Children</span></a>
            <ul class="nav-sub collapse" id="nav-sub-children" aria-expanded="false">
              <li class="nav-sub-title" aria-hidden="true">Children</li>
              <li><a href="{{ route('hospital.children') }}">Children</a></li>
              <li><a href="{{ route('hospital.children.vaccination-records') }}">Vaccination records</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
    <button class="sidebar-backdrop" type="button" aria-label="Close navigation menu"></button>

    @yield('hospitalContent')

    <div class="footer">
      <div class="copyright">
        <p>Hospital portal &middot; Vaccination management study project</p>
      </div>
    </div>
  </div>
  <script src="{{ asset('hospital/plugins/bootstrap-5.3.3/dist/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('hospital/plugins/common/common-bs5.min.js') }}"></script>
  <script src="{{ asset('hospital/js/custom.min.js') }}"></script>
  <script src="{{ asset('hospital/js/sidebar.js') }}"></script>
  <script src="{{ asset('hospital/js/settings.js') }}"></script>
  <script src="{{ asset('hospital/js/gleek.js') }}"></script>
  <script src="{{ asset('hospital/js/vaccination-records.js') }}"></script>
  <script src="{{ asset('hospital/js/vaccine-stock.js') }}"></script>
  <script src="{{ asset('hospital/js/hospital.js') }}"></script>
</body>

</html>
