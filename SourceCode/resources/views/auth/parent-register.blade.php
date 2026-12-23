<x-auth-layout portal="parent" title="Create a Parent Account">
    <section class="page-header">
        <div class="container">
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Create a parent account</li>
                </ol>
            </nav>
            <span class="eyebrow">Parent account</span>
            <h1>Create your account</h1>
            <p class="lead">A free account for parents and guardians in Karachi. Track vaccinations, save hospitals, and get reminders.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-stretch">
                <div class="col-lg-7">
                    <div class="auth-panel h-100">
                        <div class="mb-4">
                            <p class="auth-panel-label mb-1"><i class="bi bi-person-heart" aria-hidden="true"></i> Parent / guardian registration</p>
                            <h2 class="h3 mb-1">Your details</h2>
                            <p class="text-muted mb-0 small">Fields marked with <span class="text-danger">*</span> are required.</p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                Please fix the highlighted fields and try again.
                            </div>
                        @endif

                        <form method="POST" action="{{ route('register.parent.store') }}">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="regName">Full name <span class="text-danger">*</span></label>
                                    <input class="form-control @error('name') is-invalid @enderror" id="regName" name="name" type="text"
                                           value="{{ old('name') }}" autocomplete="name" placeholder="Your name" required>
                                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="regPhone">Phone number <span class="text-danger">*</span></label>
                                    <input class="form-control @error('phone') is-invalid @enderror" id="regPhone" name="phone" type="tel"
                                           value="{{ old('phone') }}" autocomplete="tel" placeholder="+92 3XX XXXXXXX" required>
                                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="regAddress">Address <span class="text-danger">*</span></label>
                                    <input class="form-control @error('address') is-invalid @enderror" id="regAddress" name="address" type="text"
                                           value="{{ old('address') }}" autocomplete="street-address" placeholder="Your full home address" required>
                                    @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="regDistrict">District / area</label>
                                    <select class="form-select @error('district') is-invalid @enderror" id="regDistrict" name="district">
                                        <option value="">Select your district (optional)</option>
                                        @foreach (['Central', 'East', 'South', 'West', 'Korangi', 'Malir', 'Keamari'] as $district)
                                            <option value="{{ $district }}" @selected(old('district') === $district)>{{ $district }}</option>
                                        @endforeach
                                    </select>
                                    @error('district') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="regEmail">Email address <span class="text-danger">*</span></label>
                                    <input class="form-control @error('email') is-invalid @enderror" id="regEmail" name="email" type="email"
                                           value="{{ old('email') }}" autocomplete="email" placeholder="you@example.org" required>
                                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6"></div>

                                <div class="col-md-6">
                                    <label class="form-label" for="regPassword">Create a password <span class="text-danger">*</span></label>
                                    <input class="form-control @error('password') is-invalid @enderror" id="regPassword" name="password" type="password"
                                           autocomplete="new-password" placeholder="At least 8 characters" minlength="8" required>
                                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="regPasswordConfirm">Confirm password <span class="text-danger">*</span></label>
                                    <input class="form-control" id="regPasswordConfirm" name="password_confirmation" type="password"
                                           autocomplete="new-password" placeholder="Re-enter password" minlength="8" required>
                                </div>

                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox" id="regTerms" name="terms" value="1" @checked(old('terms')) required>
                                        <label class="form-check-label" for="regTerms">I agree to the terms and privacy policy. <span class="text-danger">*</span></label>
                                        @error('terms') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="regUpdates" name="updates" value="1" @checked(old('updates'))>
                                        <label class="form-check-label" for="regUpdates">I'd like to receive vaccination reminders and updates.</label>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap align-items-center gap-3 mt-4">
                                <button class="btn btn-primary" type="submit">
                                    <i class="bi bi-person-plus" aria-hidden="true"></i> Create account
                                </button>
                                <span class="small text-muted">Already have an account? <a href="{{ route('login.parent') }}">Sign in</a></span>
                            </div>
                        </form>

                        <hr class="my-4">
                        <p class="small text-muted mb-0">
                            <i class="bi bi-shield-check text-primary" aria-hidden="true"></i>
                            Your details are handled with care.
                        </p>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="auth-aside h-100">
                        <span class="eyebrow">Why create an account?</span>
                        <h2 class="h3">A little help, right on time</h2>
                        <p class="text-muted">Hamdam is built for families in Karachi. A free parent account brings everything into one place.</p>
                        <ul class="auth-feature-list">
                            <li>
                                <span class="auth-feature-icon"><i class="bi bi-calendar2-heart" aria-hidden="true"></i></span>
                                <span><strong>Track your child's schedule.</strong> <span class="text-muted">Know what's due now and what's coming next.</span></span>
                            </li>
                            <li>
                                <span class="auth-feature-icon"><i class="bi bi-hospital" aria-hidden="true"></i></span>
                                <span><strong>Find the right hospital.</strong> <span class="text-muted">Search partner hospitals by area, vaccine, and cost.</span></span>
                            </li>
                            <li>
                                <span class="auth-feature-icon"><i class="bi bi-chat-heart" aria-hidden="true"></i></span>
                                <span><strong>Neighbourhood support.</strong> <span class="text-muted">Connect with a local Parent Circle for practical help.</span></span>
                            </li>
                            <li>
                                <span class="auth-feature-icon"><i class="bi bi-translate" aria-hidden="true"></i></span>
                                <span><strong>Made for Karachi.</strong> <span class="text-muted">Clear, simple information in a format that works for you.</span></span>
                            </li>
                        </ul>

                        <div class="auth-alt-card mt-4">
                            <div class="d-flex gap-3 align-items-start">
                                <div class="icon-badge icon-badge--sage flex-shrink-0"><i class="bi bi-hospital" aria-hidden="true"></i></div>
                                <div>
                                    <h3 class="h5 mb-1">Representing a hospital?</h3>
                                    <p class="small text-muted mb-2">Hospitals join Hamdam through a separate partner portal.</p>
                                    <a class="btn btn-outline-primary btn-sm" href="{{ route('register.hospital') }}#apply">
                                        <i class="bi bi-building-add" aria-hidden="true"></i> Register your facility <i class="bi bi-arrow-right" aria-hidden="true"></i>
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
