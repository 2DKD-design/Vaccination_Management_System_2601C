@extends('my_Layouts.adminlayout')

@section('adminContent')
@php
    $editing = $hospital->exists;
    $passwordRequired = !$editing || !$hospital->user;
@endphp

<div class="content-body">
    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.hospitals.index') }}">Hospital Details</a>
                </li>
                <li class="breadcrumb-item active">{{ $editing ? 'Edit Hospital' : 'Add Hospital' }}</li>
            </ol>
        </div>
    </div>

    <div class="container-fluid mt-3">
        <div class="card">
            <div class="card-body">
                <h2 class="h4 card-title">{{ $editing ? 'Edit Hospital' : 'Add Hospital' }}</h2>

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST"
                      action="{{ $editing ? route('admin.hospitals.update', $hospital) : route('admin.hospitals.store') }}">
                    @csrf
                    @if ($editing)
                        @method('PUT')
                    @endif

                    <h3 class="h6 text-uppercase text-muted mt-3 mb-3">Facility details</h3>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="hospital_name">Hospital name *</label>
                            <input class="form-control" id="hospital_name" name="hospital_name"
                                   value="{{ old('hospital_name', $hospital->name) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="facility_type">Facility type *</label>
                            <select class="form-select" id="facility_type" name="facility_type" required>
                                <option value="">Select a type</option>
                                @foreach (['hospital' => 'Hospital', 'clinic' => 'Clinic', 'vaccination-centre' => 'Vaccination centre', 'mobile-outreach' => 'Mobile outreach unit', 'other' => 'Other'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('facility_type', $hospital->facility_type) === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="district">District *</label>
                            <select class="form-select" id="district" name="district" required>
                                <option value="">Choose a district</option>
                                @foreach (['East', 'West', 'South', 'Central', 'Korangi', 'Malir', 'Keamari'] as $district)
                                    <option value="{{ $district }}" @selected(old('district', $hospital->district) === $district)>
                                        {{ $district }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="address">Address *</label>
                            <input class="form-control" id="address" name="address"
                                   value="{{ old('address', $hospital->address) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="phone">Phone *</label>
                            <input class="form-control" id="phone" name="phone"
                                   value="{{ old('phone', $hospital->phone) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="website">Website</label>
                            <input class="form-control" id="website" type="url" name="website"
                                   value="{{ old('website', $hospital->website) }}" placeholder="https://example.com">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="registration_number">Registration / licence number</label>
                            <input class="form-control" id="registration_number" name="registration_number"
                                   value="{{ old('registration_number', $hospital->registration_number) }}">
                        </div>
                    </div>

                    <h3 class="h6 text-uppercase text-muted mt-4 mb-3">Contact and account</h3>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="contact_name">Contact person / account name *</label>
                            <input class="form-control" id="contact_name" name="contact_name"
                                   value="{{ old('contact_name', $hospital->contact_person ?: $hospital->user?->name) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="contact_role">Contact role</label>
                            <input class="form-control" id="contact_role" name="contact_role"
                                   value="{{ old('contact_role', $hospital->contact_designation) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="email">Account email *</label>
                            <input class="form-control" id="email" type="email" name="email"
                                   value="{{ old('email', $hospital->email ?: $hospital->user?->email) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="cost">Cost model</label>
                            <select class="form-select" id="cost" name="cost">
                                <option value="">Select a cost model</option>
                                @foreach (['free' => 'Free', 'subsidized' => 'Subsidized', 'paid' => 'Paid', 'mixed' => 'Mixed'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('cost', $hospital->cost_model) === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label" for="hours">Service hours</label>
                            <input class="form-control" id="hours" name="hours"
                                   value="{{ old('hours', $hospital->service_hours) }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label" for="message">Notes</label>
                            <textarea class="form-control" id="message" name="message" rows="3">{{ old('message', $hospital->notes) }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="password">
                                {{ $passwordRequired ? 'Account password *' : 'New account password (optional)' }}
                            </label>
                            <input class="form-control" id="password" type="password" name="password"
                                   minlength="8" @required($passwordRequired) autocomplete="new-password">
                            @if (!$passwordRequired)
                                <div class="form-text">Leave blank to keep the current password.</div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="password_confirmation">Confirm password</label>
                            <input class="form-control" id="password_confirmation" type="password"
                                   name="password_confirmation" minlength="8" autocomplete="new-password">
                        </div>
                    </div>

                    <div class="mt-4">
                        <button class="btn btn-primary" type="submit">
                            {{ $editing ? 'Save Changes' : 'Create Hospital and Account' }}
                        </button>
                        <a class="btn btn-secondary" href="{{ route('admin.hospitals.index') }}">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection