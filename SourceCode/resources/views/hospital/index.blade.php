@extends('my_Layouts.hospitallayout')

@section('hospitalContent')
    <div class="content-body">
        <div class="row page-titles mx-0">
            <div class="col p-md-0">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">
                        <a href="{{ route('hospital.dashboard') }}">Dashboard</a>
                    </li>
                </ol>
            </div>
        </div>

        <div class="container-fluid mt-3">
            <div class="row">
                <div class="col-lg-3 col-sm-6">
                    <div class="card gradient-1">
                        <div class="card-body">
                            <h3 class="card-title text-white">Upcoming</h3>
                            <div class="d-inline-block">
                                <h2 class="text-white">{{ $upcomingAppointmentsCount }}</h2>
                                <p class="text-white mb-0">Appointments in 14 days</p>
                            </div>
                            <span class="float-right display-5 opacity-5"><i class="fa fa-calendar-check-o"></i></span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="card gradient-2">
                        <div class="card-body">
                            <h3 class="card-title text-white">Pending Requests</h3>
                            <div class="d-inline-block">
                                <h2 class="text-white">{{ $pendingRequestsCount }}</h2>
                                <p class="text-white mb-0">Awaiting your review</p>
                            </div>
                            <span class="float-right display-5 opacity-5"><i class="fa fa-clock-o"></i></span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="card gradient-3">
                        <div class="card-body">
                            <h3 class="card-title text-white">Doses in Stock</h3>
                            <div class="d-inline-block">
                                <h2 class="text-white">{{ $totalAvailableDoses }}</h2>
                                <p class="text-white mb-0">Across {{ $availableVaccineCount }} vaccines</p>
                            </div>
                            <span class="float-right display-5 opacity-5"><i class="fa fa-medkit"></i></span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="card gradient-4">
                        <div class="card-body">
                            <h3 class="card-title text-white">Stock Alerts</h3>
                            <div class="d-inline-block">
                                <h2 class="text-white">{{ $stockAlertCount }}</h2>
                                <p class="text-white mb-0">Expired or expiring within 14 days</p>
                            </div>
                            <span class="float-right display-5 opacity-5"><i class="fa fa-exclamation-triangle"></i></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title mb-1">Stock Alerts</h4>
                            <p class="text-muted">Available doses that are expired or expiring within 14 days.</p>

                            @forelse ($stockAlerts as $stock)
                                @php
                                    $available = $stock->quantity - $stock->doses_used;
                                    $expired = $stock->expiration_date->lt(today());
                                @endphp
                                <div class="hp-alert-row">
                                    <div class="d-flex justify-content-between">
                                        <strong>{{ $stock->vaccine?->name ?? 'Vaccine unavailable' }}</strong>
                                        <span class="badge badge-{{ $expired ? 'danger' : 'warning' }} px-2">
                                            {{ $expired ? 'Expired' : 'Expiring soon' }}
                                        </span>
                                    </div>
                                    <small class="text-muted">
                                        {{ $available }} available doses &middot;
                                        expires {{ $stock->expiration_date->format('Y-m-d') }}
                                    </small>
                                </div>
                            @empty
                                <p class="text-muted mb-0">No expired or soon-to-expire stock.</p>
                            @endforelse

                            <a href="{{ route('hospital.vaccine-stock') }}" class="btn btn-sm btn-primary mt-2">
                                Manage stock
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h4 class="card-title mb-1">Upcoming Bookings</h4>
                                    <p class="text-muted mb-0">Scheduled appointments in the next 14 days.</p>
                                </div>
                                <a href="{{ route('hospital.bookings') }}" class="btn btn-sm btn-primary">View All</a>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover header-border verticle-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Parent</th>
                                            <th>Child</th>
                                            <th>Vaccine</th>
                                            <th>Appointment</th>
                                            <th>Medical Notes</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($upcomingBookings as $appointment)
                                            <tr>
                                                <td><strong>B-{{ $appointment->id }}</strong></td>
                                                <td>
                                                    {{ $appointment->child?->parentProfile?->user?->name ?? 'Not linked' }}
                                                </td>
                                                <td>{{ $appointment->child?->name ?? 'Child unavailable' }}</td>
                                                <td>{{ $appointment->vaccine?->name ?? 'Vaccine unavailable' }}</td>
                                                <td>
                                                    {{ $appointment->appointment_date->format('Y-m-d') }}<br>
                                                    <span class="text-muted">{{ $appointment->appointment_time }}</span>
                                                </td>
                                                <td>{{ $appointment->child?->medical_notes ?: 'None' }}</td>
                                                <td>
                                                    <span class="badge badge-info px-2">
                                                        {{ ucfirst($appointment->status) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-muted">
                                                    No scheduled appointments in the next 14 days.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-4 ml-auto">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title mb-1">Quick Links</h4>
                            <p class="text-muted">Pages used most at the front desk.</p>
                            <div class="list-group">
                                <a href="{{ route('hospital.bookings') }}"
                                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    Bookings<i class="fa fa-angle-right text-muted"></i>
                                </a>
                                <a href="{{ route('hospital.children.vaccination-records') }}"
                                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    Vaccination records<i class="fa fa-angle-right text-muted"></i>
                                </a>
                                <a href="{{ route('hospital.vaccine-stock') }}"
                                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    Vaccine stock<i class="fa fa-angle-right text-muted"></i>
                                </a>
                                <a href="{{ route('hospital.children') }}"
                                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    Children<i class="fa fa-angle-right text-muted"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection