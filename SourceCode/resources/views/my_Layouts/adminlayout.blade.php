<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width,initial-scale=1">

  <!-- theme meta -->
  <meta name="theme-name" content="quixlab" />

  <title>Dashboard | Administrator</title>
  <!-- Favicon icon -->
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('admin/images/favicon.png') }}">
  <!-- Pignose Calender -->
  <link href=" {{ asset('admin/plugins/pg-calendar/css/pignose.calendar.min.css') }}" rel="stylesheet">
  <!-- Chartist -->
  <link rel="stylesheet" href=" {{ asset('admin/plugins/chartist/css/chartist.min.css') }}">
  <link rel="stylesheet" href=" {{ asset('admin/plugins/chartist-plugin-tooltips/css/chartist-plugin-tooltip.css') }}">
  <!-- Custom Stylesheet -->
  <link href=" {{ asset('admin/plugins/bootstrap-5.3.3/dist/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href=" {{ asset('admin/css/bootstrap5-compat.css') }}" rel="stylesheet">
  <link href=" {{ asset('admin/css/style.css') }}" rel="stylesheet">
  <link href=" {{ asset('admin/css/admin.css') }}" rel="stylesheet">
  <link href=" {{ asset('admin/css/sidebar.css') }}" rel="stylesheet">

</head>

