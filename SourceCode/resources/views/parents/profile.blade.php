@extends('my_Layouts.parentlayout')

@section('title', 'My Profile')

@section('parentContent')
<section class="page-header">
    <div class="container">
        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('parent.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">My Profile</li>
            </ol>
        </nav>
        <span class="eyebrow">Parent account</span>
        <h1>My Profile</h1>
        <p class="lead">Review and update your account details and notification preferences.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        @if (session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="icon-badge mx-auto mb-3">
                            <i class="bi bi-person-circle" aria-hidden="true"></i>
                        </div>
                        <h2 class="h4">{{ auth()->user()->name }}</h2>
                        <p class="text-muted">Parent / guardian</p>
                        <ul class="list-unstyled small mb-4">
                            <li class="py-2 border-bottom">
                                <span class="text-muted">Member since</span>
                                <strong class="d-block">{{ auth()->user()->created_at->format('M Y') }}</strong>
                            </li>
                            <li class="py-2">
                                <span class="text-muted">District</span>
                                <strong class="d-block">{{ $parentProfile->district ?: 'Not provided' }}</strong>
                            </li>
                        </ul>
                        <a class="btn btn-outline-primary btn-sm w-100" href="{{ route('parent.dashboard') }}">
                            <i class="bi bi-speedometer2" aria-hidden="true"></i> Back to dashboard
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <h2 class="h4 mb-1">Account and contact details</h2>
                        <p class="text-muted mb-3">Update the details associated with your parent account.</p>

                        <form method="POST" action="{{ route('parent.profile.update') }}">
                            @csrf
                            @method('PUT')

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="name">Full name</label>
                                    <input class="form-control" id="name" name="name" required
                                           value="{{ old('name', auth()->user()->name) }}" autocomplete="name">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="phone">Phone number</label>
                                    <input class="form-control" id="phone" name="phone" type="tel" required
                                           value="{{ old('phone', $parentProfile->phone) }}" autocomplete="tel">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="email">Email address</label>
                                    <input class="form-control" id="email" name="email" type="email" required
                                           value="{{ old('email', auth()->user()->email) }}" autocomplete="email">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="district">District</label>
                                    <select class="form-select" id="district" name="district">
                                        <option value="">Choose a district</option>
                                        @foreach (['East', 'West', 'South', 'Central', 'Korangi', 'Malir', 'Keamari'] as $district)
                                            <option value="{{ $district }}" @selected(old('district', $parentProfile->district) === $district)>
                                                {{ $district }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="address">Address</label>
                                    <textarea class="form-control" id="address" name="address" rows="3" required
                                              autocomplete="street-address">{{ old('address', $parentProfile->address) }}</textarea>
                                </div>
                            </div>

                            <hr class="my-4">

                            <h3 class="h5 mb-1">Notification preferences</h3>
                            <p class="text-muted mb-3">Choose how you’d like to receive reminders.</p>

                            <div class="vstack gap-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch"
                                           id="pref_sms" name="pref_sms" value="1"
                                           @checked(old('pref_sms', $parentProfile->pref_sms))>
                                    <label class="form-check-label" for="pref_sms">
                                        <strong>SMS reminders</strong>
                                        <span class="d-block small text-muted">Receive text reminders before upcoming vaccinations.</span>
                                    </label>
                                </div>

                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch"
                                           id="pref_email" name="pref_email" value="1"
                                           @checked(old('pref_email', $parentProfile->pref_email))>
                                    <label class="form-check-label" for="pref_email">
                                        <strong>Email updates</strong>
                                        <span class="d-block small text-muted">Receive schedule and partner updates by email.</span>
                                    </label>
                                </div>

                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch"
                                           id="pref_whatsapp" name="pref_whatsapp" value="1"
                                           @checked(old('pref_whatsapp', $parentProfile->pref_whatsapp))>
                                    <label class="form-check-label" for="pref_whatsapp">
                                        <strong>WhatsApp messages</strong>
                                        <span class="d-block small text-muted">Receive reminders through WhatsApp.</span>
                                    </label>
                                </div>
                            </div>

                            <button class="btn btn-primary mt-4" type="submit">
                                <i class="bi bi-check2-circle" aria-hidden="true"></i> Save changes
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection