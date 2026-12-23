<x-auth-layout portal="parent" title="Parent Login">
    <section class="page-header">
        <div class="container">
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Parent login</li>
                </ol>
            </nav>
            <span class="eyebrow">Parent account</span>
            <h1>Welcome back</h1>
            <p class="lead">Sign in to manage your family's vaccination reminders and saved hospitals.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-stretch">
                <div class="col-lg-6">
                    <div class="auth-panel h-100">
                        <div class="d-flex align-items-start justify-content-between gap-3 mb-4">
                            <div>
                                <p class="auth-panel-label mb-1">
                                    <i class="bi bi-person-heart" aria-hidden="true"></i> Parent / guardian
                                </p>
                                <h2 class="h3 mb-1">Sign in to your account</h2>
                                <p class="text-muted mb-0 small">Use the email address you registered with.</p>
                            </div>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <input type="hidden" name="portal" value="parent">

                            <div class="mb-3">
                                <label class="form-label" for="loginEmail">Email address <span class="text-danger">*</span></label>
                                <input
                                    class="form-control"
                                    id="loginEmail"
                                    name="email"
                                    type="email"
                                    value="{{ old('email') }}"
                                    autocomplete="username"
                                    placeholder="you@example.org"
                                    required
                                    autofocus
                                >
                            </div>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-baseline gap-2">
                                    <label class="form-label mb-0" for="loginPassword">Password <span class="text-danger">*</span></label>
                                    <a class="small link-quiet" href="#" aria-disabled="true" tabindex="-1" title="Coming soon">Forgot password?</a>
                                </div>
                                <input
                                    class="form-control mt-2"
                                    id="loginPassword"
                                    name="password"
                                    type="password"
                                    autocomplete="current-password"
                                    required
                                >
                            </div>

                            <div class="mb-4 form-check">
                                <input class="form-check-input" id="rememberMe" name="remember" type="checkbox">
                                <label class="form-check-label" for="rememberMe">Remember me on this device</label>
                            </div>

                            <button class="btn btn-primary w-100 mb-3" type="submit">
                                <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Sign in
                            </button>

                            <p class="small text-muted text-center mb-0">
                                Don't have an account?
                                <a href="{{ route('register.parent') }}">Create a parent account</a>
                            </p>
                        </form>

                        <hr class="my-4">
                        <p class="small text-muted mb-0">
                            <i class="bi bi-shield-check text-primary" aria-hidden="true"></i>
                            Your details are handled with care.
                        </p>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="auth-aside h-100">
                        <span class="eyebrow">For families</span>
                        <h2 class="h3">Keep track of what matters</h2>
                        <p class="text-muted">A parent account helps you stay on top of your child's vaccination journey across Karachi.</p>
                        <ul class="auth-feature-list">
                            <li>
                                <span class="auth-feature-icon"><i class="bi bi-calendar2-check" aria-hidden="true"></i></span>
                                <span><strong>Personal reminders.</strong> <span class="text-muted">See upcoming doses and mark them when they're done.</span></span>
                            </li>
                            <li>
                                <span class="auth-feature-icon"><i class="bi bi-geo-alt" aria-hidden="true"></i></span>
                                <span><strong>Saved hospitals.</strong> <span class="text-muted">Keep your preferred partner hospitals close at hand.</span></span>
                            </li>
                            <li>
                                <span class="auth-feature-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
                                <span><strong>Parent Circle links.</strong> <span class="text-muted">Find neighbourhood support from other families.</span></span>
                            </li>
                        </ul>

                        <div class="auth-alt-card mt-4">
                            <div class="d-flex gap-3 align-items-start">
                                <div class="icon-badge icon-badge--sage flex-shrink-0"><i class="bi bi-hospital" aria-hidden="true"></i></div>
                                <div>
                                    <h3 class="h5 mb-1">Are you a hospital partner?</h3>
                                    <p class="small text-muted mb-2">Hospital and clinic staff use a separate portal to manage their listing and appointments.</p>
                                    <a class="btn btn-outline-primary btn-sm" href="{{ route('login.hospital') }}">
                                        Go to hospital sign in <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-auth-layout>
