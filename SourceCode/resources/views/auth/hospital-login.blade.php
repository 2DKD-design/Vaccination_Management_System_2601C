<x-auth-layout portal="hospital" title="Hospital Partner Sign In" bodyClass="page-hospital-auth">
    <section class="page-header page-header--hospital">
        <div class="container">
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('hospitals') }}">For Hospitals</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Hospital sign in</li>
                </ol>
            </nav>
            <span class="eyebrow">Partner portal</span>
            <h1>Hospital partner sign in</h1>
            <p class="lead">A separate portal for partner hospitals and clinics to manage their Hamdam listing.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-stretch">
                <div class="col-lg-6">
                    <div class="auth-panel auth-panel--hospital h-100">
                        <div class="d-flex align-items-start justify-content-between gap-3 mb-4">
                            <div>
                                <p class="auth-panel-label auth-panel-label--hospital mb-1"><i class="bi bi-hospital" aria-hidden="true"></i> Hospital / clinic portal</p>
                                <h2 class="h3 mb-1">Sign in to the partner portal</h2>
                                <p class="text-muted mb-0 small">Use the email address your facility registered with.</p>
                            </div>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <input type="hidden" name="portal" value="hospital">

                            <div class="mb-3">
                                <label class="form-label" for="hospitalId">Work email <span class="text-danger">*</span></label>
                                <input class="form-control" id="hospitalId" name="email" type="email"
                                       value="{{ old('email') }}" autocomplete="username"
                                       placeholder="name@hospital.org" required autofocus>
                            </div>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-baseline gap-2">
                                    <label class="form-label mb-0" for="hospitalPassword">Password <span class="text-danger">*</span></label>
                                    <a class="small link-quiet" href="#" aria-disabled="true" tabindex="-1" title="Coming soon">Forgot password?</a>
                                </div>
                                <input class="form-control mt-2" id="hospitalPassword" name="password" type="password"
                                       autocomplete="current-password" placeholder="Enter your password" required>
                            </div>

                            <div class="mb-4 form-check">
                                <input class="form-check-input" type="checkbox" id="hospitalRemember" name="remember">
                                <label class="form-check-label" for="hospitalRemember">Remember me on this device</label>
                            </div>

                            <button class="btn btn-primary w-100 mb-3" type="submit">
                                <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Sign in to partner portal
                            </button>

                            <p class="small text-muted text-center mb-0">Not a partner yet? <a href="{{ route('register.hospital') }}#apply">Learn how to join the network</a></p>
                        </form>

                        <hr class="my-4">
                        <p class="small text-muted mb-0"><i class="bi bi-shield-check text-primary" aria-hidden="true"></i> Partner access is managed by Hamdam.</p>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="auth-aside auth-aside--hospital h-100">
                        <span class="eyebrow">For partner hospitals</span>
                        <h2 class="h3">Your listing, in your hands</h2>
                        <p class="text-muted">The partner portal gives hospital staff a simple way to keep their public information accurate for families across Karachi.</p>
                        <ul class="auth-feature-list">
                            <li>
                                <span class="auth-feature-icon"><i class="bi bi-card-checklist" aria-hidden="true"></i></span>
                                <span><strong>Manage your listing.</strong> <span class="text-muted">Update vaccines offered, timings, and contact details.</span></span>
                            </li>
                            <li>
                                <span class="auth-feature-icon"><i class="bi bi-calendar2-week" aria-hidden="true"></i></span>
                                <span><strong>Availability at a glance.</strong> <span class="text-muted">Show families when your vaccination point is open.</span></span>
                            </li>
                            <li>
                                <span class="auth-feature-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
                                <span><strong>Reach more families.</strong> <span class="text-muted">Be discoverable to parents searching by area and vaccine.</span></span>
                            </li>
                        </ul>

                        <div class="auth-note mt-4">
                            <p class="small mb-0"><i class="bi bi-info-circle me-1" aria-hidden="true"></i> <strong>Looking for a parent account?</strong> Parents and guardians sign in on the <a href="{{ route('login.parent') }}">parent login page</a>. The hospital portal is separate and intended for partner staff only.</p>
                        </div>

                        <div class="auth-alt-card mt-4">
                            <div class="d-flex gap-3 align-items-start">
                                <div class="icon-badge flex-shrink-0"><i class="bi bi-person-heart" aria-hidden="true"></i></div>
                                <div>
                                    <h3 class="h5 mb-1">Are you a parent or guardian?</h3>
                                    <p class="small text-muted mb-2">Use the parent account to track your child's vaccinations and find nearby hospitals.</p>
                                    <a class="btn btn-outline-primary btn-sm" href="{{ route('login.parent') }}">Go to parent sign in <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-auth-layout>
