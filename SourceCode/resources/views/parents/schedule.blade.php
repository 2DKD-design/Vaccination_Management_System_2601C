@extends('my_Layouts.parentlayout')

@section('title', 'Vaccination tracker | Hamdam Child Health Alliance')

@section('parentContent')
<div class="page-header">
    <div class="container">
        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('parent.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Vaccination tracker</li>
            </ol>
        </nav>
        <h1>Your children's vaccination tracker</h1>
        <p class="lead">Review your children's profiles, appointments and recorded vaccinations.</p>
    </div>
</div>

<section class="section pt-0">
    <div class="container">
        <div class="d-flex justify-content-between my-4">
            <div>
                <span class="eyebrow">Family account</span>
                <h2 class="mb-1">Your children</h2>
                <p class="text-muted mb-0">Approved child profiles and their records.</p>
            </div>
            <a class="btn btn-primary align-self-center" href="{{ route('find-hospital') }}">
                Find a hospital
            </a>
        </div>

        @if (session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif

        @forelse ($children as $child)
            @php
                $slug = \Illuminate\Support\Str::slug($child->name . '-' . $child->id);
                $nextAppointment = $child->appointments
                    ->where('status', 'scheduled')
                    ->sortBy('appointment_date')
                    ->first();
                $records = $child->vaccinationRecords->sortByDesc('recorded_on');
            @endphp

            <article class="{{ $loop->last ? '' : 'mb-5' }}" id="child-{{ $slug }}" data-print-record>
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="eyebrow">Child {{ $loop->iteration }}</span>
                        <h3 class="h2 mb-1">{{ $child->name }}</h3>
                        <p class="text-muted mb-0">Vaccination record overview</p>
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                        <a class="btn btn-outline-primary" href="{{ route('parent.children.edit', $child) }}">
                            <i class="bi bi-pencil" aria-hidden="true"></i> Edit details
                        </a>

                        <button
                            class="btn btn-outline-primary"
                            type="button"
                            data-print
                            data-print-target="#child-{{ $slug }}"
                        >
                            <i class="bi bi-printer" aria-hidden="true"></i> Print record
                        </button>

                        <form
                            method="POST"
                            action="{{ route('parent.children.destroy', $child) }}"
                            onsubmit="return confirm('Permanently remove this child and delete their linked appointment requests, appointments, and vaccination records? This cannot be undone. Doses already used will remain counted.')"
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="bi bi-trash" aria-hidden="true"></i> Remove child
                            </button>
                        </form>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body">
                        <h4 class="h5">Child details</h4>
                        <dl class="row mb-0 small">
                            <dt class="col-sm-4">Full name</dt>
                            <dd class="col-sm-8">{{ $child->name }}</dd>

                            <dt class="col-sm-4">Date of birth</dt>
                            <dd class="col-sm-8">{{ $child->date_of_birth->format('j M Y') }}</dd>

                            <dt class="col-sm-4">Age</dt>
                            <dd class="col-sm-8">{{ $child->date_of_birth->age }} years</dd>

                            <dt class="col-sm-4">Gender</dt>
                            <dd class="col-sm-8">{{ ucfirst($child->gender) }}</dd>

                            <dt class="col-sm-4">Blood group</dt>
                            <dd class="col-sm-8">{{ $child->blood_group ?: 'Not provided' }}</dd>

                            <dt class="col-sm-4">Birth weight</dt>
                            <dd class="col-sm-8">{{ $child->birth_weight ? $child->birth_weight . ' kg' : 'Not provided' }}</dd>

                            <dt class="col-sm-4">Place of birth</dt>
                            <dd class="col-sm-8">{{ $child->place_of_birth ?: 'Not provided' }}</dd>

                            <dt class="col-sm-4">Medical notes / allergies</dt>
                            <dd class="col-sm-8">{{ $child->medical_notes ?: 'None recorded' }}</dd>

                            <dt class="col-sm-4">Parent / guardian</dt>
                            <dd class="col-sm-8">{{ auth()->user()->name }}</dd>
                        </dl>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body">
                        <h4 class="h5">Upcoming appointment</h4>

                        @if ($nextAppointment)
                            <dl class="row mb-0 small">
                                <dt class="col-sm-4">Vaccine</dt>
                                <dd class="col-sm-8">{{ $nextAppointment->vaccine->name }}</dd>

                                <dt class="col-sm-4">Hospital</dt>
                                <dd class="col-sm-8">{{ $nextAppointment->hospital->name }}</dd>

                                <dt class="col-sm-4">Appointment date</dt>
                                <dd class="col-sm-8">{{ $nextAppointment->appointment_date->format('j M Y') }}</dd>

                                <dt class="col-sm-4">Appointment time</dt>
                                <dd class="col-sm-8">{{ $nextAppointment->appointment_time }}</dd>

                                <dt class="col-sm-4">Hospital address</dt>
                                <dd class="col-sm-8">{{ $nextAppointment->hospital->address ?: 'Not provided' }}</dd>

                                <dt class="col-sm-4">Hospital phone</dt>
                                <dd class="col-sm-8">{{ $nextAppointment->hospital->phone ?: 'Not provided' }}</dd>
                            </dl>
                        @else
                            <p class="text-muted mb-0">No upcoming approved appointment.</p>
                        @endif
                    </div>
                </div>

                <div class="tracker-summary mb-4">
                    <div class="summary-tile">
                        <span class="summary-value">{{ $records->count() }}</span>
                        <span class="summary-label">Vaccinations recorded</span>
                    </div>
                    <div class="summary-tile">
                        <span class="summary-value">{{ $nextAppointment?->appointment_date->format('j M Y') ?? '—' }}</span>
                        <span class="summary-label">Next appointment</span>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h4 class="h5 mb-3">Vaccination record</h4>
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th>Vaccine</th>
                                        <th>Status</th>
                                        <th>Recorded date</th>
                                        <th>Hospital</th>
                                        <th>Note</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($records as $record)
                                        <tr>
                                            <th>{{ $record->vaccine->name }}</th>
                                            <td>{{ ucfirst($record->status) }}</td>
                                            <td>{{ $record->recorded_on?->format('j M Y') ?? 'Not provided' }}</td>
                                            <td>{{ $record->hospital?->name ?? 'Not provided' }}</td>
                                            <td>{{ $record->note ?: '—' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">No vaccinations recorded yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </article>
        @empty
            <div class="alert alert-info">
                No child profiles yet. A child profile appears here after an admin approves an appointment request.
            </div>
        @endforelse
    </div>
</section>

@include('partials.schedule-guide')
@endsection
