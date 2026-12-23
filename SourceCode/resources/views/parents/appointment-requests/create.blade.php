@extends('my_Layouts.parentlayout')

@section('title', 'Request an appointment')

@section('parentContent')
<div class="page-header">
    <div class="container">
        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('find-hospital') }}">Find a hospital</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Request an appointment</li>
            </ol>
        </nav>
        <p class="eyebrow mb-2">Plan a visit</p>
        <h1>Plan a vaccination visit</h1>
        <p class="lead">Request an appointment with your chosen hospital.</p>
        <p class="fw-semibold mb-0">Hospital: {{ $hospital->name }}</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="form-panel">

                    <h1 class="h2">Request a vaccination appointment</h1>
                    <p>Select an existing child or enter details for a new child. A new child profile is created only if the admin approves the request.</p>

                    @if (session('status'))
                        <div class="alert alert-success" role="status">{{ session('status') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('parent.appointment-requests.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="child_id" class="form-label">Existing child (optional)</label>
                            <select id="child_id" name="child_id" class="form-select">
                                <option value="">Request for a new child</option>
                                @foreach ($children as $child)
                                    <option value="{{ $child->id }}" @selected(old('child_id') == $child->id)>
                                        {{ $child->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <fieldset class="mb-4">
                            <legend class="h5">New child details</legend>
                            <p class="text-muted">Complete these when requesting for a new child; leave them blank for an existing child.</p>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="child_name" class="form-label">Child name</label>
                                    <input id="child_name" name="child_name" class="form-control" value="{{ old('child_name') }}">
                                </div>

                                <div class="col-md-6">
                                    <label for="child_date_of_birth" class="form-label">Date of birth</label>
                                    <input id="child_date_of_birth" type="date" name="child_date_of_birth"
                                        class="form-control" value="{{ old('child_date_of_birth') }}">
                                </div>

                                <div class="col-md-6">
                                    <label for="child_gender" class="form-label">Gender</label>
                                    <select id="child_gender" name="child_gender" class="form-select">
                                        <option value="">Select</option>
                                        <option value="female" @selected(old('child_gender') === 'female')>Female</option>
                                        <option value="male" @selected(old('child_gender') === 'male')>Male</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label for="child_blood_group" class="form-label">Blood group (optional)</label>
                                    <input id="child_blood_group" name="child_blood_group" class="form-control"
                                        value="{{ old('child_blood_group') }}">
                                </div>

                                <div class="col-md-6">
                                    <label for="child_birth_weight" class="form-label">Birth weight (kg, optional)</label>
                                    <input id="child_birth_weight" type="number" name="child_birth_weight"
                                        class="form-control" min="0" max="999.9" step="0.1"
                                        value="{{ old('child_birth_weight') }}">
                                </div>

                                <div class="col-md-6">
                                    <label for="child_place_of_birth" class="form-label">Place of birth (optional)</label>
                                    <input id="child_place_of_birth" name="child_place_of_birth"
                                        class="form-control" value="{{ old('child_place_of_birth') }}">
                                </div>

                                <div class="col-12">
                                    <label for="child_medical_notes" class="form-label">Medical notes or allergies (optional)</label>
                                    <textarea id="child_medical_notes" name="child_medical_notes"
                                            class="form-control" rows="3">{{ old('child_medical_notes') }}</textarea>
                                </div>
                            </div>
                        </fieldset>

                        <div class="mb-3">
                            <label class="form-label">Hospital</label>
                            <p class="form-control-plaintext">{{ $hospital->name }}</p>
                            <input type="hidden" name="hospital_id" value="{{ $hospital->id }}">
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="vaccine_id" class="form-label">Vaccine</label>
                                <select id="vaccine_id" name="vaccine_id" class="form-select" required>
                                    <option value="">Select a vaccine</option>
                                    @foreach ($vaccines as $vaccine)
                                        <option value="{{ $vaccine->id }}" @selected(old('vaccine_id') == $vaccine->id)>
                                            {{ $vaccine->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="preferred_date" class="form-label">Preferred date</label>
                                <input id="preferred_date" type="date" name="preferred_date" class="form-control"
                                    min="{{ now()->toDateString() }}" value="{{ old('preferred_date') }}" required>
                            </div>

                            <div class="col-md-6">
                                <label for="preferred_time" class="form-label">Preferred time</label>
                                <input id="preferred_time" type="time" name="preferred_time" class="form-control"
                                    value="{{ old('preferred_time') }}" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Send request for admin approval</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-4 no-print">
                <div class="card mb-3">
                    <div class="card-body">
                        <h2 class="h5">Before your visit</h2>
                        <ul class="list-unstyled small mb-0">
                            <li class="mb-2">
                                <i class="bi bi-check2-circle text-primary me-1" aria-hidden="true"></i>
                                Bring the child's vaccination record, if available.
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check2-circle text-primary me-1" aria-hidden="true"></i>
                                Keep any existing hospital card or appointment slip handy.
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check2-circle text-primary me-1" aria-hidden="true"></i>
                                Make sure your contact details are up to date.
                            </li>
                            <li class="mb-0">
                                <i class="bi bi-check2-circle text-primary me-1" aria-hidden="true"></i>
                                Confirm visit arrangements with the hospital after approval.
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="callout mb-3">
                    <p class="small mb-1"><strong>Admin approval required</strong></p>
                    <p class="small mb-0">The hospital receives the booking after an admin approves your request.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection


