@extends('my_Layouts.hospitallayout')

@section('hospitalContent')
    <div class="content-body">
        <div class="row page-titles mx-0">
            <div class="col p-md-0">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('hospital.dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">
                        Bookings
                    </li>
                </ol>
            </div>
        </div>

        <div class="container-fluid mt-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-3">
              <div>
                <h4 class="card-title mb-1">Bookings</h4>
                <p class="text-muted mb-0">Appointments booked at this hospital. Mark a child as vaccinated after the
                  visit.</p>
              </div>
            </div>

            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <div class="hp-toolbar"><input type="search" class="form-control" data-filter-text
                placeholder="Search by parent, child or vaccine" aria-label="Search by parent, child or vaccine"><select class="form-control hp-filter" data-filter-status aria-label="Filter by status">
                    <option value="">All statuses</option>
                    <option value="scheduled">Scheduled</option>
                    <option value="completed">Completed</option>
                </select></div>
            <div class="table-responsive">
              <table class="table table-hover header-border verticle-middle mb-0" data-table>
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Parent</th>
                    <th>Parent Phone</th>
                    <th>Child</th>
                    <th>Child Date of Birth</th>
                    <th>Vaccine</th>
                    <th>Appointment</th>
                    <th>Medical Notes</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse ($appointments as $appointment)
                        <tr data-status-value="{{ $appointment->status }}">
                            <td><strong>B-{{ $appointment->id }}</strong></td>
                            <td>{{ $appointment->child?->parentProfile?->user?->name ?? 'Parent unavailable' }}</td>
                            <td>{{ $appointment->child?->parentProfile?->phone ?? '—' }}</td>
                            <td>{{ $appointment->child?->name ?? 'Child record unavailable' }}</td>
                            <td>{{ $appointment->child?->date_of_birth?->format('Y-m-d') ?? '—' }}</td>
                            <td>{{ $appointment->vaccine->name }}</td>
                            <td>
                                {{ $appointment->appointment_date->format('Y-m-d') }}<br>
                                <span class="text-muted">{{ $appointment->appointment_time }}</span>
                            </td>
                            <td>{{ $appointment->child?->medical_notes ?: 'None' }}</td>
                            <td><span class="badge badge-info px-2">{{ ucfirst($appointment->status) }}</span></td>
                            <td>
                                @if ($appointment->status === 'scheduled' && $appointment->child)
                                    <form method="POST" action="{{ route('hospital.bookings.vaccinate', $appointment) }}">
                                        @csrf
                                        @method('PATCH')

                                        <label class="form-label small" for="recorded_on_{{ $appointment->id }}">Vaccinated on</label>
                                        <input
                                            id="recorded_on_{{ $appointment->id }}"
                                            type="date"
                                            name="recorded_on"
                                            class="form-control form-control-sm mb-2"
                                            value="{{ now()->toDateString() }}"
                                            max="{{ now()->toDateString() }}"
                                            required
                                        >

                                        <input
                                            type="text"
                                            name="note"
                                            class="form-control form-control-sm mb-2"
                                            placeholder="Optional note"
                                            maxlength="255"
                                        >

                                        <button type="submit" class="btn btn-sm btn-success">Record vaccination</button>
                                    </form>
                                @elseif ($appointment->status === 'scheduled')
                                    <span class="text-muted">Cannot record vaccination: child record is unavailable.</span>
                                @else
                                    <span class="text-muted">Completed</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted">No approved bookings yet.</td>
                        </tr>
                    @endforelse
                </tbody>
              </table>
            </div>
            <p class="hp-empty text-muted" hidden>Nothing matches your search.</p>
            <div class="mt-3">
                {{ $appointments->links('pagination::bootstrap-5') }}
            </div>
          </div>
        </div>
      </div>
    </div>
@endsection
