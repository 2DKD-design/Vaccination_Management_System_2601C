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
                        Children
                    </li>
                </ol>
            </div>
        </div>

        <div class="container-fluid mt-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-3">
              <div>
                <h4 class="card-title mb-1">Children</h4>
                <p class="text-muted mb-0">Children with an approved booking at this hospital.</p>
              </div>
            </div>
            
            <form method="GET" action="{{ route('hospital.children') }}" class="hp-toolbar mb-3">
                <input
                    type="search"
                    name="q"
                    class="form-control"
                    value="{{ $search }}"
                    placeholder="Search by child, parent, or child ID"
                    aria-label="Search by child, parent, or child ID"
                >
                <button type="submit" class="btn btn-primary">Search</button>
                @if ($search !== '')
                    <a href="{{ route('hospital.children') }}" class="btn btn-light">Clear</a>
                @endif
            </form>

            <div class="table-responsive">
                <table class="table table-hover header-border verticle-middle mb-0">
                    <thead>
                        <tr>
                            <th>Child ID</th>
                            <th>Child Name</th>
                            <th>Parent</th>
                            <th>Date of Birth</th>
                            <th>Age</th>
                            <th>Gender</th>
                            <th>Blood Group</th>
                            <th>Next Vaccine</th>
                            <th>Appointment Status</th>
                            <th>Vaccination Record</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($children as $child)
                            @php($nextAppointment = $child->appointments->first())
                            <tr>
                                <td>{{ $child->id }}</td>
                                <td>{{ $child->name }}</td>
                                <td>{{ $child->parentProfile?->user?->name ?? 'Not linked' }}</td>
                                <td>{{ $child->date_of_birth?->format('Y-m-d') ?? 'Not provided' }}</td>
                                <td>
                                    {{ $child->date_of_birth ? $child->date_of_birth->age . ' yr' : 'Not provided' }}
                                </td>
                                <td>{{ $child->gender ?? 'Not provided' }}</td>
                                <td>{{ $child->blood_group ?? 'Not provided' }}</td>
                                <td>
                                    @if ($nextAppointment)
                                        {{ $nextAppointment->vaccine?->name ?? 'Vaccine not available' }}
                                        on {{ $nextAppointment->appointment_date->format('Y-m-d') }}
                                    @else
                                        None scheduled
                                    @endif
                                </td>
                                <td>
                                    @if ($nextAppointment)
                                        <span class="badge badge-success px-2">Scheduled</span>
                                    @else
                                        <span class="badge badge-secondary px-2">No upcoming appointment</span>
                                    @endif
                                </td>
                                <td>
                                    <a
                                        class="btn btn-sm btn-primary"
                                        href="{{ route('hospital.children.vaccination-records', ['child_id' => $child->id]) }}"
                                    >
                                        View record
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">
                                    {{ $search !== '' ? 'No children match your search.' : 'No children with appointments at this hospital.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $children->links('pagination::bootstrap-5') }}
            </div>

          </div>
        </div>
      </div>
    </div>
@endsection