<body class="admin-project">

  <!--*******************
        Preloader start
    ********************-->
  <div id="preloader">
    <div class="loader">
      <svg class="circular" viewBox="25 25 50 50">
        <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="3" stroke-miterlimit="10" />
      </svg>
    </div>
  </div>
  <!--*******************
        Preloader end
    ********************-->


  <!--**********************************
        Main wrapper start
    ***********************************-->
  <div id="main-wrapper">

    <!--**********************************
            Nav header start
        ***********************************-->
    <div class="nav-header">
      <div class="brand-logo">
        <a href="{{ route('admin.dashboard') }}" style="color: whitesmoke; font-size: 26px; text-decoration: none; font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;">
          <b class="logo-abbr" style="font-size: 24px;">
            <!-- <img src="{{ asset('admin/images/logo.png') }}" alt=""> --> A.
          </b>
          <span class="logo-compact" style="font-weight: bold; font-size: 24px;">
            <!-- <img src="./images/logo-compact.png" alt=""> --> Administrator
          </span>
          <span class="brand-title" style="font-weight: bold; font-size: 24px;">
            <!-- <img src="{{ asset('admin/images/logo-text.png') }}" alt=""> --> Administrator
          </span>
        </a>
      </div>
    </div>
    <!--**********************************
            Nav header end
        ***********************************-->

    <!--**********************************
            Header start
        ***********************************-->
    <div class="header admin-header">
      <div class="header-content clearfix">
        <button id="admin-menu-toggle" class="nav-control mobile-sidebar-toggle admin-menu-toggle" type="button"
          aria-controls="menu" aria-expanded="false" aria-label="Open navigation menu">
          <span class="hamburger" aria-hidden="true"><span class="toggle-icon admin-hamburger"><span class="admin-hamburger-line"></span><span class="admin-hamburger-line"></span><span class="admin-hamburger-line"></span></span></span>
        </button>
        <details class="admin-profile">
          <summary class="admin-profile-trigger" aria-label="Open admin menu">
            <img src="{{ asset('admin/images/user/1.jpg') }}" alt="Admin profile picture" class="admin-profile-pic">
            <span class="admin-profile-name">{{ auth()->user()->name }}</span>
            <i class="fa fa-angle-down admin-profile-caret" aria-hidden="true"></i>
          </summary>
          <div class="admin-profile-dropdown">
            <div class="admin-profile-info">
              <span class="admin-profile-label">Signed in as</span>
              <span class="admin-profile-email">{{ auth()->user()->email }}</span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="admin-logout"><i class="fa fa-sign-out" aria-hidden="true"></i> Logout</button>
            </form>
          </div>
        </details>
      </div>
    </div>
    <!--**********************************
            Header end
        ***********************************-->

    <!--**********************************
            Sidebar start
        ***********************************-->
    <div class="nk-sidebar">
      <div class="nk-nav-scroll">
        <ul class="metismenu" id="menu">
          <li class="nav-item active">
            <a href="{{ route('admin.dashboard') }}" class="active" aria-current="page"><i class="icon-speedometer menu-icon"></i><span class="nav-text">Dashboard</span></a>
          </li>
          <li class="nav-group">
            <a class="has-arrow nav-group-toggle" href="#" aria-expanded="false" aria-controls="nav-sub-children"><i class="fa fa-users menu-icon"></i><span class="nav-text">Children &amp; Parents</span></a>
            <ul class="nav-sub collapse" id="nav-sub-children" aria-expanded="false">
              <li class="nav-sub-title" aria-hidden="true">Children &amp; Parents</li>
              <li><a href="{{ route('admin.children.index') }}">Child Profiles</a></li>
              <li><a href="{{ route('admin.parents.index') }}">Parent Details</a></li>
            </ul>
          </li>
          <li class="nav-group">
            <a class="has-arrow nav-group-toggle" href="#" aria-expanded="false" aria-controls="nav-sub-appointments"><i class="fa fa-calendar-check-o menu-icon"></i><span class="nav-text">Appointments</span></a>
            <ul class="nav-sub collapse" id="nav-sub-appointments" aria-expanded="false">
              <li class="nav-sub-title" aria-hidden="true">Appointments</li>

              <li><a href="{{ route('admin.requests') }}">Review Requests</a></li>
              <li><a href="{{ route('admin.bookings.index') }}">Booking Details</a></li>
              <li><a href="{{ route('admin.bookings.create') }}">New Booking</a></li>
            </ul>
          </li>
          <li class="nav-group">
            <a class="has-arrow nav-group-toggle" href="#" aria-expanded="false" aria-controls="nav-sub-vaccination"><i class="fa fa-medkit menu-icon"></i><span class="nav-text">Vaccination</span></a>
            <ul class="nav-sub collapse" id="nav-sub-vaccination" aria-expanded="false">
              <li class="nav-sub-title" aria-hidden="true">Vaccination</li>
              <li><a href="{{ route('admin.vaccination-records.index') }}">Vaccination Records</a></li>
              <li><a href="{{ route('admin.vaccine-inventory') }}">Vaccine Inventory</a></li>
            </ul>
          </li>
          <li class="nav-group">
            <a class="has-arrow nav-group-toggle" href="#" aria-expanded="false" aria-controls="nav-sub-hospitals"><i class="fa fa-hospital-o menu-icon"></i><span class="nav-text">Hospitals</span></a>
            <ul class="nav-sub collapse" id="nav-sub-hospitals" aria-expanded="false">
              <li class="nav-sub-title" aria-hidden="true">Hospitals</li>
              <li><a href="{{ route('admin.hospitals.index') }}">Hospital Details</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
    <!--**********************************
            Sidebar end
        ***********************************-->

    <button class="sidebar-backdrop" type="button" aria-label="Close navigation menu"></button>

    <!--**********************************
            Content body start
        ***********************************-->


        @yield('adminContent')

    <!--**********************************
            Content body end
        ***********************************-->


    <!--**********************************
            Footer start
        ***********************************-->
    <div class="footer">
      <div class="copyright">
        <p>Copyright &copy; Designed & Developed by <a href="https://themeforest.net/user/quixlab">Quixlab</a> 2018</p>
      </div>
    </div>
    <!--**********************************
            Footer end
        ***********************************-->
  </div>
  <!--**********************************
        Main wrapper end
    ***********************************-->

  <!--**********************************
        Scripts
    ***********************************-->
  <script src="{{ asset('admin/plugins/common/common-bs5.min.js') }}"></script>
  <script src="{{ asset('admin/plugins/bootstrap-5.3.3/dist/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('admin/js/custom.min.js') }}"></script>
  <script src="{{ asset('admin/js/sidebar.js') }}"></script>
  <script src="{{ asset('admin/js/settings.js') }}"></script>
  <script src="{{ asset('admin/js/gleek.js') }}"></script>
  <script src="{{ asset('admin/js/styleSwitcher.js') }}"></script>



</body>

</html>
