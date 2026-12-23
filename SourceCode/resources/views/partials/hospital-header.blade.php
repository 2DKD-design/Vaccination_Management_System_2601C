 <div class="site-topbar">
   <div class="container topbar-inner">
     <div class="topbar-items">
       <a href="tel:+923000000000"><i class="bi bi-telephone" aria-hidden="true"></i> Helpline: +92 300 0000000</a>
       <a class="d-none d-sm-inline-flex" href="mailto:partners@example.org"><i class="bi bi-envelope"
           aria-hidden="true"></i> partners@example.org</a>
     </div>
     <div class="topbar-items">
       <a class="d-none d-md-inline-flex" href="{{ route('login.hospital') }}"><i class="bi bi-box-arrow-in-right"
           aria-hidden="true"></i> Hospital sign in</a>
       <span class="d-none d-md-inline">Karachi, Pakistan</span>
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
         <div class="dropdown notification-menu" data-auth-visible="logged-in">
           <button class="dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false"
             aria-label="Notifications, 2 unread">
             <i class="bi bi-bell" aria-hidden="true"></i>
             <span class="badge rounded-pill text-bg-danger">2<span class="visually-hidden"> unread
                 notifications</span></span>
           </button>
           <ul class="dropdown-menu dropdown-menu-end">
             <li>
               <h2 class="dropdown-header h6 mb-0">Notifications<span class="d-block small fw-normal">2 new updates for
                   your family</span></h2>
             </li>
             <li>
               <a class="dropdown-item" href="dashboard.html#vaccination-report-status">
                 <i class="bi bi-file-earmark-check" aria-hidden="true"></i> <strong>Report available</strong>
                 <span class="d-block small text-muted">BCG report for Ayesha Khan (age 2) is ready to view.</span>
               </a>
             </li>
             <li>
               <a class="dropdown-item" href="{{ route('schedule') }}#child-muhammad-ali">
                 <i class="bi bi-calendar-event" aria-hidden="true"></i> <strong>Upcoming vaccination</strong>
                 <span class="d-block small text-muted">PCV appointment · Muhammad Ali (age 4) · 5 Jan 2027,
                   Afternoon</span>
               </a>
             </li>
             <li>
               <hr class="dropdown-divider">
             </li>
             <li><a class="dropdown-item" href="dashboard.html#notifications">View all notifications</a></li>
           </ul>
         </div>
         <div class="auth-group" data-auth-visible="logged-out">
           <a class="btn btn-sm btn-outline-primary d-none d-xl-inline-flex" href="{{ route('login.hospital') }}">
             <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Hospital sign in
           </a>
           <a class="btn btn-sm btn-primary" href="{{ route('register.hospital') }}#apply">
             <i class="bi bi-building-add" aria-hidden="true"></i> Register facility
           </a>
         </div>
         <div class="auth-group" data-auth-visible="logged-in">
           <a class="btn btn-sm btn-primary" href="dashboard.html" data-auth-link="dashboard">
             <i class="bi bi-speedometer2" aria-hidden="true"></i> Dashboard
           </a>
           <div class="dropdown user-menu">
             <button class="dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
               <span class="avatar" aria-hidden="true">AK</span>
               <span class="d-none d-xl-inline">Ayesha Khan</span>
               <span class="visually-hidden">Open account menu</span>
             </button>
             <ul class="dropdown-menu dropdown-menu-end">
               <li>
                 <h2 class="dropdown-header h6 mb-0">Ayesha Khan
                   <span class="d-block small fw-normal">Parent account</span>
                 </h2>
               </li>
               <li><a class="dropdown-item" href="dashboard.html" data-auth-link="dashboard"><i
                     class="bi bi-speedometer2" aria-hidden="true"></i> Dashboard</a></li>
               <li><a class="dropdown-item" href="profile.html"><i class="bi bi-person" aria-hidden="true"></i> My
                   Profile</a></li>
               <li>
                 <hr class="dropdown-divider">
               </li>
               <li><a class="dropdown-item" href="#logout-url" data-auth-link="logout"><i
                     class="bi bi-box-arrow-right" aria-hidden="true"></i> Logout</a></li>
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
           <li class="nav-item"><a class="nav-link" href="{{ route('schedule') }}" data-nav-link>Schedule</a></li>
           <li class="nav-item"><a class="nav-link" href="{{ route('hospitals') }}" data-nav-link aria-current="page">For
               Hospitals</a></li>
           <li class="nav-item"><a class="nav-link" href="{{ route('donate') }}" data-nav-link>Support Us</a></li>
           <li class="nav-item"><a class="nav-link" href="{{ route('about') }}" data-nav-link>About</a></li>
         </ul>
       </div>
     </div>
   </nav>
 </header>
