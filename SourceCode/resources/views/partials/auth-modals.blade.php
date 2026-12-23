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
        <li><a class="nav-link" href="{{ route('hospitals') }}">For Hospitals</a></li>
        <li><a class="nav-link" href="{{ route('donate') }}">Support Us</a></li>
        <li><a class="nav-link" href="{{ route('about') }}">About</a></li>
      </ul>
    </nav>
    <div class="mt-auto">
      <div class="auth-group mb-2">
        <a class="btn btn-outline-primary" href="{{ route('login.parent') }}" data-bs-toggle="modal"
          data-bs-target="#loginChoiceModal" aria-haspopup="dialog">Login</a>
        <a class="btn btn-primary" href="{{ route('register.parent') }}" data-bs-toggle="modal"
          data-bs-target="#registerChoiceModal" aria-haspopup="dialog">Register</a>
      </div>
      <a class="btn btn-accent w-100" href="{{ route('find-hospital') }}">
        <i class="bi bi-geo-alt" aria-hidden="true"></i> Find a Vaccination Point
      </a>
    </div>
  </div>
</div>

<div class="modal fade" id="loginChoiceModal" tabindex="-1" aria-labelledby="loginChoiceTitle" aria-hidden="true">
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

<div class="modal fade" id="registerChoiceModal" tabindex="-1" aria-labelledby="registerChoiceTitle" aria-hidden="true">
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
